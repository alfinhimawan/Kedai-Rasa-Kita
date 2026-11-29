<?php

namespace App\Http\Controllers;

use App\Models\TransaksiPenjualan;
use Illuminate\Http\Request;

class PembaruanTransaksiController extends Controller
{
    public function ubahPembayaran(Request $request, TransaksiPenjualan $transaksi)
    {
        abort(501);
    }

    public function selesai(Request $request, TransaksiPenjualan $transaksi)
    {
        abort(501);
    }

    public function batal(Request $request, TransaksiPenjualan $transaksi)
    {
        abort(501);
    }
}
