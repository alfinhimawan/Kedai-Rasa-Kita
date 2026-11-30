<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use App\Models\KategoriProduk;
use App\Models\Pemasok;
use App\Models\Produk;
use App\Models\ResepBahan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProdukController extends Controller
{
    public function index(Request $request): View
    {
        return $this->tampilkanHalaman($request, null);
    }

    public function create(Request $request): View
    {
        return $this->tampilkanHalaman($request, null, true);
    }

    public function edit(Request $request, Produk $produk): View
    {
        return $this->tampilkanHalaman($request, $produk, false, $produk);
    }

    public function store(Request $request): RedirectResponse
    {
        $resepInput = $this->bersihkanResep($request->input('resep', []));
        $request->merge(['resep_bersih' => $resepInput]);

        $validated = $request->validate([
            'kode_produk' => ['required', 'string', 'max:10', 'unique:produk,kode_produk'],
            'nama_produk' => ['required', 'string', 'max:100'],
            'id_kategori' => ['required', 'integer', 'exists:kategori_produk,id_kategori'],
            'harga_jual' => ['required', 'numeric', 'gt:0'],
            'aktif' => ['nullable', 'boolean'],
            'resep_bersih' => ['required', 'array', 'min:1'],
            'resep_bersih.*.id_bahan' => ['required', 'integer', 'exists:bahan_baku,id_bahan'],
            'resep_bersih.*.jumlah_takaran' => ['required', 'numeric', 'gt:0'],
        ], [
            'kode_produk.required' => 'Kode produk wajib diisi.',
            'kode_produk.unique' => 'Kode produk sudah digunakan.',
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'id_kategori.required' => 'Kategori produk wajib dipilih.',
            'harga_jual.required' => 'Harga jual wajib diisi.',
            'harga_jual.gt' => 'Harga jual harus lebih besar dari 0.',
            'resep_bersih.required' => 'Produk wajib memiliki minimal 1 bahan resep.',
            'resep_bersih.min' => 'Produk wajib memiliki minimal 1 bahan resep.',
            'resep_bersih.*.jumlah_takaran.gt' => 'Jumlah takaran bahan harus lebih besar dari 0.',
        ]);

        // AB-30, AB-31: Simpan produk beserta resep dalam satu DB::transaction
        $produk = DB::transaction(function () use ($validated, $request) {
            $produkBaru = Produk::create([
                'kode_produk' => strtoupper(trim($validated['kode_produk'])),
                'nama_produk' => trim($validated['nama_produk']),
                'id_kategori' => (int) $validated['id_kategori'],
                'harga_jual' => (float) $validated['harga_jual'],
                'aktif' => $request->boolean('aktif', true),
            ]);

            foreach ($validated['resep_bersih'] as $itemResep) {
                ResepBahan::create([
                    'id_produk' => $produkBaru->id_produk,
                    'id_bahan' => (int) $itemResep['id_bahan'],
                    'jumlah_takaran' => (float) $itemResep['jumlah_takaran'],
                ]);
            }

            return $produkBaru;
        });

        return redirect()
            ->route('master.produk.index', ['produk' => $produk->id_produk])
            ->with('sukses', "Produk {$produk->nama_produk} tersimpan.");
    }

    public function update(Request $request, Produk $produk): RedirectResponse
    {
        // Bila pengiriman dari panel kanan "Simpan Perubahan Resep" (_hanya_resep = 1)
        if ($request->boolean('_hanya_resep')) {
            $resepInput = $this->bersihkanResep($request->input('resep', []));
            $request->merge(['resep_bersih' => $resepInput]);

            $validated = $request->validate([
                'resep_bersih' => ['required', 'array', 'min:1'],
                'resep_bersih.*.id_bahan' => ['required', 'integer', 'exists:bahan_baku,id_bahan'],
                'resep_bersih.*.jumlah_takaran' => ['required', 'numeric', 'gt:0'],
            ], [
                'resep_bersih.required' => 'Produk wajib memiliki minimal 1 bahan resep.',
                'resep_bersih.min' => 'Produk wajib memiliki minimal 1 bahan resep.',
                'resep_bersih.*.jumlah_takaran.gt' => 'Jumlah takaran bahan harus lebih besar dari 0.',
            ]);

            DB::transaction(function () use ($produk, $validated) {
                ResepBahan::where('id_produk', $produk->id_produk)->delete();

                foreach ($validated['resep_bersih'] as $itemResep) {
                    ResepBahan::create([
                        'id_produk' => $produk->id_produk,
                        'id_bahan' => (int) $itemResep['id_bahan'],
                        'jumlah_takaran' => (float) $itemResep['jumlah_takaran'],
                    ]);
                }
            });

            return redirect()
                ->route('master.produk.index', ['produk' => $produk->id_produk])
                ->with('sukses', "Resep {$produk->nama_produk} diperbarui.");
        }

        $resepInput = $this->bersihkanResep($request->input('resep', []));
        $request->merge(['resep_bersih' => $resepInput]);

        $validated = $request->validate([
            'kode_produk' => [
                'required',
                'string',
                'max:10',
                Rule::unique('produk', 'kode_produk')->ignore($produk->id_produk, 'id_produk'),
            ],
            'nama_produk' => ['required', 'string', 'max:100'],
            'id_kategori' => ['required', 'integer', 'exists:kategori_produk,id_kategori'],
            'harga_jual' => ['required', 'numeric', 'gt:0'],
            'aktif' => ['nullable', 'boolean'],
            'resep_bersih' => ['required', 'array', 'min:1'],
            'resep_bersih.*.id_bahan' => ['required', 'integer', 'exists:bahan_baku,id_bahan'],
            'resep_bersih.*.jumlah_takaran' => ['required', 'numeric', 'gt:0'],
        ], [
            'kode_produk.required' => 'Kode produk wajib diisi.',
            'kode_produk.unique' => 'Kode produk sudah digunakan.',
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'id_kategori.required' => 'Kategori produk wajib dipilih.',
            'harga_jual.required' => 'Harga jual wajib diisi.',
            'harga_jual.gt' => 'Harga jual harus lebih besar dari 0.',
            'resep_bersih.required' => 'Produk wajib memiliki minimal 1 bahan resep.',
            'resep_bersih.min' => 'Produk wajib memiliki minimal 1 bahan resep.',
            'resep_bersih.*.jumlah_takaran.gt' => 'Jumlah takaran bahan harus lebih besar dari 0.',
        ]);

        DB::transaction(function () use ($produk, $validated, $request) {
            $produk->update([
                'kode_produk' => strtoupper(trim($validated['kode_produk'])),
                'nama_produk' => trim($validated['nama_produk']),
                'id_kategori' => (int) $validated['id_kategori'],
                'harga_jual' => (float) $validated['harga_jual'],
                'aktif' => $request->boolean('aktif'),
            ]);

            ResepBahan::where('id_produk', $produk->id_produk)->delete();

            foreach ($validated['resep_bersih'] as $itemResep) {
                ResepBahan::create([
                    'id_produk' => $produk->id_produk,
                    'id_bahan' => (int) $itemResep['id_bahan'],
                    'jumlah_takaran' => (float) $itemResep['jumlah_takaran'],
                ]);
            }
        });

        return redirect()
            ->route('master.produk.index', ['produk' => $produk->id_produk])
            ->with('sukses', "Produk {$produk->nama_produk} tersimpan.");
    }

    private function tampilkanHalaman(
        Request $request,
        ?Produk $produkTerpilih = null,
        bool $bukaModalTambah = false,
        ?Produk $produkEdit = null
    ): View {
        $daftarProduk = Produk::with(['kategori', 'resep.bahan'])
            ->orderBy('kode_produk')
            ->get();

        $daftarKategori = KategoriProduk::orderBy('id_kategori')->get();
        $daftarBahan = BahanBaku::orderBy('kode_bahan')->get();

        if (! $produkTerpilih) {
            $idPilih = (int) $request->query('produk', 0);
            if ($idPilih > 0) {
                $produkTerpilih = $daftarProduk->firstWhere('id_produk', $idPilih);
            }
            if (! $produkTerpilih) {
                $produkTerpilih = $daftarProduk->firstWhere('kode_produk', 'P04')
                    ?? $daftarProduk->first();
            }
        }

        // Saran kode berikutnya (AB-30: P + 2 digit)
        $kodeTerakhir = Produk::orderByDesc('kode_produk')->value('kode_produk');
        $angkaBerikut = $kodeTerakhir ? ((int) preg_replace('/\D/', '', $kodeTerakhir)) + 1 : 1;
        $saranKode = sprintf('P%02d', $angkaBerikut);

        return view('master.produk', [
            'daftarProduk' => $daftarProduk,
            'daftarKategori' => $daftarKategori,
            'daftarBahan' => $daftarBahan,
            'produkTerpilih' => $produkTerpilih,
            'produkEdit' => $produkEdit,
            'bukaModalTambah' => $bukaModalTambah,
            'saranKode' => $saranKode,
            'hitunganMaster' => [
                'produk' => $daftarProduk->count(),
                'bahan' => $daftarBahan->count(),
                'pemasok' => Pemasok::count(),
                'kategori' => $daftarKategori->count(),
            ],
        ]);
    }

    /**
     * AB-31: Setiap bahan hanya sekali per produk; gabungkan bila bahan yang sama diinput lebih dari sekali.
     *
     * @param  array<int, array{id_bahan?: mixed, jumlah_takaran?: mixed}>  $inputResep
     * @return array<int, array{id_bahan: int, jumlah_takaran: float}>
     */
    private function bersihkanResep(mixed $inputResep): array
    {
        if (! is_array($inputResep)) {
            return [];
        }

        $gabungan = [];
        foreach ($inputResep as $baris) {
            $idBahan = (int) ($baris['id_bahan'] ?? 0);
            $takaran = isset($baris['jumlah_takaran']) && $baris['jumlah_takaran'] !== ''
                ? (float) $baris['jumlah_takaran']
                : 0.0;

            if ($idBahan > 0) {
                if (! isset($gabungan[$idBahan])) {
                    $gabungan[$idBahan] = [
                        'id_bahan' => $idBahan,
                        'jumlah_takaran' => $takaran,
                    ];
                } else {
                    $gabungan[$idBahan]['jumlah_takaran'] += $takaran;
                }
            }
        }

        return array_values($gabungan);
    }
}
