<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KegiatanCapaian extends Model
{
    protected $table = 'kegiatan_capaians';
    protected $fillable = ['kelompok_id', 'kegiatan_id', 'dimensi', 'capaian_akhir'];
}
