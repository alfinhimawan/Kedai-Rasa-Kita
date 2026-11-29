<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use Illuminate\View\View;

class StokController extends Controller
{
    public function index(): View
    {
        return view('sementara', ['judul' => 'Stok Bahan Baku & Kartu Mutasi']);
    }

    public function show(BahanBaku $bahan): View
    {
        return view('sementara', ['judul' => 'Stok Bahan Baku & Kartu Mutasi']);
    }
}
