<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    // 1. GUNAKAN FORMAT STANDAR LARAVEL INI UNTUK FILLABLE
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // <--- Peran (role) kini diizinkan masuk ke database
    ];

    // Format standar untuk menyembunyikan data sensitif
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            
            // 2. Casting Array ini SUDAH BENAR & KEREN!
            // Otomatis mengubah JSON/String database menjadi Array di PHP
            'role' => 'array', 
        ];
    }
}