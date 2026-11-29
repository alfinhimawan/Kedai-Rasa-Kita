<?php

namespace Database\Seeders;

use App\Models\Pemasok;
use Illuminate\Database\Seeder;

class PemasokSeeder extends Seeder
{
    public function run(): void
    {
        Pemasok::insert([
            [
                'nama_pemasok' => 'Toko Kopi Sumber Rasa',
                'kontak' => '08xx-xxxx-0001',
            ],
            [
                'nama_pemasok' => 'Susu Segar Mandiri',
                'kontak' => '08xx-xxxx-0002',
            ],
            [
                'nama_pemasok' => 'Grosir Sembako Makmur',
                'kontak' => '08xx-xxxx-0003',
            ],
            [
                'nama_pemasok' => 'Pasar Segar Jaya',
                'kontak' => '08xx-xxxx-0004',
            ],
            [
                'nama_pemasok' => 'Distributor Frozen Sejahtera',
                'kontak' => '08xx-xxxx-0005',
            ],
        ]);
    }
}
