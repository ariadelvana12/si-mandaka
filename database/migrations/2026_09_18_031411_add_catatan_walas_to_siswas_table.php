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
    Schema::table('siswas', function (Blueprint $table) {
        // Menambahkan kolom catatan_walas dengan tipe TEXT dan boleh kosong (nullable)
        $table->text('catatan_walas')->nullable()->after('nama_lengkap'); 
    });
}

public function down()
{
    Schema::table('siswas', function (Blueprint $table) {
        $table->dropColumn('catatan_walas');
    });
}
};
