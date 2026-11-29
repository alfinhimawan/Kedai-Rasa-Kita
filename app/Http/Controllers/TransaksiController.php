<?php

namespace App\Http\Controllers;

use App\Exceptions\StokTidakCukupException;
use App\Http\Requests\SimpanTransaksiRequest;
use App\Models\KategoriProduk;
use App\Models\Produk;
use App\Models\TransaksiPenjualan;
use App\Services\PenjualanService;
use App\Services\PenomoranTransaksi;
use App\Services\StokService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TransaksiController extends Controller
{
    public function create(StokService $stokService, PenomoranTransaksi $penomoran): View
    {
        $daftarKategori = KategoriProduk::orderBy('id_kategori')->get();

        // Urutkan produk sesuai kode (atau tampilkan semua produk aktif beserta kategori & resep)
        $daftarProduk = Produk::with(['kategori', 'resep.bahan'])
            ->where('aktif', true)
            ->orderBy('kode_produk')
            ->get();

        $ketersediaan = [];
        foreach ($daftarProduk as $produk) {
            $ketersediaan[$produk->id_produk] = $stokService->ketersediaanProduk($produk);
        }

        return view('transaksi.create', [
            'daftarKategori' => $daftarKategori,
            'daftarProduk' => $daftarProduk,
            'ketersediaan' => $ketersediaan,
            'nomorPerkiraan' => $penomoran->perkiraan(),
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

    public function index(): View
    {
        return view('sementara', ['judul' => 'Daftar Transaksi']);
    }

    public function show(TransaksiPenjualan $transaksi): View
    {
        return view('sementara', ['judul' => 'Detail Transaksi '.$transaksi->nomor_transaksi]);
    }
}
