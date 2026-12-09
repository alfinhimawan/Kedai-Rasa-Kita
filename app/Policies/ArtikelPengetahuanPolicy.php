<?php

namespace App\Policies;

use App\Enums\Peran;
use App\Models\ArtikelPengetahuan;
use App\Models\Pengguna;

class ArtikelPengetahuanPolicy
{
    public function viewAny(Pengguna $pengguna): bool
    {
        return true;
    }

    public function view(Pengguna $pengguna, ArtikelPengetahuan $artikel): bool
    {
        return true;
    }

    public function create(Pengguna $pengguna): bool
    {
        return in_array($pengguna->peran, [Peran::Admin, Peran::Manajer], true);
    }

    public function update(Pengguna $pengguna, ArtikelPengetahuan $artikel): bool
    {
        return in_array($pengguna->peran, [Peran::Admin, Peran::Manajer], true);
    }

    public function delete(Pengguna $pengguna, ArtikelPengetahuan $artikel): bool
    {
        return in_array($pengguna->peran, [Peran::Admin, Peran::Manajer], true);
    }
}
