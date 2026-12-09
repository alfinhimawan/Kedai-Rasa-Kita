<?php

namespace App\Services;

use App\Enums\JenisArtikel;
use App\Models\ArtikelPengetahuan;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PanduanService
{
    /**
     * Cache tautan artikel per request berdasarkan kunci di config/panduan.php.
     *
     * @var array<string, ArtikelPengetahuan|null>
     */
    private array $cacheTautan = [];

    /**
     * KF24: Ambil artikel panduan berdasarkan kunci konfigurasi di config/panduan.php.
     * Mengembalikan null (tanpa error) bila kunci atau artikel tidak ditemukan.
     */
    public function tautan(string $kunci): ?ArtikelPengetahuan
    {
        if (array_key_exists($kunci, $this->cacheTautan)) {
            return $this->cacheTautan[$kunci];
        }

        $judul = config("panduan.tautan.{$kunci}");
        if (! is_string($judul) || trim($judul) === '') {
            return $this->cacheTautan[$kunci] = null;
        }

        return $this->cacheTautan[$kunci] = ArtikelPengetahuan::where('judul', $judul)->first();
    }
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
