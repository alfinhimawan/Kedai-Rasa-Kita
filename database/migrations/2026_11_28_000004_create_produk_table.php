<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produk', function (Blueprint $table) {
            $table->id('id_produk');
            $table->foreignId('id_kategori')->constrained('kategori_produk', 'id_kategori')->restrictOnDelete();
            $table->string('kode_produk', 10)->unique();
            $table->string('nama_produk', 100);
            $table->decimal('harga_jual', 12, 2);
            $table->boolean('aktif')->default(true);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produk');
    }
};
