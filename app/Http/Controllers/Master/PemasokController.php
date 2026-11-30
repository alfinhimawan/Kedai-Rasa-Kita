<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use App\Models\KategoriProduk;
use App\Models\Pemasok;
use App\Models\Produk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PemasokController extends Controller
{
    public function index(): View
    {
        return $this->tampilkanHalaman(null);
    }

    public function create(): View
    {
        return $this->tampilkanHalaman(null);
    }

    public function edit(Pemasok $pemasok): View
    {
        return $this->tampilkanHalaman($pemasok);
    }

    public function store(Request $request): RedirectResponse
    {
        // AB-33: Pemasok: nama wajib, kontak wajib
        $validated = $request->validate([
            'nama_pemasok' => ['required', 'string', 'max:100'],
            'kontak' => ['required', 'string', 'max:50'],
        ], [
            'nama_pemasok.required' => 'Nama pemasok wajib diisi.',
            'kontak.required' => 'Kontak pemasok wajib diisi.',
        ]);

        $pemasok = Pemasok::create([
            'nama_pemasok' => trim($validated['nama_pemasok']),
            'kontak' => trim($validated['kontak']),
        ]);

        return redirect()
            ->route('master.pemasok.index')
            ->with('sukses', "Pemasok {$pemasok->nama_pemasok} tersimpan.");
    }

    public function update(Request $request, Pemasok $pemasok): RedirectResponse
    {
        $validated = $request->validate([
            'nama_pemasok' => ['required', 'string', 'max:100'],
            'kontak' => ['required', 'string', 'max:50'],
        ], [
            'nama_pemasok.required' => 'Nama pemasok wajib diisi.',
            'kontak.required' => 'Kontak pemasok wajib diisi.',
        ]);

        $pemasok->update([
            'nama_pemasok' => trim($validated['nama_pemasok']),
            'kontak' => trim($validated['kontak']),
        ]);

        return redirect()
            ->route('master.pemasok.index')
            ->with('sukses', "Pemasok {$pemasok->nama_pemasok} diperbarui.");
    }

    private function tampilkanHalaman(?Pemasok $pemasokEdit): View
    {
        $daftarPemasok = Pemasok::withCount('bahanBaku')->orderBy('id_pemasok')->get();

        return view('master.pemasok', [
            'daftarPemasok' => $daftarPemasok,
            'pemasokEdit' => $pemasokEdit,
            'hitunganMaster' => [
                'produk' => Produk::count(),
                'bahan' => BahanBaku::count(),
                'pemasok' => $daftarPemasok->count(),
                'kategori' => KategoriProduk::count(),
            ],
        ]);
    }
}
