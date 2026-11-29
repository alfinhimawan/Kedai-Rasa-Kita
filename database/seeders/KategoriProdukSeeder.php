<?php

namespace Database\Seeders;

use App\Models\KategoriProduk;
use Illuminate\Database\Seeder;

class KategoriProdukSeeder extends Seeder
{
    public function run(): void
    {
        KategoriProduk::insert([
            ['nama_kategori' => 'Kopi'],
            ['nama_kategori' => 'Non-Kopi'],
            ['nama_kategori' => 'Makanan Ringan'],
            ['nama_kategori' => 'Makanan Berat'],
        ]);
    }
}
