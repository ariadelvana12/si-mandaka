<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Perusahaan extends Model
{
    protected $guarded = [];

    public function pkls()
    {
        return $this->hasMany(Pkl::class);
    }
}