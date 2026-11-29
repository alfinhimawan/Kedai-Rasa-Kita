<?php

namespace App\Enums;

enum JenisMutasi: string
{
    case Penjualan = 'penjualan';
    case Pembatalan = 'pembatalan';
    case Penerimaan = 'penerimaan';
    case Koreksi = 'koreksi';

    public function label(): string
    {
        return match ($this) {
            self::Penjualan => 'Penjualan',
            self::Pembatalan => 'Pembatalan',
            self::Penerimaan => 'Penerimaan',
            self::Koreksi => 'Koreksi',
        };
    }
}
