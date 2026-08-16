<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('siswas', function (Blueprint $table) {
            // I. Identitas Utama (Tambahan)
            $table->string('nama_panggilan')->nullable();
            $table->string('nik')->nullable();
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('agama')->nullable();
            $table->string('kewarganegaraan')->default('WNI')->nullable();
            
            // II. Keluarga
            $table->string('anak_ke')->nullable();
            $table->string('status_anak')->nullable();
            $table->string('bahasa_sehari_hari')->nullable();
            
            // III. Tempat Tinggal
            $table->text('alamat')->nullable();
            $table->string('kelurahan')->nullable();
            $table->string('kecamatan')->nullable();
            $table->string('kabupaten')->nullable();
            $table->string('kode_pos')->nullable();
            $table->string('no_hp_siswa')->nullable();
            $table->string('jarak_sekolah')->nullable();
            $table->string('transportasi')->nullable();
            
            // IV. Kesehatan
            $table->string('golongan_darah')->nullable();
            $table->string('riwayat_penyakit')->nullable();
            $table->string('tinggi_badan')->nullable();
            $table->string('berat_badan')->nullable();
            
            // V. Pendidikan
            $table->string('asal_sekolah')->nullable();
            $table->text('alamat_sekolah_asal')->nullable();
            $table->string('ijazah_sebelumnya')->nullable();
            
            // VI. Penerimaan
            $table->date('tanggal_diterima')->nullable();
            $table->string('diterima_di_kelas')->nullable();
            $table->string('jalur_penerimaan')->nullable();
            
            // VII. Ayah
            $table->string('nama_ayah')->nullable();
            $table->string('nik_ayah')->nullable();
            $table->string('ttl_ayah')->nullable();
            $table->string('pendidikan_ayah')->nullable();
            $table->string('pekerjaan_ayah')->nullable();
            $table->string('penghasilan_ayah')->nullable();
            $table->string('hp_ayah')->nullable();
            $table->string('status_ayah')->nullable();
            $table->text('alamat_ayah')->nullable();
            
            // VIII. Ibu
            $table->string('nama_ibu')->nullable();
            $table->string('nik_ibu')->nullable();
            $table->string('ttl_ibu')->nullable();
            $table->string('pendidikan_ibu')->nullable();
            $table->string('pekerjaan_ibu')->nullable();
            $table->string('penghasilan_ibu')->nullable();
            $table->string('hp_ibu')->nullable();
            $table->string('status_ibu')->nullable();
            $table->text('alamat_ibu')->nullable();
            
            // IX. Wali
            $table->string('nama_wali')->nullable();
            $table->string('hubungan_wali')->nullable();
            $table->string('nik_wali')->nullable();
            $table->string('pendidikan_wali')->nullable();
            $table->string('pekerjaan_wali')->nullable();
            $table->string('penghasilan_wali')->nullable();
            $table->string('hp_wali')->nullable();
            $table->text('alamat_wali')->nullable();
            
            // X. Minat Bakat
            $table->string('kesenian')->nullable();
            $table->string('olahraga')->nullable();
            $table->string('organisasi')->nullable();
            $table->text('prestasi')->nullable();
        });
    }

    public function down(): void
    {
        // Fitur Rollback jika terjadi kesalahan (otomatis hapus 55 kolom tadi)
        Schema::table('siswas', function (Blueprint $table) {
            $table->dropColumn([
                'nama_panggilan', 'nik', 'tempat_lahir', 'tanggal_lahir', 'agama', 'kewarganegaraan',
                'anak_ke', 'status_anak', 'bahasa_sehari_hari', 'alamat', 'kelurahan', 'kecamatan',
                'kabupaten', 'kode_pos', 'no_hp_siswa', 'jarak_sekolah', 'transportasi', 'golongan_darah',
                'riwayat_penyakit', 'tinggi_badan', 'berat_badan', 'asal_sekolah', 'alamat_sekolah_asal',
                'ijazah_sebelumnya', 'tanggal_diterima', 'diterima_di_kelas', 'jalur_penerimaan',
                'nama_ayah', 'nik_ayah', 'ttl_ayah', 'pendidikan_ayah', 'pekerjaan_ayah', 'penghasilan_ayah',
                'hp_ayah', 'status_ayah', 'alamat_ayah', 'nama_ibu', 'nik_ibu', 'ttl_ibu', 'pendidikan_ibu',
                'pekerjaan_ibu', 'penghasilan_ibu', 'hp_ibu', 'status_ibu', 'alamat_ibu', 'nama_wali',
                'hubungan_wali', 'nik_wali', 'pendidikan_wali', 'pekerjaan_wali', 'penghasilan_wali',
                'hp_wali', 'alamat_wali', 'kesenian', 'olahraga', 'organisasi', 'prestasi'
            ]);
        });
    }
};