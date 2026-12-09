<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DapurController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanHarianController;
use App\Http\Controllers\Master\BahanController;
use App\Http\Controllers\Master\KategoriController;
use App\Http\Controllers\Master\PemasokController;
use App\Http\Controllers\Master\ProdukController;
use App\Http\Controllers\PembaruanTransaksiController;
use App\Http\Controllers\PanduanController;
use App\Http\Controllers\PembelianController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\ResepController;
use App\Http\Controllers\StokController;
use App\Http\Controllers\TransaksiController;
use App\Support\Format;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->to(Format::berandaPeran(Auth::user()->peran));
    }

    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [LoginController::class, 'create'])->name('login');
    Route::post('/masuk', [LoginController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/keluar', [LoginController::class, 'destroy'])->name('logout');

    Route::middleware('peran:kasir')->group(function () {
        Route::get('/transaksi/baru', [TransaksiController::class, 'create'])->name('transaksi.create');
        Route::post('/transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');
        Route::patch('/transaksi/{transaksi}/pembayaran', [PembaruanTransaksiController::class, 'ubahPembayaran'])->name('transaksi.pembayaran');
    });

    Route::middleware('peran:kasir,manajer,admin')->group(function () {
        Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
        Route::get('/transaksi/{transaksi}', [TransaksiController::class, 'show'])->name('transaksi.show');
        Route::get('/transaksi/{transaksi}/nota', [TransaksiController::class, 'nota'])->name('transaksi.nota');
    });

    Route::middleware('peran:kasir,staf_dapur,manajer,admin')->group(function () {
        Route::get('/transaksi/{transaksi}/order-slip', [TransaksiController::class, 'orderSlip'])->name('transaksi.order-slip');
        Route::get('/resep/{produk}', [ResepController::class, 'show'])->name('resep.show');
    });

    Route::middleware('peran:kasir,staf_dapur')->group(function () {
        Route::patch('/transaksi/{transaksi}/selesai', [PembaruanTransaksiController::class, 'selesai'])->name('transaksi.selesai');
    });

    Route::middleware('peran:kasir,manajer')->group(function () {
        Route::patch('/transaksi/{transaksi}/batal', [PembaruanTransaksiController::class, 'batal'])->name('transaksi.batal');
    });

    Route::middleware('peran:staf_dapur')->group(function () {
        Route::get('/dapur', [DapurController::class, 'index'])->name('dapur.index');
        Route::get('/dapur/bahan-resep', [DapurController::class, 'bahanResep'])->name('dapur.bahan-resep');
    });

    Route::middleware('peran:kasir,staf_gudang,manajer,admin')->group(function () {
        Route::get('/stok', [StokController::class, 'index'])->name('stok.index');
        Route::get('/stok/{bahan}', [StokController::class, 'show'])->name('stok.show');
    });

    // Bagian A Tahap 2: Data Master & Pengguna
    Route::prefix('master')->name('master.')->group(function () {
        Route::middleware('peran:admin,manajer')->group(function () {
            Route::resource('produk', ProdukController::class)->except(['show', 'destroy']);
            Route::resource('kategori', KategoriController::class)->parameters(['kategori' => 'kategori'])->except(['show', 'destroy']);
        });

        Route::middleware('peran:admin,manajer,staf_gudang')->group(function () {
            Route::resource('bahan', BahanController::class)->parameters(['bahan' => 'bahan'])->except(['show', 'destroy']);
        });

        Route::middleware('peran:admin,staf_gudang')->group(function () {
            Route::resource('pemasok', PemasokController::class)->parameters(['pemasok' => 'pemasok'])->except(['show', 'destroy']);
        });
    });

    Route::middleware('peran:admin')->group(function () {
        Route::resource('pengguna', PenggunaController::class)->parameters(['pengguna' => 'pengguna'])->except(['show', 'destroy']);
    });

    // Bagian B Tahap 2: Pembelian Bahan Baku
    Route::middleware('peran:staf_gudang')->group(function () {
        Route::get('/pembelian/baru', [PembelianController::class, 'create'])->name('pembelian.create');
        Route::post('/pembelian', [PembelianController::class, 'store'])->name('pembelian.store');
        Route::patch('/pembelian/{dokumen}/terima', [PembelianController::class, 'terima'])->name('pembelian.terima');
    });

    Route::middleware('peran:staf_gudang,manajer,admin')->group(function () {
        Route::get('/pembelian', [PembelianController::class, 'index'])->name('pembelian.index');
    });

    Route::middleware('peran:manajer')->group(function () {
        Route::patch('/pembelian/{dokumen}/setujui', [PembelianController::class, 'setujui'])->name('pembelian.setujui');
        Route::patch('/pembelian/{dokumen}/tolak', [PembelianController::class, 'tolak'])->name('pembelian.tolak');
    });

    // Bagian D Tahap 2: Dashboard Manajemen (LM1-LM5)
    Route::middleware('peran:manajer,admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
    });

    // Bagian B Tahap Final: Panduan / KMS (KF23) — /panduan/buat didaftarkan sebelum /panduan/{artikel}
    Route::get('/panduan', [PanduanController::class, 'index'])->name('panduan.index');

    Route::middleware('peran:admin,manajer')->group(function () {
        Route::get('/panduan/buat', [PanduanController::class, 'create'])->name('panduan.create');
        Route::post('/panduan', [PanduanController::class, 'store'])->name('panduan.store');
        Route::get('/panduan/{artikel}/ubah', [PanduanController::class, 'edit'])->name('panduan.edit');
        Route::put('/panduan/{artikel}', [PanduanController::class, 'update'])->name('panduan.update');
        Route::delete('/panduan/{artikel}', [PanduanController::class, 'destroy'])->name('panduan.destroy');
    });

    Route::get('/panduan/{artikel}', [PanduanController::class, 'show'])->name('panduan.show');

    // Bagian D Tahap Final: Laporan Harian (KF22) — /hari-ini didaftarkan sebelum /{laporan}
    Route::middleware('peran:kasir')->group(function () {
        Route::get('/laporan-harian/hari-ini', [LaporanHarianController::class, 'hariIni'])->name('laporan-harian.hari-ini');
        Route::post('/laporan-harian/{laporan}/kendala', [LaporanHarianController::class, 'tambahKendala'])->name('laporan-harian.kendala.store');
        Route::delete('/laporan-harian/{laporan}/kendala/{kendala}', [LaporanHarianController::class, 'hapusKendala'])->name('laporan-harian.kendala.destroy');
        Route::patch('/laporan-harian/{laporan}/kirim', [LaporanHarianController::class, 'kirim'])->name('laporan-harian.kirim');
    });

    Route::middleware('peran:manajer')->group(function () {
        Route::patch('/laporan-harian/{laporan}/tinjau', [LaporanHarianController::class, 'tinjau'])->name('laporan-harian.tinjau');
    });

    Route::middleware('peran:kasir,manajer,admin')->group(function () {
        Route::get('/laporan-harian', [LaporanHarianController::class, 'index'])->name('laporan-harian.index');
        Route::get('/laporan-harian/{laporan}', [LaporanHarianController::class, 'show'])->name('laporan-harian.show');
    });
});
