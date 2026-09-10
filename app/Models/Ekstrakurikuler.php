<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Siswa; // 🌟 Wajib dipanggil agar relasi Siswa terbaca

class Ekstrakurikuler extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'ekstrakurikulers';

    // Kolom yang boleh diisi (mass-assignable)
    protected $fillable = [
        'nama_ekskul',
        'pembina_id',
    ];

    // Relasi ke tabel User (Untuk mengambil nama Guru Pembina)
    public function pembina()
    {
        return $this->belongsTo(User::class, 'pembina_id');
    }

    // =======================================================
    // 🌟 INI FUNGSI YANG TADI BIKIN ERROR KALAU BELUM DITULIS
    // Relasi Many-to-Many ke tabel Siswa (Mapping Anggota)
    // =======================================================
    public function siswas()
    {
        return $this->belongsToMany(Siswa::class, 'ekstrakurikuler_siswa', 'ekstrakurikuler_id', 'siswa_id');
    }
}