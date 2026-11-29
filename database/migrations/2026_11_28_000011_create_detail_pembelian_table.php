<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_pembelian', function (Blueprint $table) {
            $table->id('id_detail_pembelian');
            $table->foreignId('id_dokumen')->constrained('dokumen_pembelian', 'id_dokumen')->cascadeOnDelete();
            $table->foreignId('id_bahan')->constrained('bahan_baku', 'id_bahan')->restrictOnDelete();
            $table->decimal('jumlah_diajukan', 12, 2);
            $table->decimal('perkiraan_harga', 12, 2);
            $table->decimal('jumlah_diterima', 12, 2)->nullable();
            $table->decimal('harga_aktual', 12, 2)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_pembelian');
    }
};
