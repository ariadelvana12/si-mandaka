<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TahunAjaran extends Model
{
    use HasFactory;

    // Pastikan 'nama' (atau 'nama_tahun' tergantung tabelmu) ada di sini!
    protected $fillable = [
        'nama', 
        'semester', 
        'is_active'
    ];
}