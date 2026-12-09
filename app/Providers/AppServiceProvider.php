<?php

namespace App\Providers;

use App\Models\ArtikelPengetahuan;
use App\Models\LaporanHarian;
use App\Models\TransaksiPenjualan;
use App\Policies\ArtikelPengetahuanPolicy;
use App\Policies\LaporanHarianPolicy;
use App\Policies\TransaksiPolicy;
use App\Services\PanduanService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Scoped per request agar cache tautan panduan aman untuk multi-request testing
        $this->app->scoped(PanduanService::class);
    }

    public function boot(): void
    {
        if ($tgl = config('app.tanggal_simulasi')) {
            Carbon::setTestNow(Carbon::parse($tgl)->setTimeFrom(Carbon::now()));
        }

        Gate::policy(TransaksiPenjualan::class, TransaksiPolicy::class);
        Gate::policy(ArtikelPengetahuan::class, ArtikelPengetahuanPolicy::class);
        Gate::policy(LaporanHarian::class, LaporanHarianPolicy::class);
    }
}
