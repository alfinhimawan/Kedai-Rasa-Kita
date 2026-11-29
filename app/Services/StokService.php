<?php

namespace App\Services;

use App\Enums\JenisMutasi;
use App\Exceptions\StokTidakCukupException;
use App\Models\BahanBaku;
use App\Models\MutasiStok;
use App\Models\Pengguna;
use App\Models\Produk;
use App\Models\TransaksiPenjualan;
use App\Support\Format;
use Carbon\CarbonInterface;
use DomainException;
use Illuminate\Support\Collection;

class StokService
{
    /**
     * AB-03, AB-06: Hitung total kebutuhan bahan dari seluruh item pesanan sekaligus.
     *
     * @param  Collection<int, Produk>  $produkMap
     * @param  array<int, int>  $items  [id_produk => jumlah]
     * @return array<int, float> [id_bahan => total_kebutuhan]
     */
    public function hitungKebutuhan(Collection $produkMap, array $items): array
    {
        $kebutuhan = [];

        foreach ($items as $idProduk => $jumlah) {
            /** @var Produk|null $produk */
            $produk = $produkMap->get($idProduk);

            if (! $produk || ! $produk->aktif) {
                throw new DomainException('Produk tidak ditemukan atau sedang nonaktif.');
            }

            // AB-03: Produk tanpa resep tidak bisa dijual
            if ($produk->resep->isEmpty()) {
                throw new DomainException("Produk {$produk->nama_produk} belum memiliki resep.");
            }

            // AB-06: Kebutuhan bahan dijumlahkan untuk seluruh item yang memakai bahan yang sama
            foreach ($produk->resep as $barisResep) {
                $idBahan = (int) $barisResep->id_bahan;
                $takaran = (float) $barisResep->jumlah_takaran;
                $kebutuhan[$idBahan] = ($kebutuhan[$idBahan] ?? 0.0) + ($jumlah * $takaran);
            }
        }

        ksort($kebutuhan);

        return $kebutuhan;
    }

    /**
     * AB-07, AB-08: Pastikan stok seluruh bahan mencukupi. Bila ada yang kurang, lempar StokTidakCukupException.
     *
     * @param  Collection<int, BahanBaku>  $bahanMap
     * @param  array<int, float>  $kebutuhan
     */
    public function pastikanCukup(Collection $bahanMap, array $kebutuhan): void
    {
        $pesanGalat = [];

        foreach ($kebutuhan as $idBahan => $jumlahButuh) {
            /** @var BahanBaku|null $bahan */
            $bahan = $bahanMap->get($idBahan);

            if (! $bahan) {
                continue;
            }

            $stokTersedia = (float) $bahan->stok_saat_ini;

            if ($jumlahButuh > $stokTersedia) {
                // AB-08: Format pesan galat stok wajib menyebut bahan, kebutuhan, dan ketersediaan dengan satuannya
                $pesanGalat[] = sprintf(
                    'Stok %s tidak cukup untuk pesanan ini: dibutuhkan %s, tersedia %s.',
                    $bahan->nama_bahan,
                    Format::jumlah($jumlahButuh, $bahan->satuan),
                    Format::jumlah($stokTersedia, $bahan->satuan)
                );
            }
        }

        if (! empty($pesanGalat)) {
            throw new StokTidakCukupException($pesanGalat);
        }
    }

    /**
     * AB-10, AB-21, AB-22: Kurangi stok bahan baku dan catat mutasi stok jenis penjualan.
     *
     * @param  Collection<int, BahanBaku>  $bahanMap
     * @param  array<int, float>  $kebutuhan
     */
    public function kurangiUntukPenjualan(
        TransaksiPenjualan $transaksi,
        Collection $bahanMap,
        array $kebutuhan,
        Pengguna $pelaku,
        CarbonInterface $waktu
    ): void {
        foreach ($kebutuhan as $idBahan => $jumlahButuh) {
            /** @var BahanBaku $bahan */
            $bahan = $bahanMap->get($idBahan);
            $saldoBaru = (float) $bahan->stok_saat_ini - (float) $jumlahButuh;

            $bahan->update([
                'stok_saat_ini' => $saldoBaru,
            ]);

            MutasiStok::create([
                'id_bahan' => $bahan->id_bahan,
                'jenis' => JenisMutasi::Penjualan,
                'jumlah' => -$jumlahButuh,
                'stok_sesudah' => $saldoBaru,
                'id_transaksi' => $transaksi->id_transaksi,
                'id_dokumen' => null,
                'id_pengguna' => $pelaku->id_pengguna,
                'waktu' => $waktu,
                'keterangan' => null,
            ]);
        }
    }

    /**
     * AB-18, AB-21, AB-22: Kembalikan stok dari baris mutasi penjualan asli milik transaksi yang dibatalkan.
     */
    public function kembalikanUntukPembatalan(
        TransaksiPenjualan $transaksi,
        Pengguna $pelaku,
        CarbonInterface $waktu
    ): void {
        $mutasiPenjualan = MutasiStok::where('id_transaksi', $transaksi->id_transaksi)
            ->where('jenis', JenisMutasi::Penjualan->value)
            ->orderBy('id_bahan')
            ->get();

        $daftarIdBahan = $mutasiPenjualan->pluck('id_bahan')->unique()->sort()->values()->all();

        $bahanMap = BahanBaku::whereIn('id_bahan', $daftarIdBahan)
            ->orderBy('id_bahan')
            ->lockForUpdate()
            ->get()
            ->keyBy('id_bahan');

        foreach ($mutasiPenjualan as $mutasiAsal) {
            /** @var BahanBaku $bahan */
            $bahan = $bahanMap->get($mutasiAsal->id_bahan);
            $jumlahKembali = abs((float) $mutasiAsal->jumlah);
            $saldoBaru = (float) $bahan->stok_saat_ini + $jumlahKembali;

            $bahan->update([
                'stok_saat_ini' => $saldoBaru,
            ]);

            MutasiStok::create([
                'id_bahan' => $bahan->id_bahan,
                'jenis' => JenisMutasi::Pembatalan,
                'jumlah' => $jumlahKembali,
                'stok_sesudah' => $saldoBaru,
                'id_transaksi' => $transaksi->id_transaksi,
                'id_dokumen' => null,
                'id_pengguna' => $pelaku->id_pengguna,
                'waktu' => $waktu,
                'keterangan' => null,
            ]);
        }
    }

    /**
     * AB-24: Hitung status ketersediaan produk (Tersedia / Menipis / Habis) berdasarkan resep dan stok bahan.
     *
     * @return array{status: string, label: string, porsi_maks: int}
     */
    public function ketersediaanProduk(Produk $produk): array
    {
        if ($produk->resep->isEmpty()) {
            return [
                'status' => 'habis',
                'label' => 'Habis',
                'porsi_maks' => 0,
            ];
        }

        $porsiMaks = PHP_INT_MAX;
        $adaBahanMenipis = false;

        foreach ($produk->resep as $barisResep) {
            $bahan = $barisResep->bahan;
            $takaran = (float) $barisResep->jumlah_takaran;

            if (! $bahan || $takaran <= 0) {
                return [
                    'status' => 'habis',
                    'label' => 'Habis',
                    'porsi_maks' => 0,
                ];
            }

            $porsiBahan = (int) floor((float) $bahan->stok_saat_ini / $takaran);
            if ($porsiBahan < $porsiMaks) {
                $porsiMaks = $porsiBahan;
            }

            if ($bahan->apakahMenipis()) {
                $adaBahanMenipis = true;
            }
        }

        if ($porsiMaks < 1) {
            return [
                'status' => 'habis',
                'label' => 'Habis',
                'porsi_maks' => 0,
            ];
        }

        if ($adaBahanMenipis) {
            return [
                'status' => 'menipis',
                'label' => 'Menipis',
                'porsi_maks' => $porsiMaks,
            ];
        }

        return [
            'status' => 'tersedia',
            'label' => 'Tersedia',
            'porsi_maks' => $porsiMaks,
        ];
    }
}
