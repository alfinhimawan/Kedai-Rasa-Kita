<?php

namespace Database\Seeders;

use App\Models\Pengguna;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PenggunaSeeder extends Seeder
{
    public function run(): void
    {
        $sandi = Hash::make('rasakita123');

        Pengguna::insert([
            [
                'nama' => 'Budi Santoso',
                'email' => 'manajer@kedairasakita.id',
                'password' => $sandi,
                'peran' => 'manajer',
                'aktif' => true,
            ],
            [
                'nama' => 'Siti Rahmawati',
                'email' => 'kasir1@kedairasakita.id',
                'password' => $sandi,
                'peran' => 'kasir',
                'aktif' => true,
            ],
            [
                'nama' => 'Rizky Pratama',
                'email' => 'kasir2@kedairasakita.id',
                'password' => $sandi,
                'peran' => 'kasir',
                'aktif' => true,
            ],
            [
                'nama' => 'Dimas Saputra',
                'email' => 'dapur1@kedairasakita.id',
                'password' => $sandi,
                'peran' => 'staf_dapur',
                'aktif' => true,
            ],
            [
                'nama' => 'Lestari Putri',
                'email' => 'dapur2@kedairasakita.id',
                'password' => $sandi,
                'peran' => 'staf_dapur',
                'aktif' => true,
            ],
            [
                'nama' => 'Hendra Wijaya',
                'email' => 'gudang1@kedairasakita.id',
                'password' => $sandi,
                'peran' => 'staf_gudang',
                'aktif' => true,
            ],
            [
                'nama' => 'Andi Nugroho',
                'email' => 'admin@kedairasakita.id',
                'password' => $sandi,
                'peran' => 'admin',
                'aktif' => true,
            ],
            [
                'nama' => 'Rina Kartika',
                'email' => 'nonaktif@kedairasakita.id',
                'password' => $sandi,
                'peran' => 'kasir',
                'aktif' => false,
            ],
        ]);
    }
}
