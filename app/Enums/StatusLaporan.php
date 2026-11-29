<?php

namespace App\Enums;

enum StatusLaporan: string
{
    case Draf = 'draf';
    case Dikirim = 'dikirim';
    case Ditinjau = 'ditinjau';

    public function label(): string
    {
        return match ($this) {
            self::Draf => 'Draf',
            self::Dikirim => 'Dikirim',
            self::Ditinjau => 'Ditinjau',
        };
    }
}
