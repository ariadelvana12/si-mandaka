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
        Schema::table('kegiatan_nilais', function (Blueprint $table) {
            $table->text('deskripsi')->nullable()->after('predikat');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kegiatan_nilais', function (Blueprint $table) {
            //
        });
    }
};
