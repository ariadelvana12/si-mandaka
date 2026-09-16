<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('penilaian_akhirs', function (Blueprint $table) {
        $table->id();
        $table->foreignId('guru_id');
        $table->foreignId('mata_pelajaran_id');
        $table->foreignId('kelas_id');
        $table->foreignId('siswa_id'); // Menyambung ke tabel siswa
        $table->integer('nilai_akhir')->nullable();
        $table->json('tujuan_tercapai_ids')->nullable(); // Menyimpan ID TP yang di-ceklis
        $table->text('deskripsi_tercapai')->nullable();
        $table->text('deskripsi_belum')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penilaian_akhirs');
    }
};
