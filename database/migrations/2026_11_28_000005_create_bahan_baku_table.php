<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bahan_baku', function (Blueprint $table) {
            $table->id('id_bahan');
            $table->foreignId('id_pemasok_utama')->nullable()->constrained('pemasok', 'id_pemasok')->nullOnDelete();
            $table->string('kode_bahan', 10)->unique();
            $table->string('nama_bahan', 100);
            $table->enum('satuan', ['g', 'ml', 'pcs']);
            $table->decimal('stok_saat_ini', 12, 2)->default(0);
            $table->decimal('ambang_minimum', 12, 2)->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bahan_baku');
    }
};
