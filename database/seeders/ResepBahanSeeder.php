<?php

namespace Database\Seeders;

use App\Models\BahanBaku;
use App\Models\Produk;
use App\Models\ResepBahan;
use Illuminate\Database\Seeder;

class ResepBahanSeeder extends Seeder
{
    public function run(): void
    {
        $produk = Produk::pluck('id_produk', 'kode_produk');
        $bahan = BahanBaku::pluck('id_bahan', 'kode_bahan');

        $resepPerProduk = [
            'P01' => ['B01' => 18],
            'P02' => ['B01' => 18],
            'P03' => ['B01' => 18, 'B02' => 150],
            'P04' => ['B01' => 18, 'B02' => 120, 'B03' => 10, 'B04' => 100],
            'P05' => ['B05' => 1, 'B03' => 15, 'B04' => 100],
            'P06' => ['B06' => 25, 'B02' => 150, 'B04' => 100],
            'P07' => ['B07' => 150, 'B15' => 50],
            'P08' => ['B08' => 2, 'B06' => 20, 'B18' => 10],
            'P09' => ['B09' => 2, 'B10' => 40, 'B15' => 60],
            'P10' => ['B11' => 200, 'B13' => 1, 'B15' => 20, 'B16' => 15, 'B17' => 30],
            'P11' => ['B12' => 150, 'B13' => 1, 'B15' => 20, 'B16' => 15, 'B17' => 30],
            'P12' => ['B14' => 120, 'B10' => 30, 'B15' => 60],
        ];

        $baris = [];
        foreach ($resepPerProduk as $kodeProduk => $daftarBahan) {
            foreach ($daftarBahan as $kodeBahan => $takaran) {
                $baris[] = [
                    'id_produk' => $produk[$kodeProduk],
                    'id_bahan' => $bahan[$kodeBahan],
                    'jumlah_takaran' => $takaran,
                ];
            }
        }

        ResepBahan::insert($baris);
    }
}
