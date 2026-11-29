<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resep_bahan', function (Blueprint $table) {
            $table->foreignId('id_produk')->constrained('produk', 'id_produk')->cascadeOnDelete();
            $table->foreignId('id_bahan')->constrained('bahan_baku', 'id_bahan')->restrictOnDelete();
            $table->decimal('jumlah_takaran', 12, 2);

            $table->primary(['id_produk', 'id_bahan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resep_bahan');
    }
};
