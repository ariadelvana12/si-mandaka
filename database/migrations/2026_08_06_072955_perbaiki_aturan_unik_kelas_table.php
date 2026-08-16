<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kelas', function (Blueprint $table) {
            // 1. Hapus aturan unik yang lama (yang melarang nama kelas sama selamanya)
            $table->dropUnique('kelas_nama_kelas_unique');
            
            // 2. Buat aturan unik BARU: Kombinasi Nama Kelas + Tahun Ajaran yang tidak boleh sama
            $table->unique(['nama_kelas', 'tahun_ajaran_id'], 'kelas_ta_unique');
        });
    }

    public function down(): void
    {
        Schema::table('kelas', function (Blueprint $table) {
            $table->dropUnique('kelas_ta_unique');
            $table->unique('nama_kelas', 'kelas_nama_kelas_unique');
        });
    }
};