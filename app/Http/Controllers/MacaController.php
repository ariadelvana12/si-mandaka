<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MacaController extends Controller
{
    // 1. Tampilkan Halaman Login Ruang MACA
    public function showLogin()
    {
        // Jika user ternyata sudah login sebelumnya, langsung lempar ke dashboard MACA
        if (Auth::check()) {
            return redirect('/ruang-maca');
        }
        
        // Asumsi file login.blade.php Abang simpan di resources/views/maca/login.blade.php
        return view('maca.login'); 
    }

    // 2. Proses Verifikasi Login
    public function prosesLogin(Request $request)
    {
        $request->validate([
            'identitas' => 'required',
            'password' => 'required'
        ]);

        // Coba login (bisa pakai email atau username, sesuaikan dengan settingan Auth Abang)
        if (Auth::attempt(['email' => $request->identitas, 'password' => $request->password])) {
            
            // Opsional: Cek Hak Akses (Role). 
            // Jika Ruang MACA hanya untuk Admin atau Guru Piket, Abang bisa filter di sini.
            /* 
            $roleArr = is_array(auth()->user()->role) ? auth()->user()->role : json_decode(auth()->user()->role, true) ?? [auth()->user()->role];
            $role = strtolower($roleArr[0] ?? '');
            if ($role != 'admin') {
                Auth::logout();
                return back()->with('error', 'Akses Ditolak! Ruang MACA khusus Administrator.');
            }
            */

            $request->session()->regenerate();
            return redirect()->intended('/ruang-maca');
        }

        return back()->with('error', 'Kredensial tidak valid. Silakan periksa kembali Email/Username dan Kata Sandi Anda.');
    }

    // 3. Tampilkan Dashboard Utama Ruang MACA (Setelah Login)
    public function dashboard()
    {
        // Pastikan Abang punya file resources/views/maca/dashboard.blade.php
        // Untuk tempat meletakkan pengaturan bel sekolah nanti.
        return view('maca.dashboard');
    }

    // 4. Proses Keluar (Logout)
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}