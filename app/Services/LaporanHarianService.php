<?php

namespace App\Services;

use App\Enums\MetodeBayar;
use App\Enums\StatusLaporan;
use App\Enums\StatusTransaksi;
use App\Models\BahanBaku;
use App\Models\KendalaHarian;
use App\Models\LaporanHarian;
use App\Models\Pengguna;
use App\Models\TransaksiPenjualan;
use Carbon\Carbon;
use DomainException;
use Illuminate\Support\Facades\DB;

class LaporanHarianService
{
    public function __construct(
        private readonly DashboardService $dashboardService
    ) {}

    /**
     * AB-53, AB-59: Buka laporan hari ini; buat draf otomatis bila belum ada.
     * Satu laporan per tanggal (id_pembuat = kasir yang pertama membuka).
     */
    public function bukaAtauBuatHariIni(Pengguna $kasir): LaporanHarian
    {
        $hariIni = Carbon::now()->toDateString();

        return DB::transaction(function () use ($kasir, $hariIni) {
            $laporan = LaporanHarian::whereDate('tanggal', $hariIni)
                ->lockForUpdate()
                ->first();

            if ($laporan) {
                return $laporan;
            }

            return LaporanHarian::create([
                'tanggal' => $hariIni,
                'id_pembuat' => $kasir->id_pengguna,
                'status' => StatusLaporan::Draf,
                'id_peninjau' => null,
                'tindak_lanjut' => null,
            ]);
        });
    }

    /**
     * AB-54: Hitung ringkasan otomatis untuk tanggal laporan tanpa menyimpan ke tabel.
     * Jumlah transaksi dan pendapatan memakai ulang DashboardService::ringkasanPenjualanTanggal().
     *
     * @return array<string, mixed>
     */
    public function ringkasanOtomatis(LaporanHarian $laporan): array
    {
        $tanggalStr = $laporan->tanggal->toDateString();

        // Pakai ulang method DashboardService agar angka selalu 100% sama dengan LM1
        $ringkasanUtama = $this->dashboardService->ringkasanPenjualanTanggal($tanggalStr);

        // Jumlah transaksi dibatalkan pada tanggal tersebut
        $jumlahDibatalkan = TransaksiPenjualan::whereDate('waktu_transaksi', $tanggalStr)
            ->where('status', StatusTransaksi::Dibatalkan->value)
            ->count();

        // Rincian per metode bayar (tidak termasuk dibatalkan)
        $rincianMetodeRaw = DB::table('transaksi_penjualan as t')
            ->join('detail_penjualan as d', 'd.id_transaksi', '=', 't.id_transaksi')
            ->whereDate('t.waktu_transaksi', $tanggalStr)
            ->where('t.status', '!=', StatusTransaksi::Dibatalkan->value)
            ->selectRaw('t.metode_bayar, COUNT(DISTINCT t.id_transaksi) as jumlah_transaksi, COALESCE(SUM(d.jumlah * d.harga_satuan), 0) as total')
            ->groupBy('t.metode_bayar')
            ->get()
            ->keyBy('metode_bayar');

        $rincianMetode = [];
        foreach (MetodeBayar::cases() as $metode) {
            $row = $rincianMetodeRaw->get($metode->value);
            $rincianMetode[] = [
                'kode' => $metode->value,
                'label' => $metode->label(),
                'jumlah_transaksi' => (int) ($row->jumlah_transaksi ?? 0),
                'total' => (float) ($row->total ?? 0.0),
            ];
        }

        // 3 produk terlaris (jumlah porsi, tidak termasuk dibatalkan)
        $produkTerlaris = DB::table('detail_penjualan as d')
            ->join('transaksi_penjualan as t', 't.id_transaksi', '=', 'd.id_transaksi')
            ->join('produk as p', 'p.id_produk', '=', 'd.id_produk')
            ->whereDate('t.waktu_transaksi', $tanggalStr)
            ->where('t.status', '!=', StatusTransaksi::Dibatalkan->value)
            ->select(
                'p.id_produk',
                'p.kode_produk',
                'p.nama_produk',
                DB::raw('SUM(d.jumlah) as total_terjual')
            )
            ->groupBy('p.id_produk', 'p.kode_produk', 'p.nama_produk')
            ->orderByDesc('total_terjual')
            ->orderBy('p.kode_produk')
            ->limit(3)
            ->get();

        // Jumlah bahan berstatus Menipis saat ini
        $jumlahBahanMenipis = BahanBaku::whereColumn('stok_saat_ini', '<', 'ambang_minimum')->count();

        return [
            'jumlah_transaksi' => $ringkasanUtama['jumlah_transaksi'],
            'pendapatan' => $ringkasanUtama['pendapatan'],
            'jumlah_dibatalkan' => $jumlahDibatalkan,
            'rincian_metode' => $rincianMetode,
            'produk_terlaris' => $produkTerlaris,
            'jumlah_bahan_menipis' => $jumlahBahanMenipis,
        ];
    }

    /**
     * AB-55, AB-56, AB-59: Tambah kendala pada laporan berstatus draf.
     *
     * @param  array<string, mixed>  $data
     */
    public function tambahKendala(LaporanHarian $laporan, array $data): KendalaHarian
    {
        return DB::transaction(function () use ($laporan, $data) {
            /** @var LaporanHarian $terkunci */
            $terkunci = LaporanHarian::whereKey($laporan->id_laporan)
                ->lockForUpdate()
                ->firstOrFail();

            if ($terkunci->status !== StatusLaporan::Draf) {
                throw new DomainException('Laporan yang sudah dikirim tidak dapat diubah.');
            }

            return KendalaHarian::create([
                'id_laporan' => $terkunci->id_laporan,
                'uraian' => trim((string) $data['uraian']),
                'id_artikel' => ! empty($data['id_artikel']) ? (int) $data['id_artikel'] : null,
            ]);
        });
    }

    /**
     * AB-56, AB-59: Hapus kendala dari laporan berstatus draf.
     */
    public function hapusKendala(LaporanHarian $laporan, KendalaHarian $kendala): void
    {
        DB::transaction(function () use ($laporan, $kendala) {
            /** @var LaporanHarian $terkunci */
            $terkunci = LaporanHarian::whereKey($laporan->id_laporan)
                ->lockForUpdate()
                ->firstOrFail();

            if ($terkunci->status !== StatusLaporan::Draf) {
                throw new DomainException('Laporan yang sudah dikirim tidak dapat diubah.');
            }

            if ((int) $kendala->id_laporan !== (int) $terkunci->id_laporan) {
                throw new DomainException('Kendala tidak termasuk dalam laporan ini.');
            }

            $kendala->delete();
        });
    }

    /**
     * AB-56, AB-59: Kirim laporan (draf -> dikirim), hanya untuk laporan hari ini.
     */
    public function kirim(LaporanHarian $laporan): LaporanHarian
    {
        return DB::transaction(function () use ($laporan) {
            /** @var LaporanHarian $terkunci */
            $terkunci = LaporanHarian::whereKey($laporan->id_laporan)
                ->lockForUpdate()
                ->firstOrFail();

            if ($terkunci->status !== StatusLaporan::Draf) {
                throw new DomainException('Laporan yang sudah dikirim tidak dapat diubah.');
            }

            if ($terkunci->tanggal->toDateString() !== Carbon::now()->toDateString()) {
                throw new DomainException('Hanya laporan hari ini yang dapat dikirim.');
            }

            $terkunci->update([
                'status' => StatusLaporan::Dikirim,
            ]);

            return $terkunci->refresh();
        });
    }

    /**
     * AB-57, AB-59: Tinjau laporan oleh manajer (dikirim -> ditinjau, final).
     */
    public function tinjau(LaporanHarian $laporan, Pengguna $manajer, string $tindakLanjut): LaporanHarian
    {
        return DB::transaction(function () use ($laporan, $manajer, $tindakLanjut) {
            /** @var LaporanHarian $terkunci */
            $terkunci = LaporanHarian::whereKey($laporan->id_laporan)
                ->lockForUpdate()
                ->firstOrFail();

            if ($terkunci->status !== StatusLaporan::Dikirim) {
                throw new DomainException('Hanya laporan berstatus Dikirim yang dapat ditinjau.');
            }

            $terkunci->update([
                'status' => StatusLaporan::Ditinjau,
                'id_peninjau' => $manajer->id_pengguna,
                'tindak_lanjut' => trim($tindakLanjut),
            ]);

            return $terkunci->refresh();
        });
    }
}
