<?php

namespace Database\Seeders;

use App\Enums\JenisMutasi;
use App\Enums\StatusPembelian;
use App\Models\BahanBaku;
use App\Models\DetailPembelian;
use App\Models\DokumenPembelian;
use App\Models\MutasiStok;
use App\Models\Pemasok;
use App\Models\Pengguna;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class RiwayatPembelianSeeder extends Seeder
{
    /**
     * Seeder dokumen pembelian berstatus diterima pada tanggal lampau (5 hari sebelum hari ini)
     * untuk bahan utama (biji kopi, gula pasir, susu cair, telur) lengkap dengan mutasi_stok penerimaan
     * yang konsisten dengan stok awal BahanBakuSeeder.
     * Tidak mengubah saldo stok awal maupun angka uji hari ini (UJ-15, LM5 periode hari ini).
     */
    public function run(): void
    {
        $gudang = Pengguna::where('email', 'gudang1@kedairasakita.id')->first();
        $manajer = Pengguna::where('email', 'manajer@kedairasakita.id')->first();

        if (! $gudang || ! $manajer) {
            return;
        }

        $pemasok = Pemasok::pluck('id_pemasok', 'nama_pemasok');
        $bahan = BahanBaku::all()->keyBy('kode_bahan');

        $tanggalLampau = Carbon::now()->subDays(5);
        $tanggalStr = $tanggalLampau->toDateString();
        $awalan = 'PB-'.$tanggalLampau->format('Ymd').'-';

        $daftarDokumen = [
            [
                'nomor' => $awalan.'01',
                'pemasok' => 'Toko Kopi Sumber Rasa',
                'catatan' => 'Pengadaan stok awal biji kopi dan gula pasir',
                'jam' => 9,
                'items' => [
                    ['kode' => 'B01', 'jumlah' => 5000, 'harga' => 220],
                    ['kode' => 'B03', 'jumlah' => 6000, 'harga' => 18],
                ],
            ],
            [
                'nomor' => $awalan.'02',
                'pemasok' => 'Susu Segar Mandiri',
                'catatan' => 'Pengadaan stok awal susu cair',
                'jam' => 10,
                'items' => [
                    ['kode' => 'B02', 'jumlah' => 4000, 'harga' => 18],
                ],
            ],
            [
                'nomor' => $awalan.'03',
                'pemasok' => 'Pasar Segar Jaya',
                'catatan' => 'Pengadaan stok awal telur',
                'jam' => 11,
                'items' => [
                    ['kode' => 'B13', 'jumlah' => 120, 'harga' => 2000],
                ],
            ],
        ];

        foreach ($daftarDokumen as $spesifikasi) {
            $idPemasok = $pemasok[$spesifikasi['pemasok']] ?? null;
            if (! $idPemasok) {
                continue;
            }

            $dokumen = DokumenPembelian::firstOrCreate(
                ['nomor_dokumen' => $spesifikasi['nomor']],
                [
                    'id_pemasok' => $idPemasok,
                    'id_pembuat' => $gudang->id_pengguna,
                    'tanggal_ajuan' => $tanggalStr,
                    'status' => StatusPembelian::Diterima,
                    'id_penyetuju' => $manajer->id_pengguna,
                    'tanggal_keputusan' => $tanggalStr,
                    'catatan_keputusan' => $spesifikasi['catatan'],
                    'id_penerima' => $gudang->id_pengguna,
                    'tanggal_terima' => $tanggalStr,
                ]
            );

            if ($dokumen->detail()->count() > 0) {
                continue;
            }

            foreach ($spesifikasi['items'] as $baris) {
                /** @var BahanBaku|null $itemBahan */
                $itemBahan = $bahan->get($baris['kode']);
                if (! $itemBahan) {
                    continue;
                }

                DetailPembelian::create([
                    'id_dokumen' => $dokumen->id_dokumen,
                    'id_bahan' => $itemBahan->id_bahan,
                    'jumlah_diajukan' => $baris['jumlah'],
                    'perkiraan_harga' => $baris['harga'],
                    'jumlah_diterima' => $baris['jumlah'],
                    'harga_aktual' => $baris['harga'],
                ]);

                MutasiStok::create([
                    'id_bahan' => $itemBahan->id_bahan,
                    'jenis' => JenisMutasi::Penerimaan,
                    'jumlah' => $baris['jumlah'],
                    'stok_sesudah' => (float) $itemBahan->stok_saat_ini,
                    'id_transaksi' => null,
                    'id_dokumen' => $dokumen->id_dokumen,
                    'id_pengguna' => $gudang->id_pengguna,
                    'waktu' => $tanggalLampau->copy()->setTime($spesifikasi['jam'], 0, 0),
                    'keterangan' => 'Penerimaan stok awal',
                ]);
            }
        }
    }
}
