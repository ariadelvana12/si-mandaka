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
        Schema::create('kegiatan_nilais', function (Blueprint $table) {
            $table->id();
            $table->integer('kelompok_id');
            $table->integer('kegiatan_id');
            $table->integer('siswa_id');
            $table->string('predikat')->nullable(); // Sangat Baik, Baik, Cukup, Kurang
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kegiatan_nilais');
    }
};
