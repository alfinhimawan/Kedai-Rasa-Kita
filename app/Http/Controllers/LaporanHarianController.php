<?php

namespace App\Http\Controllers;

use App\Enums\JenisArtikel;
use App\Enums\Peran;
use App\Enums\StatusLaporan;
use App\Http\Requests\SimpanKendalaRequest;
use App\Http\Requests\TinjauLaporanRequest;
use App\Models\ArtikelPengetahuan;
use App\Models\KendalaHarian;
use App\Models\LaporanHarian;
use App\Models\Pengguna;
use App\Services\LaporanHarianService;
use Carbon\Carbon;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class LaporanHarianController extends Controller
{
    public function __construct(
        private readonly LaporanHarianService $laporanService
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', LaporanHarian::class);

        /** @var Pengguna $pengguna */
        $pengguna = $request->user();

        $statusAktif = trim((string) $request->query('status', ''));
        $bulanAktif = trim((string) $request->query('bulan', ''));
        $hariIni = Carbon::now()->toDateString();

        $query = LaporanHarian::with(['pembuat', 'peninjau'])
            ->withCount('kendala');

        // AB-58: Kasir hanya melihat laporan yang dibuatnya atau laporan hari ini
        if ($pengguna->peran === Peran::Kasir) {
            $query->where(function ($q) use ($pengguna, $hariIni) {
                $q->where('id_pembuat', $pengguna->id_pengguna)
                    ->orWhereDate('tanggal', $hariIni);
            });
        }

        if ($statusAktif !== '' && StatusLaporan::tryFrom($statusAktif) !== null) {
            $query->where('status', $statusAktif);
        } else {
            $statusAktif = '';
        }

        if ($bulanAktif !== '' && preg_match('/^\d{4}-\d{2}$/', $bulanAktif) === 1) {
            [$tahun, $bulan] = explode('-', $bulanAktif);
            $query->whereYear('tanggal', (int) $tahun)
                ->whereMonth('tanggal', (int) $bulan);
        } else {
            $bulanAktif = '';
        }

        $daftarLaporan = $query
            ->orderByDesc('tanggal')
            ->orderByDesc('id_laporan')
            ->get();

        return view('laporan-harian.index', [
            'daftarLaporan' => $daftarLaporan,
            'statusAktif' => $statusAktif,
            'bulanAktif' => $bulanAktif,
            'daftarStatus' => StatusLaporan::cases(),
            'adalahKasir' => $pengguna->peran === Peran::Kasir,
        ]);
    }

    public function hariIni(Request $request): RedirectResponse
    {
        /** @var Pengguna $kasir */
        $kasir = $request->user();

        $laporan = $this->laporanService->bukaAtauBuatHariIni($kasir);

        return redirect()->route('laporan-harian.show', $laporan);
    }

    public function show(LaporanHarian $laporan): View
    {
        Gate::authorize('view', $laporan);

        $laporan->load(['pembuat', 'peninjau', 'kendala.artikel']);

        $ringkasan = $this->laporanService->ringkasanOtomatis($laporan);

        // AB-55: Dropdown kendala hanya menampilkan artikel berjenis panduan_masalah
        $daftarPanduanMasalah = ArtikelPengetahuan::where('jenis', JenisArtikel::PanduanMasalah->value)
            ->orderBy('judul')
            ->get();

        $adalahHariIni = $laporan->tanggal->toDateString() === Carbon::now()->toDateString();
        $bisaKelolaDraf = Gate::allows('kelolaDraf', $laporan)
            && $laporan->status === StatusLaporan::Draf;
        $bisaKirim = $bisaKelolaDraf && $adalahHariIni;
        $bisaTinjau = Gate::allows('tinjau', $laporan)
            && $laporan->status === StatusLaporan::Dikirim;

        return view('laporan-harian.show', [
            'laporan' => $laporan,
            'ringkasan' => $ringkasan,
            'daftarPanduanMasalah' => $daftarPanduanMasalah,
            'adalahHariIni' => $adalahHariIni,
            'bisaKelolaDraf' => $bisaKelolaDraf,
            'bisaKirim' => $bisaKirim,
            'bisaTinjau' => $bisaTinjau,
        ]);
    }

    public function tambahKendala(SimpanKendalaRequest $request, LaporanHarian $laporan): RedirectResponse
    {
        Gate::authorize('kelolaDraf', $laporan);

        try {
            $this->laporanService->tambahKendala($laporan, $request->validated());
        } catch (DomainException $e) {
            return back()
                ->withErrors(['laporan' => $e->getMessage()])
                ->with('galat', $e->getMessage())
                ->withInput();
        }

        return redirect()
            ->route('laporan-harian.show', $laporan)
            ->with('sukses', 'Kendala berhasil ditambahkan ke laporan.');
    }

    public function hapusKendala(LaporanHarian $laporan, KendalaHarian $kendala): RedirectResponse
    {
        Gate::authorize('kelolaDraf', $laporan);

        try {
            $this->laporanService->hapusKendala($laporan, $kendala);
        } catch (DomainException $e) {
            return back()
                ->withErrors(['laporan' => $e->getMessage()])
                ->with('galat', $e->getMessage());
        }

        return redirect()
            ->route('laporan-harian.show', $laporan)
            ->with('sukses', 'Kendala berhasil dihapus.');
    }

    public function kirim(LaporanHarian $laporan): RedirectResponse
    {
        Gate::authorize('kelolaDraf', $laporan);

        try {
            $this->laporanService->kirim($laporan);
        } catch (DomainException $e) {
            return back()
                ->withErrors(['laporan' => $e->getMessage()])
                ->with('galat', $e->getMessage());
        }

        return redirect()
            ->route('laporan-harian.show', $laporan)
            ->with('sukses', 'Laporan harian berhasil dikirim ke manajer.');
    }

    public function tinjau(TinjauLaporanRequest $request, LaporanHarian $laporan): RedirectResponse
    {
        Gate::authorize('tinjau', $laporan);

        /** @var Pengguna $manajer */
        $manajer = $request->user();

        try {
            $this->laporanService->tinjau(
                $laporan,
                $manajer,
                (string) $request->validated()['tindak_lanjut']
            );
        } catch (DomainException $e) {
            return back()
                ->withErrors(['laporan' => $e->getMessage()])
                ->with('galat', $e->getMessage())
                ->withInput();
        }

        return redirect()
            ->route('laporan-harian.show', $laporan)
            ->with('sukses', 'Laporan harian berhasil ditinjau dan disimpan.');
    }
}
