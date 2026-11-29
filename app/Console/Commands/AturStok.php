<?php

namespace App\Console\Commands;

use App\Enums\JenisMutasi;
use App\Enums\Peran;
use App\Models\BahanBaku;
use App\Models\MutasiStok;
use App\Models\Pengguna;
use App\Support\Format;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class AturStok extends Command
{
    protected $signature = 'stok:atur {kode_bahan} {jumlah} {--keterangan=Penyesuaian untuk pengujian}';

    protected $description = 'Menetapkan saldo stok bahan baku dan mencatat mutasi jenis koreksi untuk pengujian';

    public function handle(): int
    {
        $kodeBahan = strtoupper(trim((string) $this->argument('kode_bahan')));
        $jumlahBaru = (float) $this->argument('jumlah');
        $keterangan = trim((string) ($this->option('keterangan') ?: 'Penyesuaian untuk pengujian'));

        if ($jumlahBaru < 0) {
            $this->error('Jumlah stok tidak boleh negatif.');

            return self::FAILURE;
        }

        $admin = Pengguna::where('peran', Peran::Admin->value)->first()
            ?? Pengguna::first();

        if (! $admin) {
            $this->error('Data pengguna belum tersedia. Jalankan seeder terlebih dahulu.');

            return self::FAILURE;
        }

        $bahan = BahanBaku::where('kode_bahan', $kodeBahan)->first();

        if (! $bahan) {
            $this->error("Bahan baku dengan kode {$kodeBahan} tidak ditemukan.");

            return self::FAILURE;
        }

        DB::transaction(function () use ($bahan, $jumlahBaru, $keterangan, $admin) {
            $bahanTerkunci = BahanBaku::where('id_bahan', $bahan->id_bahan)
                ->lockForUpdate()
                ->firstOrFail();

            $stokLama = (float) $bahanTerkunci->stok_saat_ini;
            $selisih = $jumlahBaru - $stokLama;

            // AB-21, AB-22: Ubah stok_saat_ini disertai 1 baris mutasi_stok jenis koreksi
            $bahanTerkunci->update([
                'stok_saat_ini' => $jumlahBaru,
            ]);

            MutasiStok::create([
                'id_bahan' => $bahanTerkunci->id_bahan,
                'jenis' => JenisMutasi::Koreksi,
                'jumlah' => $selisih,
                'stok_sesudah' => $jumlahBaru,
                'id_transaksi' => null,
                'id_dokumen' => null,
                'id_pengguna' => $admin->id_pengguna,
                'waktu' => now(),
                'keterangan' => $keterangan,
            ]);
        });

        $bahan->refresh();
        $this->info(sprintf(
            'Stok [%s] %s diatur menjadi %s (%s).',
            $bahan->kode_bahan,
            $bahan->nama_bahan,
            Format::jumlah($bahan->stok_saat_ini, $bahan->satuan),
            $keterangan
        ));

        return self::SUCCESS;
    }
}
