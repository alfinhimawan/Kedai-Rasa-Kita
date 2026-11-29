<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan_harian', function (Blueprint $table) {
            $table->id('id_laporan');
            $table->date('tanggal')->unique();
            $table->foreignId('id_pembuat')->constrained('pengguna', 'id_pengguna')->restrictOnDelete();
            $table->enum('status', ['draf', 'dikirim', 'ditinjau'])->default('draf');
            $table->foreignId('id_peninjau')->nullable()->constrained('pengguna', 'id_pengguna')->restrictOnDelete();
            $table->text('tindak_lanjut')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_harian');
    }
};
