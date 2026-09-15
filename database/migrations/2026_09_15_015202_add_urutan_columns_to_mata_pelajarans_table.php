<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('mata_pelajarans', function (Blueprint $table) {
            // Menambahkan 3 kolom urutan baru
            $table->integer('urutan_x')->nullable()->after('nama_mapel');
            $table->integer('urutan_xi')->nullable()->after('urutan_x');
            $table->integer('urutan_xii')->nullable()->after('urutan_xi');
            
            // Menghapus kolom 'urutan' yang lama jika ada (Opsional, hapus garis miring di bawah jika ingin dihapus sekalian)
            // $table->dropColumn('urutan');
        });
    }

    public function down()
    {
        Schema::table('mata_pelajarans', function (Blueprint $table) {
            // Rollback: menghapus 3 kolom baru
            $table->dropColumn(['urutan_x', 'urutan_xi', 'urutan_xii']);
        });
    }
};