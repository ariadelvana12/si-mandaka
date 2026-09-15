<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;

    protected $table = 'kelas'; 

    // 1. Tambahkan wali_kelas_id ke dalam array fillable
    protected $fillable = [
        'tahun_ajaran_id', 
        'nama_kelas',
        'wali_kelas_id', // <--- Tambahkan ini
    ];

    // 2. Buat relasi ke tabel Guru
    public function waliKelas()
    {
        return $this->belongsTo(Guru::class, 'wali_kelas_id');
    }

    // Relasi ke tabel Tahun Ajaran
    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class);
    }

    // Baris relasi ke Siswa (Milikmu yang sudah ada)
    public function siswas()
    {
        return $this->hasMany(Siswa::class);
    }
    // Relasi Many-to-Many ke Mata Pelajaran
    public function mataPelajarans()
    {
        return $this->belongsToMany(\App\Models\MataPelajaran::class, 'kelas_mata_pelajaran', 'kelas_id', 'mata_pelajaran_id')
                    ->withPivot('guru_id') // Membawa ID Guru dari pivot
                    ->withTimestamps();
    }
}