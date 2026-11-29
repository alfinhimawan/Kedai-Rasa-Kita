<?php

namespace App\Enums;

enum JenisArtikel: string
{
    case Resep = 'resep';
    case SopPelayanan = 'sop_pelayanan';
    case SopPengolahan = 'sop_pengolahan';
    case PanduanMasalah = 'panduan_masalah';

    public function label(): string
    {
        return match ($this) {
            self::Resep => 'Resep',
            self::SopPelayanan => 'SOP Pelayanan',
            self::SopPengolahan => 'SOP Pengolahan',
            self::PanduanMasalah => 'Panduan Masalah',
        };
    }
}
