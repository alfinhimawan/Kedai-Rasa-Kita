<?php

namespace App\Policies;

use App\Enums\Peran;
use App\Models\LaporanHarian;
use App\Models\Pengguna;
use Carbon\Carbon;

class LaporanHarianPolicy
{
    public function viewAny(Pengguna $pengguna): bool
    {
        return in_array($pengguna->peran, [Peran::Kasir, Peran::Manajer, Peran::Admin], true);
    }

    /**
     * AB-58: Kasir hanya melihat laporan yang dibuatnya atau laporan hari ini; manajer & admin melihat semua.
     */
    public function view(Pengguna $pengguna, LaporanHarian $laporan): bool
    {
        if (in_array($pengguna->peran, [Peran::Manajer, Peran::Admin], true)) {
            return true;
        }

        if ($pengguna->peran === Peran::Kasir) {
            $adalahPembuat = (int) $laporan->id_pembuat === (int) $pengguna->id_pengguna;
            $adalahHariIni = $laporan->tanggal?->toDateString() === Carbon::now()->toDateString();

            return $adalahPembuat || $adalahHariIni;
        }

        return false;
    }

    /**
     * AB-53, AB-56: Kasir dapat mengelola kendala / mengirim laporan yang berhak ia buka (pembuat atau laporan hari ini).
     */
    public function kelolaDraf(Pengguna $pengguna, LaporanHarian $laporan): bool
    {
        if ($pengguna->peran !== Peran::Kasir) {
            return false;
        }

        return $this->view($pengguna, $laporan);
    }

    /**
     * AB-57: Hanya manajer yang boleh meninjau laporan harian.
     */
    public function tinjau(Pengguna $pengguna, LaporanHarian $laporan): bool
    {
        return $pengguna->peran === Peran::Manajer;
    }
}
