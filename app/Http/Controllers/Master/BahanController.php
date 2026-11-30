<?php

namespace App\Http\Controllers\Master;

use App\Enums\Satuan;
use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use App\Models\KategoriProduk;
use App\Models\Pemasok;
use App\Models\Produk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BahanController extends Controller
{
    public function index(): View
    {
        return $this->tampilkanHalaman(null);
    }

    public function create(): View
    {
        return $this->tampilkanHalaman(null, true);
    }

    public function edit(BahanBaku $bahan): View
    {
        return $this->tampilkanHalaman($bahan);
    }

    public function store(Request $request): RedirectResponse
    {
        // AB-32: stok_saat_ini tidak bisa diubah lewat form; bahan baru dibuat dengan stok 0
        $validated = $request->validate([
            'kode_bahan' => ['required', 'string', 'max:10', 'unique:bahan_baku,kode_bahan'],
            'nama_bahan' => ['required', 'string', 'max:100'],
            'satuan' => ['required', Rule::enum(Satuan::class)],
            'ambang_minimum' => ['required', 'numeric', 'min:0'],
            'id_pemasok_utama' => ['nullable', 'integer', 'exists:pemasok,id_pemasok'],
        ], [
            'kode_bahan.required' => 'Kode bahan wajib diisi.',
            'kode_bahan.unique' => 'Kode bahan sudah digunakan.',
            'nama_bahan.required' => 'Nama bahan wajib diisi.',
            'satuan.required' => 'Satuan wajib dipilih.',
            'ambang_minimum.required' => 'Ambang minimum wajib diisi.',
            'ambang_minimum.min' => 'Ambang minimum tidak boleh negatif.',
        ]);

        $bahan = BahanBaku::create([
            'kode_bahan' => strtoupper(trim($validated['kode_bahan'])),
            'nama_bahan' => trim($validated['nama_bahan']),
            'satuan' => $validated['satuan'],
            'stok_saat_ini' => 0,
            'ambang_minimum' => (float) $validated['ambang_minimum'],
            'id_pemasok_utama' => ! empty($validated['id_pemasok_utama']) ? (int) $validated['id_pemasok_utama'] : null,
        ]);

        return redirect()
            ->route('master.bahan.index')
            ->with('sukses', "Bahan baku {$bahan->nama_bahan} tersimpan.");
    }

    public function update(Request $request, BahanBaku $bahan): RedirectResponse
    {
        // AB-32: stok_saat_ini tidak diubah melalui form master bahan
        $validated = $request->validate([
            'kode_bahan' => [
                'required',
                'string',
                'max:10',
                Rule::unique('bahan_baku', 'kode_bahan')->ignore($bahan->id_bahan, 'id_bahan'),
            ],
            'nama_bahan' => ['required', 'string', 'max:100'],
            'satuan' => ['required', Rule::enum(Satuan::class)],
            'ambang_minimum' => ['required', 'numeric', 'min:0'],
            'id_pemasok_utama' => ['nullable', 'integer', 'exists:pemasok,id_pemasok'],
        ], [
            'kode_bahan.required' => 'Kode bahan wajib diisi.',
            'kode_bahan.unique' => 'Kode bahan sudah digunakan.',
            'nama_bahan.required' => 'Nama bahan wajib diisi.',
            'satuan.required' => 'Satuan wajib dipilih.',
            'ambang_minimum.required' => 'Ambang minimum wajib diisi.',
            'ambang_minimum.min' => 'Ambang minimum tidak boleh negatif.',
        ]);

        $bahan->update([
            'kode_bahan' => strtoupper(trim($validated['kode_bahan'])),
            'nama_bahan' => trim($validated['nama_bahan']),
            'satuan' => $validated['satuan'],
            'ambang_minimum' => (float) $validated['ambang_minimum'],
            'id_pemasok_utama' => ! empty($validated['id_pemasok_utama']) ? (int) $validated['id_pemasok_utama'] : null,
        ]);

        return redirect()
            ->route('master.bahan.index')
            ->with('sukses', "Bahan baku {$bahan->nama_bahan} diperbarui.");
    }

    private function tampilkanHalaman(?BahanBaku $bahanEdit, bool $bukaTambah = false): View
    {
        $daftarBahan = BahanBaku::with('pemasokUtama')->orderBy('kode_bahan')->get();
        $daftarPemasok = Pemasok::orderBy('id_pemasok')->get();

        $kodeTerakhir = BahanBaku::orderByDesc('kode_bahan')->value('kode_bahan');
        $angkaBerikut = $kodeTerakhir ? ((int) preg_replace('/\D/', '', $kodeTerakhir)) + 1 : 1;
        $saranKode = sprintf('B%02d', $angkaBerikut);

        return view('master.bahan', [
            'daftarBahan' => $daftarBahan,
            'daftarPemasok' => $daftarPemasok,
            'bahanEdit' => $bahanEdit,
            'bukaTambah' => $bukaTambah,
            'saranKode' => $saranKode,
            'hitunganMaster' => [
                'produk' => Produk::count(),
                'bahan' => $daftarBahan->count(),
                'pemasok' => $daftarPemasok->count(),
                'kategori' => KategoriProduk::count(),
            ],
        ]);
    }
}
