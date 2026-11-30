<?php

namespace App\Services;

use App\Models\DokumenPembelian;
use Carbon\CarbonInterface;

class PenomoranPembelian
{
    public function perkiraan(?CarbonInterface $waktu = null): string
    {
        $waktu = $waktu ?? now();
        $awalan = 'PB-'.$waktu->format('Ymd').'-';

        $terakhir = DokumenPembelian::where('nomor_dokumen', 'like', $awalan.'%')
            ->orderByDesc('nomor_dokumen')
            ->value('nomor_dokumen');

        $urutan = $terakhir ? ((int) substr($terakhir, -2)) + 1 : 1;

        return sprintf('%s%02d', $awalan, $urutan);
    }

    // AB-35: Nomor dokumen PB-YYYYMMDD-NN dibuat di dalam transaksi DB dengan lockForUpdate
    public function berikutnya(?CarbonInterface $waktu = null): string
    {
        $waktu = $waktu ?? now();
        $awalan = 'PB-'.$waktu->format('Ymd').'-';

        $barisTerakhir = DokumenPembelian::where('nomor_dokumen', 'like', $awalan.'%')
            ->orderByDesc('nomor_dokumen')
            ->lockForUpdate()
            ->first();

        $urutan = $barisTerakhir ? ((int) substr($barisTerakhir->nomor_dokumen, -2)) + 1 : 1;

        return sprintf('%s%02d', $awalan, $urutan);
    }
}
