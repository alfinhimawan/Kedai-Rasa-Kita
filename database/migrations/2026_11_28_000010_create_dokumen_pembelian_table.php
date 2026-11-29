<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumen_pembelian', function (Blueprint $table) {
            $table->id('id_dokumen');
            $table->string('nomor_dokumen', 20)->unique();
            $table->foreignId('id_pemasok')->constrained('pemasok', 'id_pemasok')->restrictOnDelete();
            $table->foreignId('id_pembuat')->constrained('pengguna', 'id_pengguna')->restrictOnDelete();
            $table->date('tanggal_ajuan');
            $table->enum('status', ['diajukan', 'disetujui', 'ditolak', 'diterima'])->default('diajukan');
            $table->foreignId('id_penyetuju')->nullable()->constrained('pengguna', 'id_pengguna')->restrictOnDelete();
            $table->date('tanggal_keputusan')->nullable();
            $table->string('catatan_keputusan', 255)->nullable();
            $table->foreignId('id_penerima')->nullable()->constrained('pengguna', 'id_pengguna')->restrictOnDelete();
            $table->date('tanggal_terima')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumen_pembelian');
    }
};
