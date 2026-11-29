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
                'nama' => 'Manajer Kedai',
                'email' => 'manajer@kedairasakita.id',
                'password' => $sandi,
                'peran' => 'manajer',
                'aktif' => true,
            ],
            [
                'nama' => 'Kasir 1',
                'email' => 'kasir1@kedairasakita.id',
                'password' => $sandi,
                'peran' => 'kasir',
                'aktif' => true,
            ],
            [
                'nama' => 'Kasir 2',
                'email' => 'kasir2@kedairasakita.id',
                'password' => $sandi,
                'peran' => 'kasir',
                'aktif' => true,
            ],
            [
                'nama' => 'Staf Dapur 1',
                'email' => 'dapur1@kedairasakita.id',
                'password' => $sandi,
                'peran' => 'staf_dapur',
                'aktif' => true,
            ],
            [
                'nama' => 'Staf Dapur 2',
                'email' => 'dapur2@kedairasakita.id',
                'password' => $sandi,
                'peran' => 'staf_dapur',
                'aktif' => true,
            ],
            [
                'nama' => 'Staf Gudang 1',
                'email' => 'gudang1@kedairasakita.id',
                'password' => $sandi,
                'peran' => 'staf_gudang',
                'aktif' => true,
            ],
            [
                'nama' => 'Admin Sistem',
                'email' => 'admin@kedairasakita.id',
                'password' => $sandi,
                'peran' => 'admin',
                'aktif' => true,
            ],
            [
                'nama' => 'Kasir Nonaktif',
                'email' => 'nonaktif@kedairasakita.id',
                'password' => $sandi,
                'peran' => 'kasir',
                'aktif' => false,
            ],
        ]);
    }
}
