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
        Schema::create('kegiatan_capaians', function (Blueprint $table) {
            $table->id();
            $table->integer('kelompok_id');
            $table->integer('kegiatan_id');
            $table->string('dimensi'); // Menyimpan nama Dimensi
            $table->text('capaian_akhir'); // Menyimpan deskripsi
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kegiatan_capaians');
    }
};
