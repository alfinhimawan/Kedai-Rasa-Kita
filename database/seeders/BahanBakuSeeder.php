<?php

namespace Database\Seeders;

use App\Models\BahanBaku;
use App\Models\Pemasok;
use Illuminate\Database\Seeder;

class BahanBakuSeeder extends Seeder
{
    public function run(): void
    {
        $pemasok = Pemasok::pluck('id_pemasok', 'nama_pemasok');

        $ps1 = $pemasok['Toko Kopi Sumber Rasa'];
        $ps2 = $pemasok['Susu Segar Mandiri'];
        $ps3 = $pemasok['Grosir Sembako Makmur'];
        $ps4 = $pemasok['Pasar Segar Jaya'];
        $ps5 = $pemasok['Distributor Frozen Sejahtera'];

        // Stok awal di-seed langsung ke stok_saat_ini tanpa baris mutasi (saldo pembukaan)
        BahanBaku::insert([
            ['kode_bahan' => 'B01', 'nama_bahan' => 'Biji kopi', 'satuan' => 'g', 'stok_saat_ini' => 5000, 'ambang_minimum' => 1500, 'id_pemasok_utama' => $ps1],
            ['kode_bahan' => 'B02', 'nama_bahan' => 'Susu cair', 'satuan' => 'ml', 'stok_saat_ini' => 4000, 'ambang_minimum' => 2500, 'id_pemasok_utama' => $ps2],
            ['kode_bahan' => 'B03', 'nama_bahan' => 'Gula pasir', 'satuan' => 'g', 'stok_saat_ini' => 6000, 'ambang_minimum' => 2000, 'id_pemasok_utama' => $ps1],
            ['kode_bahan' => 'B04', 'nama_bahan' => 'Es batu', 'satuan' => 'g', 'stok_saat_ini' => 20000, 'ambang_minimum' => 6000, 'id_pemasok_utama' => $ps3],
            ['kode_bahan' => 'B05', 'nama_bahan' => 'Teh celup', 'satuan' => 'pcs', 'stok_saat_ini' => 100, 'ambang_minimum' => 30, 'id_pemasok_utama' => $ps3],
            ['kode_bahan' => 'B06', 'nama_bahan' => 'Bubuk cokelat', 'satuan' => 'g', 'stok_saat_ini' => 3000, 'ambang_minimum' => 800, 'id_pemasok_utama' => $ps3],
            ['kode_bahan' => 'B07', 'nama_bahan' => 'Kentang beku', 'satuan' => 'g', 'stok_saat_ini' => 8000, 'ambang_minimum' => 2000, 'id_pemasok_utama' => $ps5],
            ['kode_bahan' => 'B08', 'nama_bahan' => 'Roti tawar', 'satuan' => 'pcs', 'stok_saat_ini' => 40, 'ambang_minimum' => 12, 'id_pemasok_utama' => $ps3],
            ['kode_bahan' => 'B09', 'nama_bahan' => 'Pisang', 'satuan' => 'pcs', 'stok_saat_ini' => 40, 'ambang_minimum' => 12, 'id_pemasok_utama' => $ps4],
            ['kode_bahan' => 'B10', 'nama_bahan' => 'Tepung terigu', 'satuan' => 'g', 'stok_saat_ini' => 5000, 'ambang_minimum' => 1500, 'id_pemasok_utama' => $ps3],
            ['kode_bahan' => 'B11', 'nama_bahan' => 'Nasi putih matang', 'satuan' => 'g', 'stok_saat_ini' => 15000, 'ambang_minimum' => 4000, 'id_pemasok_utama' => $ps4],
            ['kode_bahan' => 'B12', 'nama_bahan' => 'Mi telur', 'satuan' => 'g', 'stok_saat_ini' => 6000, 'ambang_minimum' => 1500, 'id_pemasok_utama' => $ps3],
            ['kode_bahan' => 'B13', 'nama_bahan' => 'Telur', 'satuan' => 'pcs', 'stok_saat_ini' => 120, 'ambang_minimum' => 40, 'id_pemasok_utama' => $ps4],
            ['kode_bahan' => 'B14', 'nama_bahan' => 'Ayam fillet', 'satuan' => 'g', 'stok_saat_ini' => 8000, 'ambang_minimum' => 2500, 'id_pemasok_utama' => $ps4],
            ['kode_bahan' => 'B15', 'nama_bahan' => 'Minyak goreng', 'satuan' => 'ml', 'stok_saat_ini' => 10000, 'ambang_minimum' => 3000, 'id_pemasok_utama' => $ps3],
            ['kode_bahan' => 'B16', 'nama_bahan' => 'Kecap manis', 'satuan' => 'ml', 'stok_saat_ini' => 3000, 'ambang_minimum' => 800, 'id_pemasok_utama' => $ps3],
            ['kode_bahan' => 'B17', 'nama_bahan' => 'Sayuran campur', 'satuan' => 'g', 'stok_saat_ini' => 4000, 'ambang_minimum' => 1200, 'id_pemasok_utama' => $ps4],
            ['kode_bahan' => 'B18', 'nama_bahan' => 'Margarin', 'satuan' => 'g', 'stok_saat_ini' => 2000, 'ambang_minimum' => 500, 'id_pemasok_utama' => $ps3],
        ]);
    }
}
