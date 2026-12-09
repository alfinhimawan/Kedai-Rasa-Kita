<?php

namespace App\Services;

use App\Enums\StatusLaporan;
use App\Enums\StatusPembelian;
use App\Enums\StatusTransaksi;
use App\Models\BahanBaku;
use App\Models\DetailPembelian;
use App\Models\DetailPenjualan;
use App\Models\DokumenPembelian;
use App\Models\LaporanHarian;
use App\Models\TransaksiPenjualan;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    /**
     * AB-54: Hitung jumlah transaksi (tidak termasuk dibatalkan) dan total pendapatan pada satu tanggal.
     * Dipakai bersama oleh LM1 Dashboard dan ringkasan otomatis Laporan Harian agar angkanya selalu identik.
     *
     * @return array{jumlah_transaksi: int, pendapatan: float}
     */
    public function ringkasanPenjualanTanggal(string $tanggal): array
    {
        $idTransaksi = TransaksiPenjualan::whereDate('waktu_transaksi', $tanggal)
            ->where('status', '!=', StatusTransaksi::Dibatalkan->value)
            ->pluck('id_transaksi');

        $jumlahTransaksi = $idTransaksi->count();
        $pendapatan = $idTransaksi->isEmpty()
            ? 0.0
            : (float) DetailPenjualan::whereIn('id_transaksi', $idTransaksi)
                ->selectRaw('COALESCE(SUM(jumlah * harga_satuan), 0) as total')
                ->value('total');

        return [
            'jumlah_transaksi' => $jumlahTransaksi,
            'pendapatan' => $pendapatan,
        ];
    }

    /**
     * Hitung seluruh indikator dashboard manajemen LM1 s.d. LM6 langsung dari tabel transaksi, stok, pembelian, dan laporan harian.
     *
     * @return array<string, mixed>
     */
    public function ringkasan(string $periode = 'hari_ini'): array
    {
        if (! in_array($periode, ['hari_ini', '7_hari', '30_hari'], true)) {
            $periode = 'hari_ini';
        }

        $sekarang = Carbon::now();
        $hariIniStr = $sekarang->toDateString();

        [$tanggalMulai, $tanggalSelesai, $labelPeriode] = match ($periode) {
            '7_hari' => [
                $sekarang->copy()->subDays(6)->startOfDay(),
                $sekarang->copy()->endOfDay(),
                '7 hari terakhir',
            ],
            '30_hari' => [
                $sekarang->copy()->subDays(29)->startOfDay(),
                $sekarang->copy()->endOfDay(),
                '30 hari terakhir',
            ],
            default => [
                $sekarang->copy()->startOfDay(),
                $sekarang->copy()->endOfDay(),
                'Hari ini',
            ],
        };

        // LM1: Penjualan hari ini & Pendapatan hari ini (status != dibatalkan, AB-19, AB-54)
        $lm1 = $this->ringkasanPenjualanTanggal($hariIniStr);

        // LM2: Tren pendapatan harian (tampilkan rentang 30 hari terakhir untuk grafik, atau 7 hari bila filter 7_hari)
        $jumlahHariTren = $periode === '7_hari' ? 7 : 30;
        $awalTren = $sekarang->copy()->subDays($jumlahHariTren - 1)->startOfDay();

        $pendapatanPerTanggalRaw = DB::table('transaksi_penjualan as t')
            ->join('detail_penjualan as d', 'd.id_transaksi', '=', 't.id_transaksi')
            ->where('t.status', '!=', StatusTransaksi::Dibatalkan->value)
            ->whereBetween('t.waktu_transaksi', [$awalTren, $sekarang->copy()->endOfDay()])
            ->selectRaw('DATE(t.waktu_transaksi) as tanggal, SUM(d.jumlah * d.harga_satuan) as pendapatan')
            ->groupByRaw('DATE(t.waktu_transaksi)')
            ->pluck('pendapatan', 'tanggal');

        $trenHarian = [];
        for ($i = 0; $i < $jumlahHariTren; $i++) {
            $tgl = $awalTren->copy()->addDays($i);
            $kunci = $tgl->toDateString();
            $trenHarian[] = [
                'tanggal' => $kunci,
                'label' => $tgl->format('d').' '.$this->bulanSingkat((int) $tgl->format('n')),
                'pendapatan' => (float) ($pendapatanPerTanggalRaw[$kunci] ?? 0.0),
            ];
        }

        // LM3: Produk terlaris selama periode terpilih (status != dibatalkan, 5 teratas)
        $produkTerlaris = DB::table('detail_penjualan as d')
            ->join('transaksi_penjualan as t', 't.id_transaksi', '=', 'd.id_transaksi')
            ->join('produk as p', 'p.id_produk', '=', 'd.id_produk')
            ->where('t.status', '!=', StatusTransaksi::Dibatalkan->value)
            ->whereBetween('t.waktu_transaksi', [$tanggalMulai, $tanggalSelesai])
            ->select(
                'p.id_produk',
                'p.kode_produk',
                'p.nama_produk',
                DB::raw('SUM(d.jumlah) as total_terjual')
            )
            ->groupBy('p.id_produk', 'p.kode_produk', 'p.nama_produk')
            ->orderByDesc('total_terjual')
            ->orderBy('p.kode_produk')
            ->limit(5)
            ->get();

        // LM4: Stok menipis (stok_saat_ini < ambang_minimum)
        $stokMenipis = BahanBaku::whereColumn('stok_saat_ini', '<', 'ambang_minimum')
            ->orderBy('kode_bahan')
            ->get();

        // LM5: Ringkasan pembelian dalam periode (Diajukan, Disetujui, Diterima; dokumen Ditolak tidak dihitung)
        $dokumenPeriode = DokumenPembelian::whereBetween('tanggal_ajuan', [
            $tanggalMulai->toDateString(),
            $tanggalSelesai->toDateString(),
        ])->get();

        $jmlDiajukan = $dokumenPeriode->where('status', StatusPembelian::Diajukan)->count();
        $jmlDisetujui = $dokumenPeriode->where('status', StatusPembelian::Disetujui)->count();
        $dokumenDiterima = $dokumenPeriode->where('status', StatusPembelian::Diterima);
        $jmlDiterima = $dokumenDiterima->count();

        $idDokumenDiterima = $dokumenDiterima->pluck('id_dokumen');
        $totalBelanjaDiterima = $idDokumenDiterima->isEmpty()
            ? 0.0
            : (float) DetailPembelian::whereIn('id_dokumen', $idDokumenDiterima)
                ->selectRaw('COALESCE(SUM(jumlah_diterima * harga_aktual), 0) as total')
                ->value('total');

        // LM6: Jumlah laporan harian yang menunggu tinjauan manajer (status = dikirim)
        $laporanMenungguTinjauan = LaporanHarian::where('status', StatusLaporan::Dikirim->value)->count();

        return [
            'periode' => $periode,
            'labelPeriode' => $labelPeriode,
            'lm1' => $lm1,
            'lm2' => $trenHarian,
            'lm3' => $produkTerlaris,
            'lm4' => $stokMenipis,
            'lm5' => [
                'diajukan' => $jmlDiajukan,
                'disetujui' => $jmlDisetujui,
                'diterima' => $jmlDiterima,
                'total_belanja_diterima' => $totalBelanjaDiterima,
            ],
            'lm6' => [
                'menunggu_tinjauan' => $laporanMenungguTinjauan,
            ],
        ];
    }

    private function bulanSingkat(int $bulan): string
    {
        return [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ][$bulan] ?? '';
    }
}
