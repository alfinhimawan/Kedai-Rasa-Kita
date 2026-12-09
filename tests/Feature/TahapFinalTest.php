<?php

namespace Tests\Feature;

use App\Enums\JenisArtikel;
use App\Enums\StatusLaporan;
use App\Models\ArtikelPengetahuan;
use App\Models\BahanBaku;
use App\Models\KendalaHarian;
use App\Models\LaporanHarian;
use App\Models\Pengguna;
use App\Models\Produk;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TahapFinalTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_uj20_semua_menu_peran_terbuka_tanpa_segera_dan_dapur_baca_saja(): void
    {
        $menuPerPeran = [
            'kasir1@kedairasakita.id' => [
                '/transaksi/baru',
                '/transaksi',
                '/stok',
                '/laporan-harian',
                '/panduan',
            ],
            'dapur1@kedairasakita.id' => [
                '/dapur',
                '/dapur/bahan-resep',
                '/panduan',
            ],
            'gudang1@kedairasakita.id' => [
                '/stok',
                '/pembelian',
                '/master/bahan',
                '/panduan',
            ],
            'manajer@kedairasakita.id' => [
                '/dashboard',
                '/transaksi',
                '/pembelian',
                '/stok',
                '/master/produk',
                '/laporan-harian',
                '/panduan',
            ],
            'admin@kedairasakita.id' => [
                '/dashboard',
                '/transaksi',
                '/stok',
                '/pembelian',
                '/master/produk',
                '/pengguna',
                '/laporan-harian',
                '/panduan',
            ],
        ];

        foreach ($menuPerPeran as $email => $daftarUrl) {
            $pengguna = Pengguna::where('email', $email)->firstOrFail();

            foreach ($daftarUrl as $url) {
                $response = $this->actingAs($pengguna)->get($url);
                $response->assertOk();
                $response->assertDontSee('Segera');
            }
        }

        // Staf Dapur membuka Data Bahan & Resep (baca saja, tanpa tombol ubah) dan tetap 403 di /stok (UJ-02)
        $dapur1 = Pengguna::where('email', 'dapur1@kedairasakita.id')->firstOrFail();

        $resDapur = $this->actingAs($dapur1)->get('/dapur/bahan-resep');
        $resDapur->assertOk();
        $resDapur->assertSee('Data Bahan');
        $resDapur->assertSee('Es Kopi Susu');
        $resDapur->assertSee('Susu cair');
        $resDapur->assertDontSee('Tambah Produk');
        $resDapur->assertDontSee('Tambah Bahan');
        $resDapur->assertDontSee('Simpan Perubahan');

        $this->actingAs($dapur1)->get('/stok')->assertForbidden();
    }

    public function test_uj21_panduan_kms_crud_validasi_resep_dan_hak_akses(): void
    {
        $manajer = Pengguna::where('email', 'manajer@kedairasakita.id')->firstOrFail();
        $admin = Pengguna::where('email', 'admin@kedairasakita.id')->firstOrFail();
        $kasir1 = Pengguna::where('email', 'kasir1@kedairasakita.id')->firstOrFail();

        // Kasir membuka /panduan/buat -> 403 (AB-41)
        $this->actingAs($kasir1)->get('/panduan/buat')->assertForbidden();

        // Manajer menulis artikel Panduan Masalah baru (termasuk tag <script> untuk uji AB-46 escape HTML)
        $resBuat = $this->actingAs($manajer)->post('/panduan', [
            'judul' => 'Mesin grinder kopi macet saat jam ramai',
            'jenis' => JenisArtikel::PanduanMasalah->value,
            'id_produk' => '',
            'isi' => "## Langkah Cepat\n\nMatikan daya mesin terlebih dahulu.\n\n<script>alert('xss')</script>",
        ]);

        $artikelBaru = ArtikelPengetahuan::where('judul', 'Mesin grinder kopi macet saat jam ramai')->firstOrFail();
        $resBuat->assertRedirect(route('panduan.show', $artikelBaru));

        // Tampil di daftar dan filter jenis
        $this->actingAs($kasir1)
            ->get('/panduan?jenis=panduan_masalah')
            ->assertOk()
            ->assertSee('Mesin grinder kopi macet saat jam ramai');

        // AB-46: HTML berbahaya di-escape, tidak dirender sebagai tag <script> mentah
        $this->actingAs($kasir1)
            ->get(route('panduan.show', $artikelBaru))
            ->assertOk()
            ->assertSee('Langkah Cepat')
            ->assertDontSee("<script>alert('xss')</script>", false);

        // Admin mencoba menulis artikel resep kedua untuk P04 (Es Kopi Susu) yang sudah punya artikel resep -> ditolak AB-43
        $p04 = Produk::where('kode_produk', 'P04')->firstOrFail();
        $this->actingAs($admin)
            ->from('/panduan/buat')
            ->post('/panduan', [
                'judul' => 'Resep Duplikat Es Kopi Susu',
                'jenis' => JenisArtikel::Resep->value,
                'id_produk' => $p04->id_produk,
                'isi' => 'Takaran tambahan untuk uji duplikat artikel resep produk yang sudah terdaftar.',
            ])
            ->assertSessionHasErrors([
                'id_produk' => 'Produk ini sudah memiliki artikel resep.',
            ]);

        // Halaman artikel resep menampilkan takaran langsung dari resep_bahan (AB-45)
        $artikelResepP04 = ArtikelPengetahuan::where('jenis', JenisArtikel::Resep->value)
            ->where('id_produk', $p04->id_produk)
            ->firstOrFail();

        $this->actingAs($kasir1)
            ->get(route('panduan.show', $artikelResepP04))
            ->assertOk()
            ->assertSee('Es Kopi Susu')
            ->assertSee('18 g')
            ->assertSee('120 ml')
            ->assertSee('10 g')
            ->assertSee('100 g');

        // AB-47: Menghapus artikel tidak gagal meski ditautkan kendala; id_artikel kendala menjadi NULL
        $laporan = LaporanHarian::firstOrFail();
        $kendala = KendalaHarian::create([
            'id_laporan' => $laporan->id_laporan,
            'uraian' => 'Grinder sempat tersangkut biji kopi saat shift pagi.',
            'id_artikel' => $artikelBaru->id_artikel,
        ]);

        $this->actingAs($admin)
            ->delete(route('panduan.destroy', $artikelBaru))
            ->assertRedirect(route('panduan.index'));

        $this->assertNull(ArtikelPengetahuan::find($artikelBaru->id_artikel));
        $kendala->refresh();
        $this->assertNull($kendala->id_artikel);
    }

    public function test_uj22_tautan_panduan_pada_layar_kerja_saat_stok_kurang_dan_menipis(): void
    {
        $kasir1 = Pengguna::where('email', 'kasir1@kedairasakita.id')->firstOrFail();
        $gudang1 = Pengguna::where('email', 'gudang1@kedairasakita.id')->firstOrFail();
        $produk = Produk::pluck('id_produk', 'kode_produk');

        // Atur stok susu menjadi 200 ml
        $this->artisan('stok:atur', [
            'kode_bahan' => 'B02',
            'jumlah' => 200,
            '--keterangan' => 'Kondisi uji UJ-22',
        ])->assertExitCode(0);

        // Kasir input pesanan 2x Cappuccino (butuh 300 ml > 200 ml) -> ditolak + muncul tautan panduan (AB-48)
        $artikelStokKurang = ArtikelPengetahuan::where('judul', 'Stok bahan tidak cukup saat input pesanan')->firstOrFail();

        $resForm = $this->actingAs($kasir1)
            ->followingRedirects()
            ->from('/transaksi/baru')
            ->post('/transaksi', [
                'jenis_layanan' => 'makan_di_tempat',
                'metode_bayar' => 'tunai',
                'items' => [
                    ['id_produk' => $produk['P03'], 'jumlah' => 2],
                ],
            ]);

        $resForm->assertOk();
        $resForm->assertSee('Stok Susu cair tidak cukup untuk pesanan ini: dibutuhkan 300 ml, tersedia 200 ml.');
        $resForm->assertSee('Lihat panduan: Stok bahan tidak cukup saat input pesanan');
        $resForm->assertSee(route('panduan.show', $artikelStokKurang));

        // Artikel tujuan terbuka normal
        $this->actingAs($kasir1)
            ->get(route('panduan.show', $artikelStokKurang))
            ->assertOk()
            ->assertSee('Stok bahan tidak cukup saat input pesanan');

        // Halaman Stok menampilkan tautan panduan bahan menipis (AB-49) karena B02 = 200 < ambang 2.500
        $artikelMenipis = ArtikelPengetahuan::where('judul', 'Bahan menipis dan perlu diajukan pembelian')->firstOrFail();

        $this->actingAs($gudang1)
            ->get('/stok')
            ->assertOk()
            ->assertSee('Bahan menipis dan perlu diajukan pembelian')
            ->assertSee(route('panduan.show', $artikelMenipis));

        // Kembalikan stok B02 ke kondisi semula (4.000 ml)
        $this->artisan('stok:atur', [
            'kode_bahan' => 'B02',
            'jumlah' => 4000,
            '--keterangan' => 'Pemulihan setelah UJ-22',
        ])->assertExitCode(0);

        $this->assertSame('4000.00', BahanBaku::where('kode_bahan', 'B02')->value('stok_saat_ini'));
    }

    public function test_uj23_siklus_laporan_harian_sinkronisasi_lm1_dan_lm6(): void
    {
        $kasir1 = Pengguna::where('email', 'kasir1@kedairasakita.id')->firstOrFail();
        $kasir2 = Pengguna::where('email', 'kasir2@kedairasakita.id')->firstOrFail();
        $manajer = Pengguna::where('email', 'manajer@kedairasakita.id')->firstOrFail();
        $produk = Produk::pluck('id_produk', 'kode_produk');

        // Buat 1 transaksi hari ini (Rp83.000) agar ringkasan LM1 & Laporan Harian terisi angka nyata
        $this->actingAs($kasir1)->post('/transaksi', [
            'jenis_layanan' => 'makan_di_tempat',
            'metode_bayar' => 'qris',
            'items' => [
                ['id_produk' => $produk['P04'], 'jumlah' => 2],
                ['id_produk' => $produk['P03'], 'jumlah' => 1],
                ['id_produk' => $produk['P07'], 'jumlah' => 1],
            ],
        ]);

        // Hitung jumlah laporan menunggu tinjauan sebelum kirim (seeder punya 1 laporan dikirim kemarin)
        $menungguSebelumKirim = LaporanHarian::where('status', StatusLaporan::Dikirim->value)->count();
        $this->assertSame(1, $menungguSebelumKirim);

        // AB-58: Kasir 2 tidak boleh membuka laporan tanggal lampau milik Kasir 1 -> 403
        $laporanLampauKasir1 = LaporanHarian::where('status', StatusLaporan::Dikirim->value)->firstOrFail();
        $this->actingAs($kasir2)
            ->get(route('laporan-harian.show', $laporanLampauKasir1))
            ->assertForbidden();

        // Kasir 1 buka Laporan Hari Ini -> otomatis buat draf untuk hari ini (AB-53)
        $resHariIni = $this->actingAs($kasir1)->get('/laporan-harian/hari-ini');
        $laporanHariIni = LaporanHarian::whereDate('tanggal', now()->toDateString())->firstOrFail();
        $resHariIni->assertRedirect(route('laporan-harian.show', $laporanHariIni));
        $this->assertSame(StatusLaporan::Draf, $laporanHariIni->status);
        $this->assertSame($kasir1->id_pengguna, $laporanHariIni->id_pembuat);

        // AB-53: Kasir 2 membuka /laporan-harian/hari-ini pada hari yang sama -> mengarah ke laporan yang sama
        $this->actingAs($kasir2)
            ->get('/laporan-harian/hari-ini')
            ->assertRedirect(route('laporan-harian.show', $laporanHariIni));

        // AB-54: Ringkasan Laporan Harian sama dengan LM1 Dashboard periode Hari ini
        $resDashboardSebelum = $this->actingAs($manajer)->get('/dashboard?periode=hari_ini');
        $resDashboardSebelum->assertOk();
        $resDashboardSebelum->assertSee('1 transaksi');
        $resDashboardSebelum->assertSee('Rp83.000');

        $this->actingAs($kasir1)
            ->get(route('laporan-harian.show', $laporanHariIni))
            ->assertOk()
            ->assertSee('1 transaksi')
            ->assertSee('Rp83.000');

        // Tambah kendala bertaut ke panduan bahan menipis (AB-52, AB-55)
        $panduanMenipis = ArtikelPengetahuan::where('judul', 'Bahan menipis dan perlu diajukan pembelian')->firstOrFail();

        $this->actingAs($kasir1)
            ->post(route('laporan-harian.kendala.store', $laporanHariIni), [
                'uraian' => 'Susu hampir habis sebelum jam 3 sore',
                'id_artikel' => $panduanMenipis->id_artikel,
            ])
            ->assertRedirect(route('laporan-harian.show', $laporanHariIni));

        $this->actingAs($kasir1)
            ->get(route('laporan-harian.show', $laporanHariIni))
            ->assertOk()
            ->assertSee('Susu hampir habis sebelum jam 3 sore')
            ->assertSee($panduanMenipis->judul);

        // Kirim laporan (draf -> dikirim, AB-56)
        $this->actingAs($kasir1)
            ->patch(route('laporan-harian.kirim', $laporanHariIni))
            ->assertRedirect(route('laporan-harian.show', $laporanHariIni));

        $laporanHariIni->refresh();
        $this->assertSame(StatusLaporan::Dikirim, $laporanHariIni->status);

        // Kartu dashboard LM6 "menunggu tinjauan" bertambah menjadi 2
        $this->actingAs($manajer)
            ->get('/dashboard?periode=hari_ini')
            ->assertOk()
            ->assertSee('Laporan harian menunggu tinjauan: 2');

        // Coba tambah kendala setelah dikirim -> ditolak dengan pesan AB-56
        $this->actingAs($kasir1)
            ->from(route('laporan-harian.show', $laporanHariIni))
            ->post(route('laporan-harian.kendala.store', $laporanHariIni), [
                'uraian' => 'Kendala susulan setelah laporan dikirim',
            ])
            ->assertSessionHas('galat', 'Laporan yang sudah dikirim tidak dapat diubah.');

        // Manajer tinjau tanpa tindak lanjut -> ditolak (AB-57)
        $this->actingAs($manajer)
            ->from(route('laporan-harian.show', $laporanHariIni))
            ->patch(route('laporan-harian.tinjau', $laporanHariIni), [
                'tindak_lanjut' => '',
            ])
            ->assertSessionHasErrors(['tindak_lanjut']);

        $laporanHariIni->refresh();
        $this->assertSame(StatusLaporan::Dikirim, $laporanHariIni->status);

        // Manajer tinjau dengan "Tambah stok minimum susu" -> Ditinjau (final, AB-57)
        $this->actingAs($manajer)
            ->patch(route('laporan-harian.tinjau', $laporanHariIni), [
                'tindak_lanjut' => 'Tambah stok minimum susu',
            ])
            ->assertRedirect(route('laporan-harian.show', $laporanHariIni));

        $laporanHariIni->refresh();
        $this->assertSame(StatusLaporan::Ditinjau, $laporanHariIni->status);
        $this->assertSame($manajer->id_pengguna, $laporanHariIni->id_peninjau);
        $this->assertSame('Tambah stok minimum susu', $laporanHariIni->tindak_lanjut);

        // Kartu dashboard "menunggu tinjauan" berkurang 1 (2 -> 1)
        $this->actingAs($manajer)
            ->get('/dashboard?periode=hari_ini')
            ->assertOk()
            ->assertSee('Laporan harian menunggu tinjauan: 1');

        // Meninjau ulang laporan yang sudah Ditinjau ditolak dengan pesan AB-57
        $this->actingAs($manajer)
            ->from(route('laporan-harian.show', $laporanHariIni))
            ->patch(route('laporan-harian.tinjau', $laporanHariIni), [
                'tindak_lanjut' => 'Mencoba ubah tindak lanjut final',
            ])
            ->assertSessionHas('galat', 'Hanya laporan berstatus Dikirim yang dapat ditinjau.');
    }
}
