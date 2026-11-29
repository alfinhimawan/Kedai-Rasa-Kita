<?php

namespace App\Services;

use App\Enums\StatusTransaksi;
use App\Models\BahanBaku;
use App\Models\DetailPenjualan;
use App\Models\LogStatusTransaksi;
use App\Models\Pengguna;
use App\Models\Produk;
use App\Models\TransaksiPenjualan;
use Illuminate\Support\Facades\DB;

class PenjualanService
{
    public function __construct(
        private readonly StokService $stok,
        private readonly PenomoranTransaksi $penomoran
    ) {}

    /**
     * AB-01 s.d. AB-14: Simpan transaksi penjualan baru di dalam satu DB::transaction.
     */
    public function simpan(Pengguna $kasir, array $data): TransaksiPenjualan
    {
        return DB::transaction(function () use ($kasir, $data) {
            // AB-01: Gabungkan produk yang sama dan pastikan jumlah bulat >= 1
            $items = $this->gabungItem($data['items'] ?? []);

            // AB-03: Ambil produk aktif beserta resepnya dari database server
            /** @var \Illuminate\Support\Collection<int, Produk> $produkMap */
            $produkMap = Produk::with('resep')
                ->whereIn('id_produk', array_keys($items))
                ->where('aktif', true)
                ->get()
                ->keyBy('id_produk');

            // AB-06: Hitung total kebutuhan per bahan dari seluruh item pesanan
            $kebutuhan = $this->stok->hitungKebutuhan($produkMap, $items);

            // AB-11: Kunci baris bahan_baku dengan lockForUpdate sebelum memeriksa dan mengurangi stok
            /** @var \Illuminate\Support\Collection<int, BahanBaku> $bahanMap */
            $bahanMap = BahanBaku::whereIn('id_bahan', array_keys($kebutuhan))
                ->orderBy('id_bahan')
                ->lockForUpdate()
                ->get()
                ->keyBy('id_bahan');

            // AB-07, AB-08: Pastikan semua bahan mencukupi (lempar StokTidakCukupException bila kurang)
            $this->stok->pastikanCukup($bahanMap, $kebutuhan);

            $waktu = now();

            // AB-12, AB-13: Buat nomor transaksi unik dengan kunci baris pada tanggal transaksi
            $nomorTransaksi = $this->penomoran->berikutnya($waktu);

            $catatan = isset($data['catatan']) ? trim((string) $data['catatan']) : null;
            if ($catatan === '') {
                $catatan = null;
            }

            // AB-09, AB-10 (1): Buat transaksi_penjualan berstatus diproses
            $transaksi = TransaksiPenjualan::create([
                'nomor_transaksi' => $nomorTransaksi,
                'waktu_transaksi' => $waktu,
                'id_kasir' => $kasir->id_pengguna,
                'jenis_layanan' => $data['jenis_layanan'],
                'metode_bayar' => $data['metode_bayar'],
                'status' => StatusTransaksi::Diproses,
                'catatan' => $catatan,
            ]);

            // AB-04, AB-05, AB-10 (2): Buat detail_penjualan dengan harga_satuan dari produk.harga_jual di server
            foreach ($items as $idProduk => $jumlah) {
                /** @var Produk $produk */
                $produk = $produkMap->get($idProduk);

                DetailPenjualan::create([
                    'id_transaksi' => $transaksi->id_transaksi,
                    'id_produk' => $produk->id_produk,
                    'jumlah' => $jumlah,
                    'harga_satuan' => $produk->harga_jual,
                ]);
            }

            // AB-10 (3): Buat 1 baris log_status_transaksi awal (status_lama NULL -> diproses)
            LogStatusTransaksi::create([
                'id_transaksi' => $transaksi->id_transaksi,
                'id_pengguna' => $kasir->id_pengguna,
                'status_lama' => null,
                'status_baru' => StatusTransaksi::Diproses,
                'keterangan' => null,
                'waktu_perubahan' => $waktu,
            ]);

            // AB-10 (4): Kurangi stok bahan baku dan catat mutasi_stok jenis penjualan
            $this->stok->kurangiUntukPenjualan($transaksi, $bahanMap, $kebutuhan, $kasir, $waktu);

            return $transaksi;
        });
    }

    /**
     * @param  array<int, array{id_produk: int|string, jumlah: int|string}>  $daftarItem
     * @return array<int, int>
     */
    private function gabungItem(array $daftarItem): array
    {
        $hasil = [];

        foreach ($daftarItem as $item) {
            $idProduk = (int) ($item['id_produk'] ?? 0);
            $jumlah = (int) ($item['jumlah'] ?? 0);

            if ($idProduk > 0 && $jumlah >= 1) {
                $hasil[$idProduk] = ($hasil[$idProduk] ?? 0) + $jumlah;
            }
        }

        return $hasil;
    }
}
