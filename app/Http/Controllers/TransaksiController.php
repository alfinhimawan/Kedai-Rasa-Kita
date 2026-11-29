<?php

namespace App\Http\Controllers;

use App\Models\TransaksiPenjualan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransaksiController extends Controller
{
    public function create(): View
    {
        return view('sementara', ['judul' => 'Transaksi Penjualan Baru']);
    }

    public function store(Request $request)
    {
        abort(501);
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
