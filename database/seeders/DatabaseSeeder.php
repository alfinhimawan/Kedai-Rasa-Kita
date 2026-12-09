<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            PenggunaSeeder::class,
            KategoriProdukSeeder::class,
            PemasokSeeder::class,
            ProdukSeeder::class,
            BahanBakuSeeder::class,
            ResepBahanSeeder::class,
            RiwayatPembelianSeeder::class,
            ArtikelPengetahuanSeeder::class,
            LaporanHarianSeeder::class,
        ]);
    }
}
