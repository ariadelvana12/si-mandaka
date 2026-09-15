<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kelompok_kegiatans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kelompok');
            $table->foreignId('kelas_id')->nullable(); 
            $table->foreignId('guru_id')->nullable(); // Koordinator
            $table->foreignId('tahun_ajaran_id')->nullable(); // Filter tahun aktif
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kelompok_kegiatans');
    }
};
