<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenilaianAkhir extends Model
{
    use HasFactory;

    // Nama tabel (opsional tapi bagus untuk penegasan)
    protected $table = 'penilaian_akhirs';

    // 🌟 BUKA GEMBOK: Daftarkan semua kolom yang boleh diisi otomatis
    protected $fillable = [
        'guru_id',
        'mata_pelajaran_id',
        'kelas_id',
        'siswa_id',
        'nilai_akhir',
        'tujuan_tercapai_ids',
        'deskripsi_tercapai',
        'deskripsi_belum'
    ];

    // Jika nanti butuh mengubah JSON array (tujuan_tercapai_ids) jadi Array PHP
    protected $casts = [
        'tujuan_tercapai_ids' => 'array',
    ];
}