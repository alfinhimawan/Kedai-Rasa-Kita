<?php

namespace App\Http\Controllers;

use App\Enums\Peran;
use App\Enums\StatusTransaksi;
use App\Exceptions\StokTidakCukupException;
use App\Http\Requests\SimpanTransaksiRequest;
use App\Models\KategoriProduk;
use App\Models\Pengguna;
use App\Models\Produk;
use App\Models\TransaksiPenjualan;
use App\Services\PanduanService;
use App\Services\PenjualanService;
use App\Services\PenomoranTransaksi;
use App\Services\StokService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class TransaksiController extends Controller
{
    public function create(
        StokService $stokService,
        PenomoranTransaksi $penomoran,
        PanduanService $panduanService
    ): View {
        $daftarKategori = KategoriProduk::orderBy('id_kategori')->get();

        /** @var \Illuminate\Database\Eloquent\Collection<int, Produk> $daftarProduk */
        $daftarProduk = Produk::with(['kategori', 'resep.bahan'])
            ->where('aktif', true)
            ->orderBy('kode_produk')
            ->get();

        $ketersediaan = [];
        /** @var Produk $produk */
        foreach ($daftarProduk as $produk) {
            $ketersediaan[$produk->id_produk] = $stokService->ketersediaanProduk($produk);
        }

        return view('transaksi.create', [
            'daftarKategori' => $daftarKategori,
            'daftarProduk' => $daftarProduk,
            'ketersediaan' => $ketersediaan,
            'nomorPerkiraan' => $penomoran->perkiraan(),
            'panduanStokKurang' => $panduanService->tautan('stok_tidak_cukup'),
        ]);
    }

    public function store(SimpanTransaksiRequest $request, PenjualanService $penjualanService): RedirectResponse
    {
        try {
            $transaksi = $penjualanService->simpan($request->user(), $request->validated());

            return redirect()
                ->route('transaksi.show', $transaksi)
                ->with('sukses', "Transaksi {$transaksi->nomor_transaksi} tersimpan.");
        } catch (StokTidakCukupException $e) {
            return back()
                ->withInput()
                ->withErrors(['stok' => $e->daftarPesan()]);
        } catch (DomainException $e) {
            return back()
                ->withInput()
                ->withErrors(['bisnis' => $e->getMessage()]);
        }
    }

    public function index(Request $request): View
    {
        $pengguna = $request->user();
        $adalahKasir = $pengguna->peran === Peran::Kasir;

        // K-19: Tanpa parameter URL, daftar langsung disaring ke hari ini (mengikuti TANGGAL_SIMULASI)
        $hariIni = now()->toDateString();
        $adaParamTanggal = $request->has('tanggal_dari') || $request->has('tanggal_sampai');
        $tanggalDari = $adaParamTanggal ? trim((string) $request->query('tanggal_dari', '')) : $hariIni;
        $tanggalSampai = $adaParamTanggal ? trim((string) $request->query('tanggal_sampai', '')) : $hariIni;

        $statusFilter = trim((string) $request->query('status', ''));
        $nomorFilter = trim((string) $request->query('nomor', ''));

        // AB-25: Kasir hanya boleh melihat transaksinya sendiri
        $idKasirFilter = $adalahKasir
            ? (int) $pengguna->id_pengguna
            : (int) $request->query('id_kasir', 0);

        $queryDasar = TransaksiPenjualan::query();

        if ($tanggalDari !== '') {
            $queryDasar->whereDate('waktu_transaksi', '>=', $tanggalDari);
        }
        if ($tanggalSampai !== '') {
            $queryDasar->whereDate('waktu_transaksi', '<=', $tanggalSampai);
        }
        if ($idKasirFilter > 0) {
            $queryDasar->where('id_kasir', $idKasirFilter);
        }
        if ($nomorFilter !== '') {
            $queryDasar->where('nomor_transaksi', 'like', '%'.$nomorFilter.'%');
        }

        // Hitungan per status untuk tab
        $hitunganPerStatus = (clone $queryDasar)
            ->select('status', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        $jumlahDiproses = (int) ($hitunganPerStatus[StatusTransaksi::Diproses->value] ?? 0);
        $jumlahSelesai = (int) ($hitunganPerStatus[StatusTransaksi::Selesai->value] ?? 0);
        $jumlahDibatalkan = (int) ($hitunganPerStatus[StatusTransaksi::Dibatalkan->value] ?? 0);
        $jumlahSemua = $jumlahDiproses + $jumlahSelesai + $jumlahDibatalkan;

        $queryTabel = (clone $queryDasar)
            ->with(['kasir', 'detail'])
            ->orderByDesc('waktu_transaksi')
            ->orderByDesc('id_transaksi');

        if (in_array($statusFilter, ['diproses', 'selesai', 'dibatalkan'], true)) {
            $queryTabel->where('status', $statusFilter);
        } else {
            $statusFilter = '';
        }

        $daftarTransaksi = $queryTabel->paginate(10)->withQueryString();

        $daftarKasir = Pengguna::where('peran', Peran::Kasir->value)
            ->orderBy('id_pengguna')
            ->get();

        return view('transaksi.index', [
            'daftarTransaksi' => $daftarTransaksi,
            'daftarKasir' => $daftarKasir,
            'adalahKasir' => $adalahKasir,
            'tanggalDari' => $tanggalDari,
            'tanggalSampai' => $tanggalSampai,
            'statusFilter' => $statusFilter,
            'idKasirFilter' => $idKasirFilter,
            'nomorFilter' => $nomorFilter,
            'hitunganTab' => [
                '' => $jumlahSemua,
                'diproses' => $jumlahDiproses,
                'selesai' => $jumlahSelesai,
                'dibatalkan' => $jumlahDibatalkan,
            ],
        ]);
    }

    public function show(TransaksiPenjualan $transaksi): View
    {
        // AB-25: Tolak akses ke transaksi milik kasir lain dengan 403
        Gate::authorize('view', $transaksi);

        $transaksi->load([
            'kasir',
            'detail.produk',
            'logStatus' => fn ($q) => $q->with('pengguna')->orderBy('waktu_perubahan')->orderBy('id_log'),
        ]);

        $totalTransaksi = $transaksi->detail->sum(fn ($d) => (int) $d->jumlah * (float) $d->harga_satuan);

        return view('transaksi.show', [
            'transaksi' => $transaksi,
            'totalTransaksi' => $totalTransaksi,
        ]);
    }

    public function nota(TransaksiPenjualan $transaksi): View
    {
        Gate::authorize('view', $transaksi);

        $transaksi->load(['kasir', 'detail.produk']);
        $totalTransaksi = $transaksi->detail->sum(fn ($d) => (int) $d->jumlah * (float) $d->harga_satuan);

        return view('transaksi.nota', [
            'transaksi' => $transaksi,
            'totalTransaksi' => $totalTransaksi,
        ]);
    }

    public function orderSlip(TransaksiPenjualan $transaksi): View
    {
        Gate::authorize('viewOrderSlip', $transaksi);

        $transaksi->load(['kasir', 'detail.produk.artikelPengetahuan']);

        return view('transaksi.order-slip', [
            'transaksi' => $transaksi,
        ]);
    }
}
