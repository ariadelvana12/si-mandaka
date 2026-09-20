<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Membuat Akun Admin Utama Si-Mandaka & E-Rapor
        User::create([
            'name' => 'Mohammad Aria Delvana',
            'email' => '15210292@simandaka.app',
            'password' => Hash::make('password123'), // Passwordnya: password123
            
            // PENTING: Sesuaikan dengan tipe kolom role Abang!
            // Jika kolom role di database tipenya string biasa:
            'role' => 'admin', 
            
            // TAPI, Jika kolom role di database tipenya JSON / Array, gunakan yang bawah ini (hapus tanda // nya, dan matikan yang atas):
            // 'role' => json_encode(['admin']), 
        ]);

        $this->command->info('Akun Admin berhasil dibuat dari awal, Kapten!');
    }
}