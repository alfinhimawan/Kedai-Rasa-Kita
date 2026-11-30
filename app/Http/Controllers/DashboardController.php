<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request, DashboardService $dashboardService): View
    {
        $periode = (string) $request->query('periode', 'hari_ini');
        $data = $dashboardService->ringkasan($periode);

        return view('dashboard.index', $data);
    }
}
