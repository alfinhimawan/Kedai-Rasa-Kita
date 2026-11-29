<?php

namespace App\Enums;

enum Peran: string
{
    case Admin = 'admin';
    case Manajer = 'manajer';
    case Kasir = 'kasir';
    case StafGudang = 'staf_gudang';
    case StafDapur = 'staf_dapur';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin Sistem',
            self::Manajer => 'Manajer/Pemilik',
            self::Kasir => 'Kasir',
            self::StafGudang => 'Staf Gudang',
            self::StafDapur => 'Staf Dapur',
        };
    }
}
