<?php

namespace App\Http\Controllers;

use App\Enums\StatusPembelian;
use App\Models\BahanBaku;
use App\Models\DokumenPembelian;
use App\Models\Pemasok;
use App\Services\PanduanService;
use App\Services\PembelianService;
use App\Services\PenomoranPembelian;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PembelianController extends Controller
{
    public function index(Request $request, PanduanService $panduanService): View
    {
        $statusFilter = trim((string) $request->query('status', ''));
        if (! in_array($statusFilter, ['diajukan', 'disetujui', 'ditolak', 'diterima'], true)) {
            $statusFilter = '';
        }

        $hitunganPerStatus = DokumenPembelian::select('status', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        $jmlDiajukan = (int) ($hitunganPerStatus[StatusPembelian::Diajukan->value] ?? 0);
        $jmlDisetujui = (int) ($hitunganPerStatus[StatusPembelian::Disetujui->value] ?? 0);
        $jmlDitolak = (int) ($hitunganPerStatus[StatusPembelian::Ditolak->value] ?? 0);
        $jmlDiterima = (int) ($hitunganPerStatus[StatusPembelian::Diterima->value] ?? 0);
        $jmlSemua = $jmlDiajukan + $jmlDisetujui + $jmlDitolak + $jmlDiterima;

        $query = DokumenPembelian::with(['pemasok', 'pembuat', 'penyetuju', 'penerima', 'detail.bahan'])
            ->orderByDesc('tanggal_ajuan')
            ->orderByDesc('id_dokumen');

        if ($statusFilter !== '') {
            $query->where('status', $statusFilter);
        }

        $daftarDokumen = $query->paginate(10)->withQueryString();

        $idTerpilih = (int) $request->query('dokumen', 0);
        $dokumenTerpilih = null;

        if ($idTerpilih > 0) {
            $dokumenTerpilih = DokumenPembelian::with(['pemasok', 'pembuat', 'penyetuju', 'penerima', 'detail.bahan'])
                ->find($idTerpilih);
        }

        if (! $dokumenTerpilih) {
            $dokumenTerpilih = $daftarDokumen->first();
        }

        return view('pembelian.index', [
            'daftarDokumen' => $daftarDokumen,
            'dokumenTerpilih' => $dokumenTerpilih,
            'statusFilter' => $statusFilter,
            'panduanPenerimaan' => $panduanService->tautan('penerimaan'),
            'hitunganTab' => [
                '' => $jmlSemua,
                'diajukan' => $jmlDiajukan,
                'disetujui' => $jmlDisetujui,
                'ditolak' => $jmlDitolak,
                'diterima' => $jmlDiterima,
            ],
        ]);
    }

    public function create(Request $request, PenomoranPembelian $penomoran, PembelianService $service): View
    {
        $daftarPemasok = Pemasok::orderBy('id_pemasok')->get();
        /** @var \Illuminate\Database\Eloquent\Collection<int, BahanBaku> $daftarBahan */
        $daftarBahan = BahanBaku::with('pemasokUtama')->orderBy('kode_bahan')->get();

        // KF26: Bila dibuka dengan ?otomatis_menipis=1, isikan bahan yang sedang menipis
        $barisAwal = [];
        $idPemasokAwal = null;

        if ($request->boolean('otomatis_menipis')) {
            $bahanMenipis = $daftarBahan->filter(fn ($b) => $b->apakahMenipis());
            /** @var BahanBaku $b */
            foreach ($bahanMenipis as $b) {
                if ($idPemasokAwal === null && $b->id_pemasok_utama) {
                    $idPemasokAwal = $b->id_pemasok_utama;
                }
                $saranJumlah = max(1, ((float) $b->ambang_minimum * 2) - (float) $b->stok_saat_ini);
                $barisAwal[] = [
                    'id_bahan' => $b->id_bahan,
                    'jumlah_diajukan' => $saranJumlah,
                    'perkiraan_harga' => '',
                ];
            }
        }

        return view('pembelian.create', [
            'daftarPemasok' => $daftarPemasok,
            'daftarBahan' => $daftarBahan,
            'riwayatHarga' => $service->hargaTerakhir(),
            'nomorPerkiraan' => $penomoran->perkiraan(),
            'barisAwal' => $barisAwal,
            'idPemasokAwal' => $idPemasokAwal,
        ]);
    }

    public function store(Request $request, PembelianService $service): RedirectResponse
    {
        $validated = $request->validate([
            'id_pemasok' => ['required', 'integer', 'exists:pemasok,id_pemasok'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id_bahan' => ['required', 'integer', 'exists:bahan_baku,id_bahan'],
            'items.*.jumlah_diajukan' => ['required', 'numeric', 'gt:0'],
            'items.*.perkiraan_harga' => ['required', 'numeric', 'min:0'],
        ], [
            'id_pemasok.required' => 'Pilih pemasok.',
            'items.required' => 'Dokumen pembelian minimal berisi 1 bahan baku.',
            'items.min' => 'Dokumen pembelian minimal berisi 1 bahan baku.',
            'items.*.id_bahan.required' => 'Pilih bahan baku.',
            'items.*.jumlah_diajukan.required' => 'Jumlah diajukan wajib diisi.',
            'items.*.jumlah_diajukan.gt' => 'Jumlah diajukan harus lebih besar dari 0.',
            'items.*.perkiraan_harga.required' => 'Perkiraan harga wajib diisi.',
            'items.*.perkiraan_harga.min' => 'Perkiraan harga tidak boleh negatif.',
        ]);

        try {
            $dokumen = $service->ajukan($request->user(), $validated);

            return redirect()
                ->route('pembelian.index', ['dokumen' => $dokumen->id_dokumen])
                ->with('sukses', "Dokumen pembelian {$dokumen->nomor_dokumen} berhasil diajukan.");
        } catch (DomainException $e) {
            return back()
                ->withInput()
                ->with('galat', $e->getMessage())
                ->withErrors(['pembelian' => $e->getMessage()]);
        }
    }

    public function setujui(Request $request, DokumenPembelian $dokumen, PembelianService $service): RedirectResponse
    {
        try {
            $service->setujui(
                $dokumen,
                $request->user(),
                $request->input('catatan_keputusan')
            );

            return redirect()
                ->route('pembelian.index', ['dokumen' => $dokumen->id_dokumen])
                ->with('sukses', "Dokumen pembelian {$dokumen->nomor_dokumen} disetujui.");
        } catch (DomainException $e) {
            return back()
                ->withInput()
                ->with('galat', $e->getMessage())
                ->withErrors(['pembelian' => $e->getMessage()]);
        }
    }

    public function tolak(Request $request, DokumenPembelian $dokumen, PembelianService $service): RedirectResponse
    {
        if ($dokumen->status === StatusPembelian::Diajukan) {
            $request->validate([
                'catatan_keputusan' => ['required', 'string', 'max:255'],
            ], [
                'catatan_keputusan.required' => 'Catatan penolakan wajib diisi.',
            ]);
        }

        try {
            $service->tolak(
                $dokumen,
                $request->user(),
                (string) $request->input('catatan_keputusan', '')
            );

            return redirect()
                ->route('pembelian.index', ['dokumen' => $dokumen->id_dokumen])
                ->with('sukses', "Dokumen pembelian {$dokumen->nomor_dokumen} ditolak.");
        } catch (DomainException $e) {
            return back()
                ->withInput()
                ->with('galat', $e->getMessage())
                ->withErrors(['catatan_keputusan' => $e->getMessage()]);
        }
    }

    public function terima(Request $request, DokumenPembelian $dokumen, PembelianService $service): RedirectResponse
    {
        try {
            $service->terima(
                $dokumen,
                $request->user(),
                (array) $request->input('detail', [])
            );

            return redirect()
                ->route('pembelian.index', ['dokumen' => $dokumen->id_dokumen])
                ->with('sukses', "Penerimaan barang {$dokumen->nomor_dokumen} tercatat dan stok telah diperbarui.");
        } catch (DomainException $e) {
            return back()
                ->withInput()
                ->with('galat', $e->getMessage())
                ->withErrors(['penerimaan' => $e->getMessage()]);
        }
    }
}
