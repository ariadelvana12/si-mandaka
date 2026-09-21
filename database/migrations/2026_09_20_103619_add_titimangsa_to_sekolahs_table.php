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
            // Defaultnya kita set Cicalengka biar aman
            $table->string('tempat_cetak')->nullable()->default('Cicalengka');
            $table->date('tanggal_cetak')->nullable();
        });
    }

    public function down()
    {
        Schema::table('sekolahs', function (Blueprint $table) {
            $table->dropColumn(['tempat_cetak', 'tanggal_cetak']);
        });
    }
};
