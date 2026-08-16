<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;
use ZipArchive;

class SettingController extends Controller
{
    // 1. Tampilkan Halaman Pengaturan
    public function index()
    {
        // Ambil data nama aplikasi dari file .env (Default: Si-Mandaka)
        $appData = [
            'nama_aplikasi' => env('APP_NAME', 'Si-Mandaka'),
            'versi' => 'v1.0.0 (Stable)',
            'tema' => session('tema', 'light') // Ambil tema dari session
        ];

        return view('pengaturan.index', compact('appData'));
    }

    // 2. Simpan Profil & Tema
    public function simpanProfil(Request $request)
    {
        $request->validate(['nama_aplikasi' => 'required|string|max:50']);

        // A. Ubah nama aplikasi di file .env
        $path = base_path('.env');
        if (file_exists($path)) {
            $env = file_get_contents($path);
            // Replace baris APP_NAME
            $env = preg_replace('/^APP_NAME=.*$/m', 'APP_NAME="' . $request->nama_aplikasi . '"', $env);
            file_put_contents($path, $env);
        }

        // B. Simpan pilihan tema di Session (agar tampilan tidak berubah-ubah)
        session(['tema' => $request->tema]);

        // Clear cache config agar perubahan .env terbaca
        Artisan::call('config:clear');

        return back()->with('success', 'Profil sistem dan tema berhasil diperbarui!');
    }

    // 3. Backup Database (Ekspor ke .sql)
    public function backup()
    {
        try {
            $database = env('DB_DATABASE');
            $username = env('DB_USERNAME');
            $password = env('DB_PASSWORD');
            $host = env('DB_HOST', '127.0.0.1');

            $fileName = 'backup_' . $database . '_' . date('Y-m-d_H-i-s') . '.sql';
            $filePath = storage_path('app/public/' . $fileName);

            // Perintah mysqldump (Pastikan MySQL path sudah masuk Environment Variables di Windows)
            $passwordStr = empty($password) ? '' : "-p{$password}";
            $command = "mysqldump -u {$username} {$passwordStr} -h {$host} {$database} > \"{$filePath}\"";
            
            exec($command);

            if (file_exists($filePath)) {
                return Response::download($filePath)->deleteFileAfterSend(true);
            } else {
                return back()->with('error', 'Gagal membuat backup! Pastikan perintah mysqldump aktif di server/XAMPP Anda.');
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat backup: ' . $e->getMessage());
        }
    }

    // 4. Restore Database (Impor dari .sql)
    // 5. Update Patch (Versi Maksimal 🚀)
    public function updatePatch(Request $request)
    {
        $request->validate([
            'file_patch' => 'required|file|mimes:zip'
        ], [
            'file_patch.mimes' => 'File patch harus berformat .zip!'
        ]);

        try {
            $zip = new ZipArchive();
            $status = $zip->open($request->file('file_patch')->getRealPath());

            if ($status === true) {
                // 1. Ekstrak langsung ke folder utama aplikasi Laravel (menimpa file lama)
                $zip->extractTo(base_path());
                $zip->close();

                // 2. JALANKAN RUTINITAS "SAPU BERSIH" LARAVEL
                // Update struktur database jika ada tabel baru
                Artisan::call('migrate', ['--force' => true]); 
                
                // Hapus semua ingatan/cache lama agar file baru langsung terbaca
                Artisan::call('optimize:clear'); 
                Artisan::call('view:clear');
                Artisan::call('route:clear');
                Artisan::call('config:clear');

                return back()->with('success', 'Update Patch berhasil! Sistem telah di-refresh ke versi terbaru.');
            } else {
                return back()->with('error', 'File ZIP rusak atau tidak bisa diekstrak oleh sistem.');
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal update patch: ' . $e->getMessage());
        }
    }

    // 6. Factory Reset (Kuras Data)
    public function reset(Request $request)
    {
        try {
            // Matikan pengecekan Foreign Key sementara agar tidak error saat dihapus
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');

            // Kuras habis (Truncate) isi tabel-tabel transaksional (Ubah/tambah sesuai nama tabelmu)
            DB::table('kehadirans')->truncate();
            DB::table('alumnis')->truncate();
            DB::table('siswas')->truncate();
            DB::table('kelas')->truncate();
            // DB::table('users')->truncate(); // JANGAN UN-COMMENT INI! Nanti adminnya ikut kehapus 😂

            // Nyalakan kembali pengecekan Foreign Key
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');

            return back()->with('success', 'Peringatan: Data sistem berhasil di-reset ke Pengaturan Pabrik (Data Kosong).');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mereset sistem: ' . $e->getMessage());
        }
    }
}