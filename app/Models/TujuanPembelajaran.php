<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class TujuanPembelajaran extends Model
{
    protected $table = 'tujuan_pembelajarans';
    protected $fillable = ['guru_id', 'mata_pelajaran_id', 'kelas_id', 'deskripsi', 'is_active'];
}