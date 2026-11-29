<?php

namespace App\Enums;

enum JenisLayanan: string
{
    case MakanDiTempat = 'makan_di_tempat';
    case BawaPulang = 'bawa_pulang';

    public function label(): string
    {
        return match ($this) {
            self::MakanDiTempat => 'Makan di tempat',
            self::BawaPulang => 'Bawa pulang',
        };
    }
}
