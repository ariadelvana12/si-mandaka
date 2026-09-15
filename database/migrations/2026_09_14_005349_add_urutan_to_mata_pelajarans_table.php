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
        Schema::table('mata_pelajarans', function (Blueprint $table) {
            // Tambahkan kolom urutan cetak bertipe angka (integer)
            $table->integer('urutan')->nullable()->after('kode_mapel');
        });
    }

    public function down(): void
    {
        Schema::table('mata_pelajarans', function (Blueprint $table) {
            $table->dropColumn('urutan');
        });
    }
};
