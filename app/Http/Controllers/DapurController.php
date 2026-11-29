<?php

namespace App\Http\Controllers;

use App\Enums\JenisLayanan;
use App\Enums\StatusTransaksi;
use App\Models\TransaksiPenjualan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DapurController extends Controller
{
    public function index(Request $request): View
    {
        $layananFilter = trim((string) $request->query('layanan', ''));
        if (! in_array($layananFilter, ['makan_di_tempat', 'bawa_pulang'], true)) {
            $layananFilter = '';
        }

        // Ambil semua transaksi berstatus diproses, urut terlama di kiri (FIFO)
        $semuaAktif = TransaksiPenjualan::with(['kasir', 'detail.produk'])
            ->where('status', StatusTransaksi::Diproses->value)
            ->orderBy('waktu_transaksi')
            ->orderBy('id_transaksi')
            ->get();

        $jumlahSemua = $semuaAktif->count();
        $jumlahMakanDiTempat = $semuaAktif->where('jenis_layanan', JenisLayanan::MakanDiTempat)->count();
        $jumlahBawaPulang = $semuaAktif->where('jenis_layanan', JenisLayanan::BawaPulang)->count();

        $daftarPesanan = $layananFilter !== ''
            ? $semuaAktif->filter(fn ($t) => $t->jenis_layanan->value === $layananFilter)->values()
            : $semuaAktif;

        return view('dapur.index', [
            'daftarPesanan' => $daftarPesanan,
            'layananFilter' => $layananFilter,
            'hitunganTab' => [
                '' => $jumlahSemua,
                'makan_di_tempat' => $jumlahMakanDiTempat,
                'bawa_pulang' => $jumlahBawaPulang,
            ],
        ]);
    }
}
