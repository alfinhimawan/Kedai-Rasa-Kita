<?php

namespace App\Http\Controllers;

use App\Enums\JenisArtikel;
use App\Http\Requests\SimpanPanduanRequest;
use App\Models\ArtikelPengetahuan;
use App\Models\Produk;
use App\Services\PanduanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PanduanController extends Controller
{
    public function __construct(
        private readonly PanduanService $panduanService
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', ArtikelPengetahuan::class);

        $jenisFilter = trim((string) $request->query('jenis', ''));
        $nilaiJenisValid = array_map(fn (JenisArtikel $j) => $j->value, JenisArtikel::cases());
        if (! in_array($jenisFilter, $nilaiJenisValid, true)) {
            $jenisFilter = '';
        }

        $kataKunci = trim((string) $request->query('q', ''));

        $baseQuery = ArtikelPengetahuan::with('produk')
            ->when($kataKunci !== '', function ($q) use ($kataKunci) {
                $q->where(function ($sub) use ($kataKunci) {
                    $sub->where('judul', 'like', "%{$kataKunci}%")
                        ->orWhere('isi', 'like', "%{$kataKunci}%");
                });
            });

        // Hitungan per tab mengikuti kata kunci pencarian
        $semuaCocok = (clone $baseQuery)->get();
        $hitunganTab = ['' => $semuaCocok->count()];
        foreach (JenisArtikel::cases() as $j) {
            $hitunganTab[$j->value] = $semuaCocok->where('jenis', $j)->count();
        }

        $daftarArtikel = $baseQuery
            ->when($jenisFilter !== '', fn ($q) => $q->where('jenis', $jenisFilter))
            ->orderByDesc('diperbarui_pada')
            ->orderByDesc('id_artikel')
            ->get();

        return view('panduan.index', [
            'daftarArtikel' => $daftarArtikel,
            'jenisFilter' => $jenisFilter,
            'kataKunci' => $kataKunci,
            'hitunganTab' => $hitunganTab,
        ]);
    }

    public function show(ArtikelPengetahuan $artikel): View
    {
        Gate::authorize('view', $artikel);

        if ($artikel->jenis === JenisArtikel::Resep && $artikel->id_produk) {
            $artikel->load(['produk.kategori', 'produk.resep.bahan']);
        }

        // AB-46: Render Markdown aman dengan escape HTML dan blok tautan berbahaya
        $isiHtml = Str::markdown($artikel->isi, [
            'html_input' => 'escape',
            'allow_unsafe_links' => false,
        ]);

        return view('panduan.show', [
            'artikel' => $artikel,
            'isiHtml' => $isiHtml,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', ArtikelPengetahuan::class);

        $daftarProduk = Produk::with('kategori')
            ->orderBy('kode_produk')
            ->get();

        return view('panduan.form', [
            'artikel' => null,
            'daftarProduk' => $daftarProduk,
        ]);
    }

    public function store(SimpanPanduanRequest $request): RedirectResponse
    {
        Gate::authorize('create', ArtikelPengetahuan::class);

        $artikel = $this->panduanService->simpan($request->validated());

        return redirect()
            ->route('panduan.show', $artikel)
            ->with('sukses', "Panduan \"{$artikel->judul}\" berhasil disimpan.");
    }

    public function edit(ArtikelPengetahuan $artikel): View
    {
        Gate::authorize('update', $artikel);

        $daftarProduk = Produk::with('kategori')
            ->orderBy('kode_produk')
            ->get();

        return view('panduan.form', [
            'artikel' => $artikel,
            'daftarProduk' => $daftarProduk,
        ]);
    }

    public function update(SimpanPanduanRequest $request, ArtikelPengetahuan $artikel): RedirectResponse
    {
        Gate::authorize('update', $artikel);

        $artikel = $this->panduanService->perbarui($artikel, $request->validated());

        return redirect()
            ->route('panduan.show', $artikel)
            ->with('sukses', "Panduan \"{$artikel->judul}\" berhasil diperbarui.");
    }

    public function destroy(ArtikelPengetahuan $artikel): RedirectResponse
    {
        Gate::authorize('delete', $artikel);

        $judul = $artikel->judul;
        $this->panduanService->hapus($artikel);

        return redirect()
            ->route('panduan.index')
            ->with('sukses', "Panduan \"{$judul}\" telah dihapus.");
    }
}
