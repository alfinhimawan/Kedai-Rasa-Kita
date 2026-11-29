<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_penjualan', function (Blueprint $table) {
            $table->id('id_detail');
            $table->foreignId('id_transaksi')->constrained('transaksi_penjualan', 'id_transaksi')->cascadeOnDelete();
            $table->foreignId('id_produk')->constrained('produk', 'id_produk')->restrictOnDelete();
            $table->unsignedInteger('jumlah');
            $table->decimal('harga_satuan', 12, 2);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_penjualan');
    }
};
