<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KelompokKegiatan extends Model
{
    use HasFactory;
    protected $table = 'kelompok_kegiatans';
    protected $fillable = ['nama_kelompok', 'kelas_id', 'guru_id', 'tahun_ajaran_id'];

    // Relasi ke Si-Mandaka
    public function kelas() { return $this->belongsTo(Kelas::class, 'kelas_id'); }
    public function koordinator() { return $this->belongsTo(User::class, 'guru_id'); }

    // Relasi Pivot (Many to Many)
    public function siswas() {
        return $this->belongsToMany(Siswa::class, 'kelompok_siswa', 'kelompok_kegiatan_id', 'siswa_id');
    }
    public function kegiatans() {
        return $this->belongsToMany(Kegiatan::class, 'kelompok_detail_kegiatan', 'kelompok_kegiatan_id', 'kegiatan_id');
    }
}