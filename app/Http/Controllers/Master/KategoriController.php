<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use App\Models\KategoriProduk;
use App\Models\Pemasok;
use App\Models\Produk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KategoriController extends Controller
{
    public function index(): View
    {
        return $this->tampilkanHalaman(null);
    }

    public function create(): View
    {
        return $this->tampilkanHalaman(null);
    }

    public function edit(KategoriProduk $kategori): View
    {
        return $this->tampilkanHalaman($kategori);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:50', 'unique:kategori_produk,nama_kategori'],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique' => 'Nama kategori sudah digunakan.',
        ]);

        $kategori = KategoriProduk::create([
            'nama_kategori' => trim($validated['nama_kategori']),
        ]);

        return redirect()
            ->route('master.kategori.index')
            ->with('sukses', "Kategori {$kategori->nama_kategori} tersimpan.");
    }

    public function update(Request $request, KategoriProduk $kategori): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kategori' => [
                'required',
                'string',
                'max:50',
                Rule::unique('kategori_produk', 'nama_kategori')->ignore($kategori->id_kategori, 'id_kategori'),
            ],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique' => 'Nama kategori sudah digunakan.',
        ]);

        $kategori->update([
            'nama_kategori' => trim($validated['nama_kategori']),
        ]);

        return redirect()
            ->route('master.kategori.index')
            ->with('sukses', "Kategori {$kategori->nama_kategori} diperbarui.");
    }

    private function tampilkanHalaman(?KategoriProduk $kategoriEdit): View
    {
        $daftarKategori = KategoriProduk::withCount('produk')->orderBy('id_kategori')->get();

        return view('master.kategori', [
            'daftarKategori' => $daftarKategori,
            'kategoriEdit' => $kategoriEdit,
            'hitunganMaster' => [
                'produk' => Produk::count(),
                'bahan' => BahanBaku::count(),
                'pemasok' => Pemasok::count(),
                'kategori' => $daftarKategori->count(),
            ],
        ]);
    }
}
