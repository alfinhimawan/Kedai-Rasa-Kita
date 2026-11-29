<?php

namespace App\Services;

use App\Models\TransaksiPenjualan;
use Carbon\CarbonInterface;

class PenomoranTransaksi
{
    // AB-14: Nomor perkiraan untuk ditampilkan di form sebelum disimpan
    public function perkiraan(?CarbonInterface $waktu = null): string
    {
        $waktu = $waktu ?? now();
        $awalan = 'TRX-'.$waktu->format('Ymd').'-';

        $terakhir = TransaksiPenjualan::where('nomor_transaksi', 'like', $awalan.'%')
            ->orderByDesc('nomor_transaksi')
            ->value('nomor_transaksi');

        $urutan = $terakhir ? ((int) substr($terakhir, -4)) + 1 : 1;

        return sprintf('%s%04d', $awalan, $urutan);
    }

    // AB-12, AB-13: Nomor final dibuat di dalam transaksi DB dengan lockForUpdate
    public function berikutnya(?CarbonInterface $waktu = null): string
    {
        $waktu = $waktu ?? now();
        $awalan = 'TRX-'.$waktu->format('Ymd').'-';

        $barisTerakhir = TransaksiPenjualan::where('nomor_transaksi', 'like', $awalan.'%')
            ->orderByDesc('nomor_transaksi')
            ->lockForUpdate()
            ->first();

        $urutan = $barisTerakhir ? ((int) substr($barisTerakhir->nomor_transaksi, -4)) + 1 : 1;

        return sprintf('%s%04d', $awalan, $urutan);
    }
}
