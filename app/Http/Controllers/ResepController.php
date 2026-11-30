<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\View\View;

class ResepController extends Controller
{
    public function show(Produk $produk): View
    {
        $produk->load(['kategori', 'resep.bahan']);

        return view('resep.show', [
            'produk' => $produk,
        ]);
    }
}
