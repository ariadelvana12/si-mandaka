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
        Schema::create('ekstrakurikuler_anggotas', function (Blueprint $table) {
            $table->id();
            $table->integer('ekstrakurikuler_id'); // ID dari tabel master ekskul admin
            $table->integer('siswa_id'); // ID siswa
            $table->string('predikat')->nullable(); // Sangat Baik, Baik, Cukup, Kurang
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ekstrakurikuler_anggotas');
    }
};
