<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class DapurController extends Controller
{
    public function index(): View
    {
        return view('sementara', ['judul' => 'Antrean Order Slip Dapur']);
    }
}
