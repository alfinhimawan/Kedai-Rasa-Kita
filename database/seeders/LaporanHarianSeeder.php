<?php

namespace Database\Seeders;

use App\Enums\StatusLaporan;
use App\Models\ArtikelPengetahuan;
use App\Models\KendalaHarian;
use App\Models\LaporanHarian;
use App\Models\Pengguna;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class LaporanHarianSeeder extends Seeder
{
    /**
     * Seeder 2 laporan harian tanggal lampau (1 ditinjau, 1 dikirim) agar daftar tidak kosong.
     * TIDAK membuat laporan untuk hari ini sesuai aturan docs/12-tahap-final.md bagian D.
     */
    public function run(): void
    {
        $kasir1 = Pengguna::where('email', 'kasir1@kedairasakita.id')->first();
        $manajer = Pengguna::where('email', 'manajer@kedairasakita.id')->first();

        if (! $kasir1 || ! $manajer) {
            return;
        }

        $panduanStok = ArtikelPengetahuan::where('judul', 'Stok bahan tidak cukup saat input pesanan')->first();
        $panduanMenipis = ArtikelPengetahuan::where('judul', 'Bahan menipis dan perlu diajukan pembelian')->first();

        $duaHariLalu = Carbon::now()->subDays(2)->toDateString();
        $kemarin = Carbon::now()->subDay()->toDateString();

        // 1. Laporan 2 hari lalu — status Ditinjau (final)
        $laporanDitinjau = LaporanHarian::firstOrCreate(
            ['tanggal' => $duaHariLalu],
            [
                'id_pembuat' => $kasir1->id_pengguna,
                'status' => StatusLaporan::Ditinjau,
                'id_peninjau' => $manajer->id_pengguna,
                'tindak_lanjut' => 'Koordinasi dengan Staf Gudang untuk menambah buffer stok es batu pada jam ramai sore.',
            ]
        );

        if ($laporanDitinjau->kendala()->count() === 0) {
            KendalaHarian::create([
                'id_laporan' => $laporanDitinjau->id_laporan,
                'uraian' => 'Stok es batu sempat menipis menjelang jam pulang kantor karena lonjakan pesanan minuman dingin.',
                'id_artikel' => $panduanStok?->id_artikel,
            ]);
        }

        // 2. Laporan kemarin — status Dikirim (menunggu tinjauan manajer)
        $laporanDikirim = LaporanHarian::firstOrCreate(
            ['tanggal' => $kemarin],
            [
                'id_pembuat' => $kasir1->id_pengguna,
                'status' => StatusLaporan::Dikirim,
                'id_peninjau' => null,
                'tindak_lanjut' => null,
            ]
        );

        if ($laporanDikirim->kendala()->count() === 0) {
            KendalaHarian::create([
                'id_laporan' => $laporanDikirim->id_laporan,
                'uraian' => 'Susu cair mendekati ambang minimum saat pergantian shift sore, perlu pengecekan pengajuan pembelian.',
                'id_artikel' => $panduanMenipis?->id_artikel,
            ]);
        }
    }
}
