<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alumnis', function (Blueprint $table) {
            $table->id();
            
            // Mengaitkan dengan ID Siswa (nullable, jaga-jaga kalau admin import alumni lama yang datanya nggak ada di tabel siswa)
            $table->foreignId('siswa_id')->nullable()->constrained('siswas')->nullOnDelete(); 
            
            // 1. Identitas Dasar (Otomatis ditarik saat tombol "Luluskan" diklik)
            $table->string('nis')->nullable();
            $table->string('nisn')->nullable();
            $table->string('nama_lengkap');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('tahun_lulus', 4); // Cth: 2026
            $table->string('jurusan')->nullable(); // Penting untuk SMK (RPL, TKJ, dll)
            
            // 2. Data Legalitas
            $table->string('no_ijazah')->nullable();
            $table->date('tanggal_lulus')->nullable();
            
            // 3. TRACER STUDY (Penelusuran Tamatan)
            $table->enum('status_kegiatan', ['Bekerja', 'Kuliah', 'Wirausaha', 'Mencari Kerja', 'Belum Ada Data'])->default('Belum Ada Data');
            $table->string('nama_instansi')->nullable(); // Nama Perusahaan / Nama Kampus / Nama Toko
            $table->string('posisi_jurusan')->nullable(); // Jabatan di kantor / Jurusan di Kampus
            $table->string('tahun_masuk_instansi', 4)->nullable(); // Tahun mulai kerja/kuliah
            
            // 4. Kontak Update
            $table->string('no_hp_aktif')->nullable();
            $table->string('email_aktif')->nullable();
            $table->text('alamat_sekarang')->nullable(); // Banyak alumni yang merantau/ngekos

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alumnis');
    }
};