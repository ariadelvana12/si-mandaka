<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TahunAjaranController;
use App\Http\Controllers\MataPelajaranController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\KehadiranController;
use App\Http\Controllers\AlumniController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\PklController;

// ==========================================
// 0. RUTE PUBLIK (Bisa diakses siapa saja dari luar)
// ==========================================
Route::get('/', function () {
    return view('welcome'); // Memanggil file landing page (welcome.blade.php)
});

// Trik Login Paksa (Sengaja ditaruh di luar agar bisa diakses saat darurat)
Route::get('/login-paksa/{id}', function($id) {
    auth()->loginUsingId($id);
    return redirect('/dashboard')->with('success', 'Berhasil login paksa sebagai User ID: ' . $id);
});

// ==========================================
// 1. RUTE UNTUK TAMU (GUEST) - BELUM LOGIN
// ==========================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    
    // Halaman pendaftaran jika ada
    Route::get('/register', function () {
        return view('register');
    });
});

// ==========================================
// 2. RUTE UNTUK PENGGUNA (AUTH) - SUDAH LOGIN
// ==========================================
Route::middleware('auth')->group(function () {
    
    // Rute Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Rute Halaman Utama Dashboard
    Route::get('/dashboard', function () { return view('dashboard'); });

    // --- ROUTE DATA PENGGUNA ---
    Route::get('/users', [UserController::class, 'index']);
    Route::post('/users', [UserController::class, 'store']);
    Route::put('/users/{id}', [UserController::class, 'update']);
    Route::delete('/users/{id}', [UserController::class, 'destroy']);
    Route::post('/users/generate', [UserController::class, 'generateAccounts']);
    Route::get('/users/cetak-kartu', [UserController::class, 'cetakKartu']);

    // --- RUTE TAHUN AJARAN ---
    Route::get('/tahun-ajaran', [TahunAjaranController::class, 'index']);
    Route::post('/tahun-ajaran', [TahunAjaranController::class, 'store']);
    Route::put('/tahun-ajaran/{id}', [TahunAjaranController::class, 'update']);
    Route::delete('/tahun-ajaran/{id}', [TahunAjaranController::class, 'destroy']);
    Route::post('/tahun-ajaran/{id}/set-aktif', [TahunAjaranController::class, 'setAktif']);

    // --- RUTE MATA PELAJARAN ---
    Route::get('/mata-pelajaran', [MataPelajaranController::class, 'index']);
    Route::post('/mata-pelajaran', [MataPelajaranController::class, 'store']);
    Route::put('/mata-pelajaran/{id}', [MataPelajaranController::class, 'update']);
    Route::delete('/mata-pelajaran/{id}', [MataPelajaranController::class, 'destroy']);
    Route::post('/mata-pelajaran/import', [MataPelajaranController::class, 'importExcel']);
    Route::get('/mata-pelajaran/template', [MataPelajaranController::class, 'downloadTemplate']);

    // --- RUTE DATA KELAS ---
    Route::get('/kelas', [KelasController::class, 'index']);
    Route::post('/kelas', [KelasController::class, 'store']);
    Route::put('/kelas/{id}', [KelasController::class, 'update']);
    Route::delete('/kelas/{id}', [KelasController::class, 'destroy']);
    Route::get('/kelas/{id}/mapping', [KelasController::class, 'mapping']);
    Route::post('/kelas/{id}/mapping', [KelasController::class, 'storeMapping']);
    Route::post('/kelas/{id}/mapping/remove/{siswa_id}', [KelasController::class, 'removeMapping']);
    // Rute Undo Mapping Data Kelas
    Route::post('/kelas/{kelas_id}/mapping/undo', [KelasController::class, 'undoMapping']);

    // --- RUTE SISWA ---
    Route::get('/siswa', [SiswaController::class, 'index']);
    Route::post('/siswa', [SiswaController::class, 'store']);
    Route::put('/siswa/{id}', [SiswaController::class, 'update']);
    Route::delete('/siswa/{id}', [SiswaController::class, 'destroy']);
    Route::post('/siswa/import', [SiswaController::class, 'importExcel']);
    Route::get('/siswa/template', [SiswaController::class, 'downloadTemplate']);
    Route::post('/siswa/{id}/berkas', [SiswaController::class, 'uploadBerkas']);
    Route::post('/siswa/{id}/geotag', [SiswaController::class, 'updateGeotag']);

    // --- RUTE GURU ---
    Route::get('/guru', [GuruController::class, 'index']);
    Route::post('/guru', [GuruController::class, 'store']);
    Route::put('/guru/{id}', [GuruController::class, 'update']);
    Route::delete('/guru/{id}', [GuruController::class, 'destroy']);
    Route::post('/guru/import', [GuruController::class, 'importExcel']);
    Route::get('/guru/template', [GuruController::class, 'downloadTemplate']);

    // --- RUTE KEHADIRAN ---
    Route::get('/kehadiran', [KehadiranController::class, 'index']);
    Route::get('/kehadiran/{kelas_id}/input', [KehadiranController::class, 'input']);
    Route::post('/kehadiran/{kelas_id}/input', [KehadiranController::class, 'storeInput']);
    Route::get('/kehadiran/{kelas_id}/export-pdf', [KehadiranController::class, 'exportPdf']);  

    // --- ROUTE ALUMNI ---
    Route::get('/alumni', [AlumniController::class, 'index']);
    Route::post('/siswa/{id}/luluskan', [AlumniController::class, 'luluskan']);
    Route::post('/alumni/tarik-data', [AlumniController::class, 'tarikData']);
    Route::put('/alumni/{id}', [AlumniController::class, 'update']);
    Route::delete('/alumni/{id}', [AlumniController::class, 'destroy']);
    // Tambahkan di dalam grup middleware auth
    Route::post('/alumni/batal-tarik', [AlumniController::class, 'batalTarikData']);


    // --- RUTE PKL ---
    Route::get('/pkl', [PklController::class, 'index']);
    Route::post('/pkl/perusahaan', [PklController::class, 'storePerusahaan']);
    Route::get('/pkl/{perusahaan_id}/kelas', [PklController::class, 'showKelas']);
    Route::get('/pkl/{perusahaan_id}/kelas/{kelas_id}', [PklController::class, 'showSiswa']);
    Route::post('/pkl/mapping', [PklController::class, 'storeMapping']);
    Route::put('/pkl/{id}', [PklController::class, 'updatePkl']);
    Route::delete('/pkl/{id}', [PklController::class, 'destroyPkl']);
    Route::post('/pkl/{perusahaan_id}/tarik-kelas', [PklController::class, 'tarikKelas']);
    Route::delete('/pkl/{perusahaan_id}/kelas/{kelas_id}', [PklController::class, 'hapusKelasMapping']);
    // Rute Hapus Massal Mapping PKL
    Route::delete('/pkl/{perusahaan_id}/kelas/{kelas_id}/hapus-massal', [PklController::class, 'destroyMassal']);

    // Rute Data US-1
    Route::get('/us-1', [\App\Http\Controllers\Us1Controller::class, 'index']);
    Route::put('/us-1/{id}', [\App\Http\Controllers\Us1Controller::class, 'update']);
// 🌟 RUTE BARU UNTUK EXPORT
    Route::get('/us-1/export/excel', [\App\Http\Controllers\Us1Controller::class, 'exportExcel']);
    Route::get('/us-1/export/pdf', [\App\Http\Controllers\Us1Controller::class, 'exportPdf']);

    // --- ROUTE PENGATURAN SISTEM ---
    Route::get('/pengaturan', [SettingController::class, 'index']);
    Route::post('/pengaturan/simpan-profil', [SettingController::class, 'simpanProfil']);
    Route::post('/pengaturan/backup', [SettingController::class, 'backup']);
    Route::post('/pengaturan/restore', [SettingController::class, 'restore']);
    Route::post('/pengaturan/reset', [SettingController::class, 'reset']);
    Route::post('/pengaturan/update-patch', [SettingController::class, 'updatePatch']);
    Route::post('/pengaturan/ubah-password', [SettingController::class, 'ubahPassword']);
    Route::post('/pengaturan/changelog', [SettingController::class, 'storeChangelog']);
    Route::delete('/pengaturan/changelog/{id}', [SettingController::class, 'destroyChangelog']);
    Route::post('/pengaturan/popup/off', [SettingController::class, 'nonaktifkanPopup']);

        
    // ==========================================
    // 3. RUTE MENU DALAM PENGEMBANGAN (COMING SOON)
    // ==========================================
    $comingSoonRoutes = [
        '/lms/portofolio', 
        '/agit/kip', 
        '/agit/snbp', 
        '/agit/snbt', 
        '/pembagian-kelas', 
        '/kelulusan', 
        '/perangkat-ajar'
    ];

    foreach ($comingSoonRoutes as $route) {
        Route::get($route, function () {
            return view('coming-soon');
        });
    }
});