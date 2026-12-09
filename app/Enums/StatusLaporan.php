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

    public function kelasBadge(): string
    {
        return match ($this) {
            self::Draf => 'bg-latar text-teks-redup border border-garis',
            self::Dikirim => 'bg-primer-muda text-primer',
            self::Ditinjau => 'bg-sukses-muda text-sukses',
        };
    }
}
