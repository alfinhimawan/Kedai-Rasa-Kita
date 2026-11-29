<?php

namespace App\Providers;

use App\Models\TransaksiPenjualan;
use App\Policies\TransaksiPolicy;
use Carbon\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if ($tgl = config('app.tanggal_simulasi')) {
            Carbon::setTestNow(Carbon::parse($tgl)->setTimeFrom(Carbon::now()));
        }

        Gate::policy(TransaksiPenjualan::class, TransaksiPolicy::class);
    }
}
