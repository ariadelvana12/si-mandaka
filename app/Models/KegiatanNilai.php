<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KegiatanNilai extends Model
{
    protected $table = 'kegiatan_nilais';
    protected $fillable = ['kelompok_id', 'kegiatan_id', 'siswa_id', 'predikat'];
}
