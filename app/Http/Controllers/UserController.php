<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // 1. Tampilkan Halaman Data Pengguna (Dengan Search, Filter, & Pagination)
    public function index(Request $request)
    {
        $query = User::query();

        // --- FITUR SEARCH (Berdasarkan Nama atau Email) ---
        if ($request->has('search') && $request->search != '') {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        // --- FITUR FILTER ROLE ---
        // Karena role disimpan dalam format array/JSON, kita gunakan whereJsonContains
        if ($request->has('role_filter') && $request->role_filter != '') {
            $query->whereJsonContains('role', $request->role_filter);
        }

        // --- FITUR SORTING (Urutkan dari yang terbaru) & PAGINATION ---
        // Ubah dari get() menjadi paginate(10)
        $users = $query->latest()->paginate(10);
        
        // Mempertahankan query string url agar pagination tidak me-reset hasil search
        $users->appends($request->all());

        return view('users.index', compact('users'));
    }

    // 2. Simpan Pengguna Baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'roles' => 'required|array', // Menerima array dari checkbox
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->roles, // Tersimpan sebagai JSON otomatis
        ]);

        return back()->with('success', 'Pengguna baru berhasil ditambahkan!');
    }

    // 3. Update / Edit Pengguna
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'roles' => 'required|array', // Wajib ada minimal 1 peran yang dicentang
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->roles; // Simpan Multi Role
        
        // Jika password diisi di form, ubah sandinya. Jika kosong, biarkan
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return back()->with('success', 'Data dan peran pengguna berhasil diperbarui!');
    }

    // 4. Hapus Pengguna
    public function destroy($id)
    {
        // Mencegah admin menghapus dirinya sendiri
        if (auth()->id() == $id) {
            return back()->with('error', 'Gagal! Anda tidak bisa menghapus akun Anda sendiri saat sedang login.');
        }

        User::findOrFail($id)->delete();
        return back()->with('success', 'Akun pengguna berhasil dihapus secara permanen.');
    }

    // 5. Fitur Sakti: Generate Akun Massal (Guru & Siswa) - VERSI FINAL 🚀
    public function generateAccounts()
    {
        $count = 0;

        // --- A. GENERATE AKUN UNTUK SISWA ---
        if (class_exists('App\Models\Siswa')) {
            $siswas = \App\Models\Siswa::all();
            foreach ($siswas as $siswa) {
                // KITA KUNCI NAMA KOLOMNYA: nama_lengkap
                $namaSiswa = $siswa->nama_lengkap;

                // Jika data nama kosong, sistem akan melewatinya dengan aman
                if (empty($namaSiswa)) continue;

                $exists = User::where('name', $namaSiswa)->exists();
                
                if (!$exists) {
                    do {
                        // Generate 5 angka random
                        $randomNum = str_pad(rand(0, 99999), 5, '0', STR_PAD_LEFT);
                        $email = $randomNum . '@simandaka.app';
                    } while (User::where('email', $email)->exists());

                    User::create([
                        'name' => $namaSiswa,
                        'email' => $email,
                        'password' => Hash::make('12345678'), // Password Default
                        'role' => ['Siswa']
                    ]);
                    $count++;
                }
            }
        }

        // --- B. GENERATE AKUN UNTUK GURU ---
        if (class_exists('App\Models\Guru')) {
            $gurus = \App\Models\Guru::all();
            foreach ($gurus as $guru) {
                // KITA KUNCI NAMA KOLOMNYA: nama_lengkap
                $namaGuru = $guru->nama_lengkap;

                if (empty($namaGuru)) continue;

                $exists = User::where('name', $namaGuru)->exists();
                
                if (!$exists) {
                    do {
                        $randomNum = str_pad(rand(0, 99999), 5, '0', STR_PAD_LEFT);
                        $email = $randomNum . '@simandaka.app';
                    } while (User::where('email', $email)->exists());

                    User::create([
                        'name' => $namaGuru,
                        'email' => $email,
                        'password' => Hash::make('12345678'),
                        'role' => ['Guru']
                    ]);
                    $count++;
                }
            }
        }

        if ($count > 0) {
            return back()->with('success', "Luar biasa! Berhasil men-generate $count akun baru untuk Siswa & Guru secara otomatis.");
        } else {
            return back()->with('error', 'Semua data Siswa & Guru sudah memiliki akun, atau data master masih kosong.');
        }
    }
    // 🌟 FUNGSI UNTUK MENCETAK KARTU AKUN MASSAL / TERPILIH
    public function cetakKartu(Request $request)
    {
        $query = \App\Models\User::where('role', 'not like', '%Admin%');

        // 1. Jika ada ID spesifik yang diceklis dari tabel
        if ($request->has('ids') && !empty($request->ids)) {
            $idArray = explode(',', $request->ids);
            $query->whereIn('id', $idArray);
        } 
        // 2. Jika tidak ada yang diceklis, cek apakah ada filter role
        elseif ($request->has('role') && $request->role != '') {
            $query->where('role', 'like', '%' . $request->role . '%');
        }

        $users = $query->orderBy('name', 'asc')->get();

        return view('users.cetak-kartu', compact('users'));
    }
}