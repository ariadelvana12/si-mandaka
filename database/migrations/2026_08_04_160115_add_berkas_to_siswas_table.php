<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('siswas', function (Blueprint $table) {
            $table->string('berkas_kk')->nullable();
            $table->string('berkas_akta')->nullable();
            $table->string('berkas_ijazah_sd')->nullable();
            $table->string('berkas_ijazah_smp')->nullable();
            $table->string('berkas_pasfoto')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('siswas', function (Blueprint $table) {
            $table->dropColumn(['berkas_kk', 'berkas_akta', 'berkas_ijazah_sd', 'berkas_ijazah_smp', 'berkas_pasfoto']);
        });
    }
};