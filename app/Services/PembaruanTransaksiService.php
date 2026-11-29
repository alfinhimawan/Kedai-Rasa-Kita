<?php

namespace App\Services;

use App\Enums\StatusTransaksi;
use App\Models\LogStatusTransaksi;
use App\Models\Pengguna;
use App\Models\TransaksiPenjualan;
use DomainException;
use Illuminate\Support\Facades\DB;

class PembaruanTransaksiService
{
    public function __construct(
        private readonly StokService $stok
    ) {}

    /**
     * AB-15, AB-20: Ubah metode bayar dan catatan tanpa menulis log status dan tanpa mengubah stok.
     */
    public function ubahPembayaran(TransaksiPenjualan $transaksi, array $data): TransaksiPenjualan
    {
        return DB::transaction(function () use ($transaksi, $data) {
            /** @var TransaksiPenjualan $trx */
            $trx = TransaksiPenjualan::where('id_transaksi', $transaksi->id_transaksi)
                ->lockForUpdate()
                ->firstOrFail();

            $this->pastikanMasihDiproses($trx);

            $catatan = isset($data['catatan']) ? trim((string) $data['catatan']) : null;
            if ($catatan === '') {
                $catatan = null;
            }

            $trx->update([
                'metode_bayar' => $data['metode_bayar'],
                'catatan' => $catatan,
            ]);

            return $trx;
        });
    }

    /**
     * AB-15: Tandai transaksi selesai dan tulis 1 baris log_status_transaksi (diproses -> selesai).
     */
    public function tandaiSelesai(TransaksiPenjualan $transaksi, Pengguna $pelaku): TransaksiPenjualan
    {
        return DB::transaction(function () use ($transaksi, $pelaku) {
            /** @var TransaksiPenjualan $trx */
            $trx = TransaksiPenjualan::where('id_transaksi', $transaksi->id_transaksi)
                ->lockForUpdate()
                ->firstOrFail();

            $this->pastikanMasihDiproses($trx);

            $waktu = now();

            $trx->update([
                'status' => StatusTransaksi::Selesai,
            ]);

            LogStatusTransaksi::create([
                'id_transaksi' => $trx->id_transaksi,
                'id_pengguna' => $pelaku->id_pengguna,
                'status_lama' => StatusTransaksi::Diproses,
                'status_baru' => StatusTransaksi::Selesai,
                'keterangan' => null,
                'waktu_perubahan' => $waktu,
            ]);

            return $trx;
        });
    }

    /**
     * AB-15, AB-17, AB-18: Batalkan transaksi dengan alasan wajib, tulis log status, dan kembalikan stok.
     */
    public function batalkan(TransaksiPenjualan $transaksi, Pengguna $pelaku, string $alasan): TransaksiPenjualan
    {
        return DB::transaction(function () use ($transaksi, $pelaku, $alasan) {
            /** @var TransaksiPenjualan $trx */
            $trx = TransaksiPenjualan::where('id_transaksi', $transaksi->id_transaksi)
                ->lockForUpdate()
                ->firstOrFail();

            $this->pastikanMasihDiproses($trx);

            $alasanBersih = trim($alasan);
            if ($alasanBersih === '') {
                throw new DomainException('Alasan pembatalan wajib diisi.');
            }
            if (mb_strlen($alasanBersih) < 5) {
                throw new DomainException('Alasan pembatalan minimal 5 karakter.');
            }

            $waktu = now();

            // AB-18 (1): Ubah status menjadi dibatalkan
            $trx->update([
                'status' => StatusTransaksi::Dibatalkan,
            ]);

            // AB-18 (2): Tulis log status dengan alasan
            LogStatusTransaksi::create([
                'id_transaksi' => $trx->id_transaksi,
                'id_pengguna' => $pelaku->id_pengguna,
                'status_lama' => StatusTransaksi::Diproses,
                'status_baru' => StatusTransaksi::Dibatalkan,
                'keterangan' => $alasanBersih,
                'waktu_perubahan' => $waktu,
            ]);

            // AB-18 (3, 4): Kembalikan stok dari baris mutasi penjualan milik transaksi ini
            $this->stok->kembalikanUntukPembatalan($trx, $pelaku, $waktu);

            return $trx;
        });
    }

    // AB-15: Tolak bila status bukan diproses
    private function pastikanMasihDiproses(TransaksiPenjualan $trx): void
    {
        if ($trx->status !== StatusTransaksi::Diproses) {
            throw new DomainException("Transaksi sudah {$trx->status->label()} dan tidak dapat diubah.");
        }
    }
}
