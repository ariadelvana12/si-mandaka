<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Response;
use ZipArchive;

class SettingController extends Controller
{
    // ==============================================
    // 1. TAMPILAN HALAMAN PENGATURAN
    // ==============================================
    public function index()
    {
        // Ambil data nama aplikasi dari file .env (Default: Si-Mandaka)
        $appData = [
            'nama_aplikasi' => env('APP_NAME', 'Si-Mandaka'),
            'versi' => 'v1.2.0 (Stable)',
            'tema' => session('tema', 'light') // Ambil tema dari session
        ];

        return view('pengaturan.index', compact('appData'));
    }

    // ==============================================
    // 2. FITUR AKUN (SIMPAN PROFIL & PASSWORD)
    // ==============================================
    public function simpanProfil(Request $request)
    {
        $user = \App\Models\User::find(auth()->id());
        $user->name = $request->name;
        
        // Opsional: jika ingin memperbarui email/username
        if($request->has('email')) {
            $user->email = $request->email;
        }
        
        $user->save();

        return back()->with('success', 'Profil akun berhasil diperbarui!');
    }

    public function ubahPassword(Request $request)
    {
        $request->validate([
            'password_lama' => 'required',
            'password_baru' => 'required|min:6|confirmed',
        ]);

        $user = \App\Models\User::find(auth()->id());

        if (!Hash::check($request->password_lama, $user->password)) {
            return back()->with('error', 'Gagal! Password lama yang Anda masukkan salah.');
        }

        $user->password = Hash::make($request->password_baru);
        $user->save();

        return back()->with('success', 'Password berhasil diubah. Silakan gunakan password baru untuk login selanjutnya.');
    }

    // ==============================================
    // 3. FITUR POP-UP DASHBOARD (JSON STORAGE)
    // ==============================================
    public function updatePopup(Request $request)
    {
        $data = [
            'is_active' => $request->has('is_active'),
            'judul' => $request->judul,
            'isi' => $request->isi,
            'durasi' => (int)$request->durasi,
        ];
        
        // Simpan ke file JSON agar tidak perlu bikin tabel database baru
        File::put(storage_path('app/popup_dashboard.json'), json_encode($data));

        return back()->with('success', 'Pop-up Pengumuman/Changelog berhasil disimpan dan ditayangkan!');
    }

    // ==============================================
    // 4. FITUR DATABASE (BACKUP & RESET)
    // ==============================================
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

    public function reset(Request $request)
    {
        try {
            // Matikan pengecekan Foreign Key sementara agar tidak error saat dihapus
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');

            // Kuras habis (Truncate) isi tabel-tabel transaksional
            DB::table('kehadirans')->truncate();
            DB::table('alumnis')->truncate();
            DB::table('siswas')->truncate();
            DB::table('kelas')->truncate();
            
            // JANGAN UN-COMMENT TRUNCATE USERS, Adminnya akan ikut terhapus!
            // DB::table('users')->truncate(); 

            // Nyalakan kembali pengecekan Foreign Key
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');

            return back()->with('success', 'Peringatan: Data sistem berhasil di-reset ke Pengaturan Pabrik (Data Kosong).');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mereset sistem: ' . $e->getMessage());
        }
    }

    // ==============================================
    // 5. FITUR UPDATE PATCH SISTEM (ZIP EXTRACT)
    // ==============================================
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
                Artisan::call('migrate', ['--force' => true]); // Update struktur database
                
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
    // ==============================================
    // 6. FITUR CHANGELOG & POP-UP (TERINTEGRASI)
    // ==============================================
    public function storeChangelog(Request $request)
    {
        $request->validate([
            'versi' => 'required',
            'tanggal' => 'required',
            'role' => 'required',
            'fitur' => 'required'
        ]);

        $file = storage_path('app/changelog.json');
        $changelogs = file_exists($file) ? json_decode(file_get_contents($file), true) : [];

        // Pisahkan teks berdasarkan enter agar menjadi array checklist
        $fiturArray = array_filter(array_map('trim', explode("\n", $request->fitur)));

        $newLog = [
            'id' => uniqid(),
            'versi' => $request->versi,
            'tanggal' => $request->tanggal,
            'role' => $request->role,
            'fitur' => array_values($fiturArray)
        ];

        // Masukkan data baru ke paling atas
        array_unshift($changelogs, $newLog);
        File::put($file, json_encode($changelogs));

        // 🌟 JIKA CHECKBOX POP-UP DICENTANG
        if ($request->has('is_popup')) {
            $isiPopup = "Terdapat pembaruan sistem baru (" . $request->tanggal . ").\n\nFitur Baru:\n- " . implode("\n- ", $fiturArray);
            
            $popupData = [
                'is_active' => true,
                'judul' => 'Update ' . $request->versi,
                'isi' => $isiPopup,
                'durasi' => (int)$request->durasi ?? 5,
            ];
            File::put(storage_path('app/popup_dashboard.json'), json_encode($popupData));
        }

        return back()->with('success', 'Catatan pembaruan berhasil dipublikasikan!');
    }

    public function destroyChangelog($id)
    {
        $file = storage_path('app/changelog.json');
        if(file_exists($file)) {
            $changelogs = json_decode(file_get_contents($file), true);
            $changelogs = array_filter($changelogs, function($log) use ($id) {
                return $log['id'] !== $id;
            });
            File::put($file, json_encode(array_values($changelogs)));
        }
        return back()->with('success', 'Riwayat pembaruan berhasil dihapus.');
    }

    public function nonaktifkanPopup()
    {
        $file = storage_path('app/popup_dashboard.json');
        if (file_exists($file)) {
            $data = json_decode(file_get_contents($file), true);
            $data['is_active'] = false;
            File::put($file, json_encode($data));
        }
        return back()->with('success', 'Pop-up pengumuman di Dashboard telah dimatikan.');
    }
}