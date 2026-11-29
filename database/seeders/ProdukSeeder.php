<?php

namespace Database\Seeders;

use App\Models\KategoriProduk;
use App\Models\Produk;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $kategori = KategoriProduk::pluck('id_kategori', 'nama_kategori');

        Produk::insert([
            [
                'id_kategori' => $kategori['Kopi'],
                'kode_produk' => 'P01',
                'nama_produk' => 'Espresso',
                'harga_jual' => 15000,
                'aktif' => true,
            ],
            [
                'id_kategori' => $kategori['Kopi'],
                'kode_produk' => 'P02',
                'nama_produk' => 'Americano',
                'harga_jual' => 18000,
                'aktif' => true,
            ],
            [
                'id_kategori' => $kategori['Kopi'],
                'kode_produk' => 'P03',
                'nama_produk' => 'Cappuccino',
                'harga_jual' => 24000,
                'aktif' => true,
            ],
            [
                'id_kategori' => $kategori['Kopi'],
                'kode_produk' => 'P04',
                'nama_produk' => 'Es Kopi Susu',
                'harga_jual' => 22000,
                'aktif' => true,
            ],
            [
                'id_kategori' => $kategori['Non-Kopi'],
                'kode_produk' => 'P05',
                'nama_produk' => 'Es Teh Manis',
                'harga_jual' => 8000,
                'aktif' => true,
            ],
            [
                'id_kategori' => $kategori['Non-Kopi'],
                'kode_produk' => 'P06',
                'nama_produk' => 'Es Cokelat',
                'harga_jual' => 20000,
                'aktif' => true,
            ],
            [
                'id_kategori' => $kategori['Makanan Ringan'],
                'kode_produk' => 'P07',
                'nama_produk' => 'Kentang Goreng',
                'harga_jual' => 15000,
                'aktif' => true,
            ],
            [
                'id_kategori' => $kategori['Makanan Ringan'],
                'kode_produk' => 'P08',
                'nama_produk' => 'Roti Bakar Cokelat',
                'harga_jual' => 16000,
                'aktif' => true,
            ],
            [
                'id_kategori' => $kategori['Makanan Ringan'],
                'kode_produk' => 'P09',
                'nama_produk' => 'Pisang Goreng',
                'harga_jual' => 12000,
                'aktif' => true,
            ],
            [
                'id_kategori' => $kategori['Makanan Berat'],
                'kode_produk' => 'P10',
                'nama_produk' => 'Nasi Goreng',
                'harga_jual' => 25000,
                'aktif' => true,
            ],
            [
                'id_kategori' => $kategori['Makanan Berat'],
                'kode_produk' => 'P11',
                'nama_produk' => 'Mie Goreng',
                'harga_jual' => 23000,
                'aktif' => true,
            ],
            [
                'id_kategori' => $kategori['Makanan Berat'],
                'kode_produk' => 'P12',
                'nama_produk' => 'Ayam Goreng Tepung',
                'harga_jual' => 27000,
                'aktif' => true,
            ],
        ]);
    }
}
