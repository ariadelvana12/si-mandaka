<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('pkls', function (Blueprint $table) {
            // Menambahkan kolom baru setelah kolom riwayat_penyakit
            $table->string('keinginan_penempatan_1')->nullable()->after('riwayat_penyakit');
            $table->string('keinginan_penempatan_2')->nullable()->after('keinginan_penempatan_1');
        });
    }

    public function down()
    {
        Schema::table('pkls', function (Blueprint $table) {
            $table->dropColumn(['keinginan_penempatan_1', 'keinginan_penempatan_2']);
        });
    }
};