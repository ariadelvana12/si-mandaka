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
        Schema::table('sekolahs', function (Blueprint $table) {
            $table->string('logo_atas')->nullable(); // Untuk Tut Wuri Handayani / Logo Dinas
            $table->string('logo_tengah')->nullable(); // Untuk Logo Sekolah / Yayasan
            $table->text('teks_judul_cover')->nullable(); // Untuk teks "RAPOR SMK..."
        });
    }

    public function down()
    {
        Schema::table('sekolahs', function (Blueprint $table) {
            $table->dropColumn(['logo_atas', 'logo_tengah', 'teks_judul_cover']);
        });
    }
};
