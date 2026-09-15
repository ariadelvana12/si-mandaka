<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MataPelajaran extends Model
{
    use HasFactory;
    
    // guru_id SUDAH DIHAPUS DARI SINI
    protected $fillable = [
        'kode_mapel', 
        'nama_mapel', 
        'singkatan', 
        'kelompok', 
        'urutan_x',
        'urutan_xi',
        'urutan_xii'
    ];

    // Relasi Many-to-Many ke Kelas (Ditambah ->withPivot('guru_id'))
    public function kelas()
    {
        return $this->belongsToMany(\App\Models\Kelas::class, 'kelas_mata_pelajaran', 'mata_pelajaran_id', 'kelas_id')
                    ->withPivot('guru_id') // 🌟 Agar ID Guru bisa dipanggil nanti
                    ->withTimestamps();
    }
}