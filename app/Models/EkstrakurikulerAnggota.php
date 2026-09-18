<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EkstrakurikulerAnggota extends Model
{
    protected $table = 'ekstrakurikuler_anggotas';
    protected $fillable = ['ekstrakurikuler_id', 'siswa_id', 'predikat', 'deskripsi'];
}
