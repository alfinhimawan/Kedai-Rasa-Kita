<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kendala_harian', function (Blueprint $table) {
            $table->id('id_kendala');
            $table->foreignId('id_laporan')->constrained('laporan_harian', 'id_laporan')->cascadeOnDelete();
            $table->text('uraian');
            $table->foreignId('id_artikel')->nullable()->constrained('artikel_pengetahuan', 'id_artikel')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kendala_harian');
    }
};
