<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alumni extends Model
{
    use HasFactory;

    protected $table = 'alumnis';

    protected $fillable = [
        'siswa_id', 'nis', 'nisn', 'nama_lengkap', 'jenis_kelamin', 
        'tahun_lulus', 'jurusan', 'no_ijazah', 'tanggal_lulus',
        'status_kegiatan', 'nama_instansi', 'posisi_jurusan', 'tahun_masuk_instansi',
        'no_hp_aktif', 'email_aktif', 'alamat_sekarang'
    ];

    // Relasi balik ke tabel siswa (Opsional, untuk melihat histori biodata lamanya)
    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }
}