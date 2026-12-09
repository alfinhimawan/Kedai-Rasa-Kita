<?php

namespace App\Services;

use App\Enums\JenisArtikel;
use App\Models\ArtikelPengetahuan;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PanduanService
{
    /**
     * AB-43, AB-44: Simpan artikel pengetahuan baru.
     *
     * @param  array<string, mixed>  $data
     */
    public function simpan(array $data): ArtikelPengetahuan
    {
        return DB::transaction(function () use ($data) {
            $adalahResep = ($data['jenis'] ?? '') === JenisArtikel::Resep->value;

            return ArtikelPengetahuan::create([
                'jenis' => $data['jenis'],
                'judul' => trim((string) $data['judul']),
                'isi' => trim((string) $data['isi']),
                // AB-43: id_produk hanya disimpan saat jenis = resep, selain itu NULL
                'id_produk' => $adalahResep ? (int) $data['id_produk'] : null,
                // AB-44: diperbarui_pada mengikuti waktu operasional (termasuk TANGGAL_SIMULASI)
                'diperbarui_pada' => Carbon::now(),
            ]);
        });
    }

    /**
     * AB-43, AB-44: Perbarui artikel pengetahuan yang sudah ada.
     *
     * @param  array<string, mixed>  $data
     */
    public function perbarui(ArtikelPengetahuan $artikel, array $data): ArtikelPengetahuan
    {
        return DB::transaction(function () use ($artikel, $data) {
            $adalahResep = ($data['jenis'] ?? '') === JenisArtikel::Resep->value;

            $artikel->update([
                'jenis' => $data['jenis'],
                'judul' => trim((string) $data['judul']),
                'isi' => trim((string) $data['isi']),
                'id_produk' => $adalahResep ? (int) $data['id_produk'] : null,
                'diperbarui_pada' => Carbon::now(),
            ]);

            return $artikel->refresh();
        });
    }

    /**
     * AB-47: Hapus artikel pengetahuan. Kendala terkait otomatis menjadi NULL lewat FK nullOnDelete.
     */
    public function hapus(ArtikelPengetahuan $artikel): void
    {
        DB::transaction(function () use ($artikel) {
            $artikel->delete();
        });
    }
}
