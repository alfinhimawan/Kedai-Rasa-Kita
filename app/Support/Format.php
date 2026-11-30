<?php

namespace App\Support;

use App\Enums\Peran;
use App\Enums\Satuan;
use Carbon\Carbon;
use Carbon\CarbonInterface;

class Format
{
    private const HARI = [
        0 => 'Minggu',
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
    ];

    private const BULAN_SINGKAT = [
        1 => 'Jan',
        2 => 'Feb',
        3 => 'Mar',
        4 => 'Apr',
        5 => 'Mei',
        6 => 'Jun',
        7 => 'Jul',
        8 => 'Agu',
        9 => 'Sep',
        10 => 'Okt',
        11 => 'Nov',
        12 => 'Des',
    ];

    public static function rupiah(float|int|string|null $angka): string
    {
        return 'Rp'.number_format((float) $angka, 0, ',', '.');
    }

    public static function angka(float|int|string|null $nilai): string
    {
        $f = (float) $nilai;
        if (floor($f) == $f) {
            return number_format($f, 0, ',', '.');
        }

        return rtrim(rtrim(number_format($f, 2, ',', '.'), '0'), ',');
    }

    public static function jumlah(float|int|string|null $nilai, Satuan|string|null $satuan = null): string
    {
        $teks = self::angka($nilai);
        if ($satuan !== null) {
            $kodeSatuan = $satuan instanceof Satuan ? $satuan->value : $satuan;

            return $teks.' '.$kodeSatuan;
        }

        return $teks;
    }

    public static function tanggalWaktu(CarbonInterface|string|null $waktu): string
    {
        if ($waktu === null) {
            return '-';
        }

        $c = $waktu instanceof CarbonInterface ? $waktu : Carbon::parse($waktu);
        $bulan = self::BULAN_SINGKAT[(int) $c->format('n')] ?? $c->format('M');

        return sprintf('%s %s %s, %s', $c->format('d'), $bulan, $c->format('Y'), $c->format('H:i'));
    }

    public static function tanggalSingkat(CarbonInterface|string|null $waktu): string
    {
        if ($waktu === null) {
            return '-';
        }

        $c = $waktu instanceof CarbonInterface ? $waktu : Carbon::parse($waktu);
        $bulan = self::BULAN_SINGKAT[(int) $c->format('n')] ?? $c->format('M');

        return sprintf('%s %s %s', $c->format('d'), $bulan, $c->format('Y'));
    }

    public static function tanggalSidebar(CarbonInterface|string|null $waktu = null): string
    {
        $c = $waktu instanceof CarbonInterface
            ? $waktu
            : ($waktu !== null ? Carbon::parse($waktu) : Carbon::now());

        $hari = self::HARI[(int) $c->dayOfWeek] ?? $c->format('l');
        $bulan = self::BULAN_SINGKAT[(int) $c->format('n')] ?? $c->format('M');

        return sprintf('%s, %s %s %s', $hari, $c->format('d'), $bulan, $c->format('Y'));
    }

    public static function jamWib(CarbonInterface|string|null $waktu): string
    {
        if ($waktu === null) {
            return '-';
        }

        $c = $waktu instanceof CarbonInterface ? $waktu : Carbon::parse($waktu);

        return $c->format('H:i').' WIB';
    }

    // AB-28: Halaman awal sesuai peran setelah login (Tahap 2: manajer & admin -> Dashboard)
    public static function berandaPeran(Peran|string $peran): string
    {
        $nilai = $peran instanceof Peran ? $peran : Peran::from($peran);

        return match ($nilai) {
            Peran::Kasir => route('transaksi.create'),
            Peran::StafDapur => route('dapur.index'),
            Peran::StafGudang => route('stok.index'),
            Peran::Manajer, Peran::Admin => route('dashboard.index'),
        };
    }
}
