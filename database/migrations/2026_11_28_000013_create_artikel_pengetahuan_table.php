<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('artikel_pengetahuan', function (Blueprint $table) {
            $table->id('id_artikel');
            $table->enum('jenis', ['resep', 'sop_pelayanan', 'sop_pengolahan', 'panduan_masalah']);
            $table->string('judul', 150);
            $table->text('isi');
            $table->foreignId('id_produk')->nullable()->constrained('produk', 'id_produk')->nullOnDelete();
            $table->dateTime('diperbarui_pada');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('artikel_pengetahuan');
    }
};
