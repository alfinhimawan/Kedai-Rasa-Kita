<?php

namespace Tests\Feature;

use App\Enums\StatusPembelian;
use App\Models\BahanBaku;
use App\Models\DetailPembelian;
use App\Models\DokumenPembelian;
use App\Models\Pemasok;
use App\Models\Pengguna;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RiwayatHargaPembelianTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_riwayat_harga_di_view_sesuai_prioritas_pemasok_dan_abaikan_dokumen_belum_diterima_atau_ditolak(): void
    {
        $gudang = Pengguna::where('email', 'gudang1@kedairasakita.id')->firstOrFail();
        $manajer = Pengguna::where('email', 'manajer@kedairasakita.id')->firstOrFail();

        $pemasok = Pemasok::pluck('id_pemasok', 'nama_pemasok');
        $idSusuSegar = (int) $pemasok['Susu Segar Mandiri'];
        $idGrosir = (int) $pemasok['Grosir Sembako Makmur'];

        $b02 = BahanBaku::where('kode_bahan', 'B02')->firstOrFail();
        $b04 = BahanBaku::where('kode_bahan', 'B04')->firstOrFail();

        // 1. Cek riwayat bawaan dari RiwayatPembelianSeeder: B02 Rp18 dari Susu Segar Mandiri; B04 belum punya riwayat
        $resAwal = $this->actingAs($gudang)->get('/pembelian/baru');
        $resAwal->assertOk();
        $resAwal->assertSee('HARGA PER SATUAN (RP)');
        $resAwal->assertSee('Jumlah dan harga memakai satuan terkecil bahan.');

        /** @var array<int, array<int, array<string, mixed>>> $riwayatAwal */
        $riwayatAwal = $resAwal->viewData('riwayatHarga');
        $this->assertArrayHasKey($b02->id_bahan, $riwayatAwal);
        $this->assertSame($idSusuSegar, $riwayatAwal[$b02->id_bahan][0]['id_pemasok']);
        $this->assertEquals(18.0, $riwayatAwal[$b02->id_bahan][0]['harga']);
        $this->assertArrayNotHasKey($b04->id_bahan, $riwayatAwal);

        // 2. Tambah dokumen DITERIMA lebih baru untuk B02 dari Grosir Sembako Makmur (Rp21, 2 hari lalu)
        $tglDuaHariLalu = Carbon::now()->subDays(2)->toDateString();
        $dokGrosir = DokumenPembelian::create([
            'nomor_dokumen' => 'PB-'.Carbon::now()->subDays(2)->format('Ymd').'-01',
            'id_pemasok' => $idGrosir,
            'id_pembuat' => $gudang->id_pengguna,
            'tanggal_ajuan' => $tglDuaHariLalu,
            'status' => StatusPembelian::Diterima,
            'id_penyetuju' => $manajer->id_pengguna,
            'tanggal_keputusan' => $tglDuaHariLalu,
            'catatan_keputusan' => 'Pembelian cadangan',
            'id_penerima' => $gudang->id_pengguna,
            'tanggal_terima' => $tglDuaHariLalu,
        ]);
        DetailPembelian::create([
            'id_dokumen' => $dokGrosir->id_dokumen,
            'id_bahan' => $b02->id_bahan,
            'jumlah_diajukan' => 2000,
            'perkiraan_harga' => 20,
            'jumlah_diterima' => 2000,
            'harga_aktual' => 21,
        ]);

        // 3. Tambah dokumen DITERIMA terbaru untuk B02 dari Susu Segar Mandiri (Rp19, 1 hari lalu)
        // Harus menggantikan harga lama (Rp18) untuk pemasok yang sama dan menjadi urutan teratas (fallback)
        $tglKemarin = Carbon::now()->subDay()->toDateString();
        $dokSusuTerbaru = DokumenPembelian::create([
            'nomor_dokumen' => 'PB-'.Carbon::now()->subDay()->format('Ymd').'-01',
            'id_pemasok' => $idSusuSegar,
            'id_pembuat' => $gudang->id_pengguna,
            'tanggal_ajuan' => $tglKemarin,
            'status' => StatusPembelian::Diterima,
            'id_penyetuju' => $manajer->id_pengguna,
            'tanggal_keputusan' => $tglKemarin,
            'catatan_keputusan' => 'Restok rutin',
            'id_penerima' => $gudang->id_pengguna,
            'tanggal_terima' => $tglKemarin,
        ]);
        DetailPembelian::create([
            'id_dokumen' => $dokSusuTerbaru->id_dokumen,
            'id_bahan' => $b02->id_bahan,
            'jumlah_diajukan' => 3000,
            'perkiraan_harga' => 18,
            'jumlah_diterima' => 3000,
            'harga_aktual' => 19,
        ]);

        // 4. Tambah dokumen berstatus DIAJUKAN, DISETUJUI, dan DITOLAK pada hari ini -> TIDAK BOLEH dipakai sebagai riwayat harga
        $tglHariIni = Carbon::now()->toDateString();

        $dokDiajukan = DokumenPembelian::create([
            'nomor_dokumen' => 'PB-'.Carbon::now()->format('Ymd').'-01',
            'id_pemasok' => $idSusuSegar,
            'id_pembuat' => $gudang->id_pengguna,
            'tanggal_ajuan' => $tglHariIni,
            'status' => StatusPembelian::Diajukan,
        ]);
        DetailPembelian::create([
            'id_dokumen' => $dokDiajukan->id_dokumen,
            'id_bahan' => $b02->id_bahan,
            'jumlah_diajukan' => 1000,
            'perkiraan_harga' => 999,
            'jumlah_diterima' => null,
            'harga_aktual' => null,
        ]);

        $dokDisetujui = DokumenPembelian::create([
            'nomor_dokumen' => 'PB-'.Carbon::now()->format('Ymd').'-02',
            'id_pemasok' => $idSusuSegar,
            'id_pembuat' => $gudang->id_pengguna,
            'tanggal_ajuan' => $tglHariIni,
            'status' => StatusPembelian::Disetujui,
            'id_penyetuju' => $manajer->id_pengguna,
            'tanggal_keputusan' => $tglHariIni,
        ]);
        DetailPembelian::create([
            'id_dokumen' => $dokDisetujui->id_dokumen,
            'id_bahan' => $b02->id_bahan,
            'jumlah_diajukan' => 1000,
            'perkiraan_harga' => 888,
            'jumlah_diterima' => null,
            'harga_aktual' => null,
        ]);

        $dokDitolak = DokumenPembelian::create([
            'nomor_dokumen' => 'PB-'.Carbon::now()->format('Ymd').'-03',
            'id_pemasok' => $idGrosir,
            'id_pembuat' => $gudang->id_pengguna,
            'tanggal_ajuan' => $tglHariIni,
            'status' => StatusPembelian::Ditolak,
            'id_penyetuju' => $manajer->id_pengguna,
            'tanggal_keputusan' => $tglHariIni,
            'catatan_keputusan' => 'Harga terlalu tinggi',
        ]);
        DetailPembelian::create([
            'id_dokumen' => $dokDitolak->id_dokumen,
            'id_bahan' => $b02->id_bahan,
            'jumlah_diajukan' => 1000,
            'perkiraan_harga' => 777,
            'jumlah_diterima' => null,
            'harga_aktual' => 777,
        ]);

        // Verifikasi riwayat harga yang dikirim ke view pembelian.create
        $resTerbaru = $this->actingAs($gudang)->get('/pembelian/baru');
        $resTerbaru->assertOk();

        /** @var array<int, array<int, array<string, mixed>>> $riwayatTerbaru */
        $riwayatTerbaru = $resTerbaru->viewData('riwayatHarga');
        $entriB02 = $riwayatTerbaru[$b02->id_bahan] ?? [];

        // Hanya 2 entri (1 terbaru per pemasok dari dokumen berstatus diterima):
        // indeks 0: Susu Segar Mandiri (Rp19, terbaru)
        // indeks 1: Grosir Sembako Makmur (Rp21)
        $this->assertCount(2, $entriB02);
        $this->assertSame($idSusuSegar, $entriB02[0]['id_pemasok']);
        $this->assertEquals(19.0, $entriB02[0]['harga']);
        $this->assertSame($dokSusuTerbaru->nomor_dokumen, $entriB02[0]['nomor']);

        $this->assertSame($idGrosir, $entriB02[1]['id_pemasok']);
        $this->assertEquals(21.0, $entriB02[1]['harga']);
        $this->assertSame($dokGrosir->nomor_dokumen, $entriB02[1]['nomor']);

        // Pastikan harga dari dokumen diajukan (999), disetujui (888), dan ditolak (777) tidak masuk
        $semuaHarga = array_column($entriB02, 'harga');
        $this->assertNotContains(999.0, $semuaHarga);
        $this->assertNotContains(888.0, $semuaHarga);
        $this->assertNotContains(777.0, $semuaHarga);

        // 5. Verifikasi form Terima Pembelian pada dokumen Disetujui mengisi nilai awal jumlah_diajukan & perkiraan_harga + satuan
        $resTerima = $this->actingAs($gudang)->get(route('pembelian.index', ['dokumen' => $dokDisetujui->id_dokumen]));
        $resTerima->assertOk();
        $resTerima->assertSee('Harga Aktual per Satuan (Rp)');
        $resTerima->assertSee('value="1000"', false);
        $resTerima->assertSee('value="888"', false);
        $resTerima->assertSee('/ml');
    }
}
