<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi_penjualan', function (Blueprint $table) {
            $table->id('id_transaksi');
            $table->string('nomor_transaksi', 20)->unique();
            $table->dateTime('waktu_transaksi');
            $table->foreignId('id_kasir')->constrained('pengguna', 'id_pengguna')->restrictOnDelete();
            $table->enum('jenis_layanan', ['makan_di_tempat', 'bawa_pulang']);
            $table->enum('metode_bayar', ['tunai', 'qris', 'transfer']);
            $table->enum('status', ['diproses', 'selesai', 'dibatalkan'])->default('diproses');
            $table->string('catatan', 255)->nullable();

            // KNF05: Indeks pada waktu_transaksi dan status
            $table->index(['waktu_transaksi']);
            $table->index(['status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi_penjualan');
    }
};
