<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\MutasiStok;
use App\Services\PanduanService;
use Illuminate\View\View;

class StokController extends Controller
{
    public function __construct(
        private readonly PanduanService $panduanService
    ) {}
    public function index(): View
    {
        return $this->tampilkanHalaman(null);
    }

    public function show(BahanBaku $bahan): View
    {
        return $this->tampilkanHalaman($bahan);
    }

    private function tampilkanHalaman(?BahanBaku $bahanTerpilih): View
    {
        // Bahan menipis di atas, lalu urut kode_bahan
        /** @var \Illuminate\Database\Eloquent\Collection<int, BahanBaku> $daftarBahan */
        $daftarBahan = BahanBaku::with('pemasokUtama')
            ->orderByRaw('CASE WHEN stok_saat_ini < ambang_minimum THEN 0 ELSE 1 END')
            ->orderBy('kode_bahan')
            ->get();

        /** @var \Illuminate\Database\Eloquent\Collection<int, BahanBaku> $daftarBahanUrutKode */
        $daftarBahanUrutKode = $daftarBahan->sortBy('kode_bahan')->values();

        $totalBahan = $daftarBahan->count();
        $jumlahMenipis = $daftarBahan->filter(fn ($b) => $b->apakahMenipis())->count();
        $jumlahAman = $totalBahan - $jumlahMenipis;

        // K-18: Tanpa parameter bahan, pilih bahan menipis pertama; bila tidak ada, pilih B01
        if (! $bahanTerpilih) {
            /** @var BahanBaku|null $bahanTerpilih */
            $bahanTerpilih = $daftarBahanUrutKode->first(fn ($b) => $b->apakahMenipis())
                ?? $daftarBahanUrutKode->firstWhere('kode_bahan', 'B01')
                ?? $daftarBahanUrutKode->first();
        }

        $daftarMutasi = MutasiStok::with(['transaksi', 'dokumenPembelian', 'pengguna'])
            ->where('id_bahan', $bahanTerpilih?->id_bahan)
            ->orderByDesc('waktu')
            ->orderByDesc('id_mutasi')
            ->paginate(20)
            ->withQueryString();

        return view('stok.index', [
            'daftarBahan' => $daftarBahan,
            'daftarBahanUrutKode' => $daftarBahanUrutKode,
            'bahanTerpilih' => $bahanTerpilih,
            'daftarMutasi' => $daftarMutasi,
            'totalBahan' => $totalBahan,
            'jumlahAman' => $jumlahAman,
            'jumlahMenipis' => $jumlahMenipis,
            'panduanBahanMenipis' => $jumlahMenipis > 0 ? $this->panduanService->tautan('bahan_menipis') : null,
        ]);
    }
}
