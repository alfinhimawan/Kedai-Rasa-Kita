<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mutasi_stok', function (Blueprint $table) {
            $table->id('id_mutasi');
            $table->foreignId('id_bahan')->constrained('bahan_baku', 'id_bahan')->restrictOnDelete();
            $table->enum('jenis', ['penjualan', 'pembatalan', 'penerimaan', 'koreksi']);
            $table->decimal('jumlah', 12, 2);
            $table->decimal('stok_sesudah', 12, 2);
            $table->foreignId('id_transaksi')->nullable()->constrained('transaksi_penjualan', 'id_transaksi')->restrictOnDelete();
            $table->foreignId('id_dokumen')->nullable()->constrained('dokumen_pembelian', 'id_dokumen')->restrictOnDelete();
            $table->foreignId('id_pengguna')->constrained('pengguna', 'id_pengguna')->restrictOnDelete();
            $table->dateTime('waktu');
            $table->string('keterangan', 255)->nullable();

            $table->index(['waktu']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mutasi_stok');
    }
};
