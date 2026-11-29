<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('log_status_transaksi', function (Blueprint $table) {
            $table->id('id_log');
            $table->foreignId('id_transaksi')->constrained('transaksi_penjualan', 'id_transaksi')->cascadeOnDelete();
            $table->foreignId('id_pengguna')->constrained('pengguna', 'id_pengguna')->restrictOnDelete();
            $table->enum('status_lama', ['diproses', 'selesai', 'dibatalkan'])->nullable();
            $table->enum('status_baru', ['diproses', 'selesai', 'dibatalkan']);
            $table->string('keterangan', 255)->nullable();
            $table->dateTime('waktu_perubahan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_status_transaksi');
    }
};
