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
use App\Http\Controllers\EraporController; // <-- Pastikan ini sudah ada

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

    // 🌟 JALUR KHUSUS E-RAPOR (LOGIN)
    Route::get('/e-rapor/login', [EraporController::class, 'showLogin'])->name('erapor.login');
    Route::post('/e-rapor/login', [EraporController::class, 'prosesLogin']);
});

// ==========================================
// 2. RUTE UNTUK PENGGUNA (AUTH) - SUDAH LOGIN
// ==========================================
Route::middleware('auth')->group(function () {
    
    // Rute Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Rute Halaman Utama Dashboard Si-Mandaka
    Route::get('/dashboard', function () { return view('dashboard'); });

    // 🌟 DASHBOARD KHUSUS E-RAPOR
    Route::get('/e-rapor/dashboard', [EraporController::class, 'dashboard'])->name('erapor.dashboard');
    Route::post('/e-rapor/logout', [EraporController::class, 'logout'])->name('erapor.logout');
    Route::get('/e-rapor/pengguna', [EraporController::class, 'dataPengguna'])->name('erapor.pengguna');
    Route::get('/e-rapor/tahun-ajaran', [EraporController::class, 'dataTahunAjaran'])->name('erapor.tahun_ajaran');
    Route::get('/e-rapor/mata-pelajaran', [EraporController::class, 'dataMataPelajaran'])->name('erapor.mata_pelajaran');
    Route::get('/e-rapor/ekstrakurikuler', [EraporController::class, 'dataEkstrakurikuler'])->name('erapor.ekstrakurikuler');
    Route::post('/e-rapor/ekstrakurikuler', [EraporController::class, 'storeEkstrakurikuler'])->name('erapor.ekstrakurikuler.store');
    Route::get('/e-rapor/kehadiran', [EraporController::class, 'dataKehadiran'])->name('erapor.kehadiran');
    Route::get('/e-rapor/kehadiran/pdf/{kelas_id}', [EraporController::class, 'exportPdfKehadiran'])->name('erapor.kehadiran.pdf');

    
    // Rute Edit, Delete, dan Mapping
    Route::put('/e-rapor/ekstrakurikuler/{id}', [EraporController::class, 'updateEkstrakurikuler'])->name('erapor.ekstrakurikuler.update');
    Route::delete('/e-rapor/ekstrakurikuler/{id}', [EraporController::class, 'destroyEkstrakurikuler'])->name('erapor.ekstrakurikuler.destroy');
    Route::get('/e-rapor/ekstrakurikuler/{id}/mapping', [EraporController::class, 'mappingEkstrakurikuler'])->name('erapor.ekstrakurikuler.mapping');
    Route::post('/e-rapor/ekstrakurikuler/{id}/mapping', [EraporController::class, 'storeMappingEkstrakurikuler'])->name('erapor.ekstrakurikuler.mapping.store');
    Route::get('/e-rapor/kelas', [EraporController::class, 'dataKelas'])->name('erapor.kelas');
    Route::get('/e-rapor/guru', [EraporController::class, 'dataGuru'])->name('erapor.guru');
    Route::get('/e-rapor/siswa', [EraporController::class, 'dataSiswa'])->name('erapor.siswa');


    // 🌟 RUTE DIMENSI PROFIL (P5)
    Route::get('/e-rapor/dimensi', [EraporController::class, 'dataDimensi'])->name('erapor.dimensi');
    Route::post('/e-rapor/dimensi', [EraporController::class, 'storeDimensi'])->name('erapor.dimensi.store');
    Route::put('/e-rapor/dimensi/{id}', [EraporController::class, 'updateDimensi'])->name('erapor.dimensi.update');
    Route::delete('/e-rapor/dimensi/{id}', [EraporController::class, 'destroyDimensi'])->name('erapor.dimensi.destroy');

    // 🌟 RUTE DATA KEGIATAN P5
    Route::get('/e-rapor/kegiatan', [EraporController::class, 'dataKegiatan'])->name('erapor.kegiatan');
    Route::post('/e-rapor/kegiatan', [EraporController::class, 'storeKegiatan'])->name('erapor.kegiatan.store');
    Route::put('/e-rapor/kegiatan/{id}', [EraporController::class, 'updateKegiatan'])->name('erapor.kegiatan.update');
    Route::delete('/e-rapor/kegiatan/{id}', [EraporController::class, 'destroyKegiatan'])->name('erapor.kegiatan.destroy');

    // 🌟 RUTE KELOMPOK KOKURIKULER (P5)
    Route::get('/e-rapor/kelompok', [EraporController::class, 'dataKelompok'])->name('erapor.kelompok');
    Route::post('/e-rapor/kelompok', [EraporController::class, 'storeKelompok'])->name('erapor.kelompok.store');
    Route::put('/e-rapor/kelompok/{id}', [EraporController::class, 'updateKelompok'])->name('erapor.kelompok.update');
    Route::delete('/e-rapor/kelompok/{id}', [EraporController::class, 'destroyKelompok'])->name('erapor.kelompok.destroy');

    // 🌟 RUTE ANGGOTA KELOMPOK
    Route::get('/e-rapor/kelompok/{id}/anggota', [EraporController::class, 'anggotaKelompok'])->name('erapor.kelompok.anggota');
    Route::post('/e-rapor/kelompok/{id}/anggota', [EraporController::class, 'storeAnggotaKelompok'])->name('erapor.kelompok.anggota.store');
    Route::delete('/e-rapor/kelompok/{id}/anggota/{siswa_id}', [EraporController::class, 'destroyAnggotaKelompok'])->name('erapor.kelompok.anggota.destroy');

    // 🌟 RUTE KEGIATAN KELOMPOK
    Route::get('/e-rapor/kelompok/{id}/kegiatan', [EraporController::class, 'kegiatanKelompok'])->name('erapor.kelompok.kegiatan');
    Route::post('/e-rapor/kelompok/{id}/kegiatan', [EraporController::class, 'storeKegiatanKelompok'])->name('erapor.kelompok.kegiatan.store');
    Route::delete('/e-rapor/kelompok/{id}/kegiatan/{kegiatan_id}', [EraporController::class, 'destroyKegiatanKelompok'])->name('erapor.kelompok.kegiatan.destroy');

    // ====================================================================
    // 🌟 RUTE RAPORT & LEGER NILAI
    // ====================================================================
    Route::get('/e-rapor/leger', [EraporController::class, 'legerNilai'])->name('erapor.leger');
    Route::get('/e-rapor/leger/{kelas_id}', [EraporController::class, 'detailLeger'])->name('erapor.leger.detail');
    
    // Rute Export (Akan kita buat fungsionalitasnya di Tahap 2)
    Route::get('/e-rapor/leger/{kelas_id}/pdf', [EraporController::class, 'exportLegerPdf'])->name('erapor.leger.pdf');
    Route::get('/e-rapor/leger/{kelas_id}/excel', [EraporController::class, 'exportLegerExcel'])->name('erapor.leger.excel');
    
    // ====================================================================
    // 🌟 RUTE CETAK RAPOR
    // ====================================================================
    Route::get('/e-rapor/cetakrapor', [EraporController::class, 'cetakRapor'])->name('erapor.cetakrapor');
    Route::get('/e-rapor/cetakrapor/{kelas_id}', [EraporController::class, 'detailCetakRapor'])->name('erapor.cetakrapor.detail');
    
    // Rute Generate PDF (Logikanya akan kita buat di Tahap 2)
    Route::get('/e-rapor/cetakrapor/kelengkapan/{siswa_id}', [EraporController::class, 'pdfKelengkapan'])->name('erapor.cetakrapor.kelengkapan');
    Route::get('/e-rapor/cetakrapor/semester/{siswa_id}', [EraporController::class, 'pdfSemester'])->name('erapor.cetakrapor.semester');

    Route::get('/e-rapor/tujuan-pembelajaran', [\App\Http\Controllers\EraporController::class, 'tujuanPembelajaran'])->name('erapor.tujuan_pembelajaran');
    Route::post('/e-rapor/tujuan-pembelajaran/simpan', [\App\Http\Controllers\EraporController::class, 'simpanTujuanPembelajaran'])->name('erapor.simpan_tujuan');
    Route::get('/e-rapor/penilaian-akhir', [\App\Http\Controllers\EraporController::class, 'penilaianAkhir'])->name('erapor.penilaian_akhir');
    Route::post('/e-rapor/penilaian-akhir/simpan', [\App\Http\Controllers\EraporController::class, 'simpanNilaiAkhir'])->name('erapor.simpan_nilai');
    
    Route::get('/e-rapor/walas/kokurikuler', [\App\Http\Controllers\EraporController::class, 'walasKokurikuler'])->name('erapor.walas.kokurikuler');
    Route::get('/e-rapor/walas/kokurikuler/{id}/anggota', [\App\Http\Controllers\EraporController::class, 'anggotaKokurikuler'])->name('erapor.walas.kokurikuler.anggota');
    Route::get('/e-rapor/walas/kokurikuler/{id}/kegiatan', [\App\Http\Controllers\EraporController::class, 'kegiatanKokurikuler'])->name('erapor.walas.kokurikuler.kegiatan');
    Route::post('/e-rapor/walas/kokurikuler/{id}/kegiatan/simpan', [\App\Http\Controllers\EraporController::class, 'simpanKegiatanKelompok'])->name('erapor.walas.kokurikuler.kegiatan.simpan');
    Route::post('/e-rapor/walas/kokurikuler/{kelompok_id}/kegiatan/{kegiatan_id}/hapus', [\App\Http\Controllers\EraporController::class, 'hapusKegiatanKelompok'])->name('erapor.walas.kokurikuler.kegiatan.hapus');
    Route::get('/e-rapor/walas/kokurikuler/{kelompok_id}/kegiatan/{kegiatan_id}/capaian', [\App\Http\Controllers\EraporController::class, 'capaianAkhirKokurikuler'])->name('erapor.walas.kokurikuler.capaian');
    Route::post('/e-rapor/walas/kokurikuler/{kelompok_id}/kegiatan/{kegiatan_id}/capaian/simpan', [\App\Http\Controllers\EraporController::class, 'simpanCapaianAkhirKokurikuler'])->name('erapor.walas.kokurikuler.capaian.simpan');
    Route::post('/e-rapor/walas/kokurikuler/capaian/{id}/hapus', [\App\Http\Controllers\EraporController::class, 'hapusCapaianAkhirKokurikuler'])->name('erapor.walas.kokurikuler.capaian.hapus');

    Route::get('/e-rapor/walas/kokurikuler/{kelompok_id}/kegiatan/{kegiatan_id}/nilai', [\App\Http\Controllers\EraporController::class, 'nilaiKokurikuler'])->name('erapor.walas.kokurikuler.nilai');
Route::post('/e-rapor/walas/kokurikuler/{kelompok_id}/kegiatan/{kegiatan_id}/nilai/simpan', [\App\Http\Controllers\EraporController::class, 'simpanNilaiKokurikuler'])->name('erapor.walas.kokurikuler.nilai.simpan');

Route::get('/e-rapor/walas/kokurikuler/{kelompok_id}/kegiatan/{kegiatan_id}/deskripsi', [\App\Http\Controllers\EraporController::class, 'deskripsiKokurikuler'])->name('erapor.walas.kokurikuler.deskripsi');
Route::post('/e-rapor/walas/kokurikuler/{kelompok_id}/kegiatan/{kegiatan_id}/deskripsi/simpan', [\App\Http\Controllers\EraporController::class, 'simpanDeskripsiKokurikuler'])->name('erapor.walas.kokurikuler.deskripsi.simpan');
Route::post('/e-rapor/walas/kokurikuler/capaian/{id}/update', [\App\Http\Controllers\EraporController::class, 'updateCapaianAkhirKokurikuler'])->name('erapor.walas.kokurikuler.capaian.update');

Route::get('/e-rapor/pembina/ekstrakurikuler', [\App\Http\Controllers\EraporController::class, 'pembinaEkskul'])->name('erapor.pembina.ekskul');
Route::get('/e-rapor/pembina/ekstrakurikuler/{id}/anggota', [\App\Http\Controllers\EraporController::class, 'kelolaAnggotaEkskul'])->name('erapor.pembina.ekskul.anggota');
Route::post('/e-rapor/pembina/ekstrakurikuler/{id}/simpan-nilai', [\App\Http\Controllers\EraporController::class, 'simpanNilaiEkskul'])->name('erapor.pembina.ekskul.simpan');

// ==========================================
// 🌟 ROUTE WALI KELAS - EKSKUL (MAPPING)
// ==========================================
Route::get('/e-rapor/walas/ekstrakurikuler', [\App\Http\Controllers\EraporController::class, 'ekstrakurikulerWalas'])->name('erapor.walas.ekskul');
Route::post('/e-rapor/walas/ekstrakurikuler/mapping', [\App\Http\Controllers\EraporController::class, 'simpanMappingEkskulWalas'])->name('erapor.walas.ekskul.mapping');

// ==========================================
// 🌟 ROUTE WALI KELAS - DATA SISWA (BUKU INDUK)
// ==========================================
Route::get('/e-rapor/walas/siswa', [\App\Http\Controllers\EraporController::class, 'walasSiswaIndex'])->name('erapor.walas.siswa');
Route::post('/e-rapor/walas/siswa/simpan', [\App\Http\Controllers\EraporController::class, 'walasSiswaSimpan'])->name('erapor.walas.siswa.simpan');
Route::post('/e-rapor/walas/siswa/{id}/update', [\App\Http\Controllers\EraporController::class, 'walasSiswaUpdate'])->name('erapor.walas.siswa.update');
Route::post('/e-rapor/walas/siswa/{id}/hapus', [\App\Http\Controllers\EraporController::class, 'walasSiswaHapus'])->name('erapor.walas.siswa.hapus');
Route::post('/e-rapor/walas/siswa/{id}/geotag', [\App\Http\Controllers\EraporController::class, 'walasSiswaGeotag'])->name('erapor.walas.siswa.geotag');
Route::post('/e-rapor/walas/siswa/{id}/berkas', [\App\Http\Controllers\EraporController::class, 'walasSiswaBerkas'])->name('erapor.walas.siswa.berkas');

// ==========================================
// 🌟 ROUTE WALI KELAS - KETIDAKHADIRAN
// ==========================================
Route::get('/e-rapor/walas/ketidakhadiran', [\App\Http\Controllers\EraporController::class, 'walasKetidakhadiranIndex'])->name('erapor.walas.ketidakhadiran');

// Rute ini disiapkan untuk langkah selanjutnya (Input & PDF)
Route::get('/e-rapor/walas/ketidakhadiran/{kelas_id}/input', [\App\Http\Controllers\EraporController::class, 'walasKetidakhadiranInput'])->name('erapor.walas.ketidakhadiran.input');
Route::get('/e-rapor/walas/ketidakhadiran/{kelas_id}/export-pdf', [\App\Http\Controllers\EraporController::class, 'walasKetidakhadiranPdf'])->name('erapor.walas.ketidakhadiran.pdf');
Route::get('/e-rapor/walas/ketidakhadiran/{kelas_id}/input', [\App\Http\Controllers\EraporController::class, 'walasKetidakhadiranInput'])->name('erapor.walas.ketidakhadiran.input');

// 🌟 RUTE BARU: Untuk menyimpan data absen harian
Route::post('/e-rapor/walas/ketidakhadiran/{kelas_id}/simpan', [\App\Http\Controllers\EraporController::class, 'walasKetidakhadiranSimpan'])->name('erapor.walas.ketidakhadiran.simpan');

// ==========================================
// 🌟 ROUTE WALI KELAS - CATATAN KELAS
// ==========================================
Route::get('/e-rapor/walas/catatan', [\App\Http\Controllers\EraporController::class, 'walasCatatanIndex'])->name('erapor.walas.catatan');
Route::get('/e-rapor/walas/catatan/{kelas_id}/input', [\App\Http\Controllers\EraporController::class, 'walasCatatanInput'])->name('erapor.walas.catatan.input');
Route::post('/e-rapor/walas/catatan/{kelas_id}/simpan', [\App\Http\Controllers\EraporController::class, 'walasCatatanSimpan'])->name('erapor.walas.catatan.simpan');

// ==========================================
// 🌟 ROUTE WALI KELAS - CETAK LEGER
// ==========================================
Route::get('/e-rapor/walas/leger', [\App\Http\Controllers\EraporController::class, 'walasLegerIndex'])->name('erapor.walas.leger');
Route::get('/e-rapor/walas/leger/{kelas_id}/excel', [\App\Http\Controllers\EraporController::class, 'walasLegerExcel'])->name('erapor.walas.leger.excel');
Route::get('/e-rapor/walas/leger', [\App\Http\Controllers\EraporController::class, 'walasLegerIndex'])->name('erapor.walas.leger');

// 🌟 RUTE BARU UNTUK DETAIL LEGER
Route::get('/e-rapor/walas/leger/{kelas_id}/detail', [\App\Http\Controllers\EraporController::class, 'walasLegerDetail'])->name('erapor.walas.leger.detail');
Route::get('/e-rapor/walas/leger/{kelas_id}/excel', [\App\Http\Controllers\EraporController::class, 'walasLegerExcel'])->name('erapor.walas.leger.excel');
Route::get('/e-rapor/walas/leger/{kelas_id}/pdf', [\App\Http\Controllers\EraporController::class, 'walasLegerPdf'])->name('erapor.walas.leger.pdf');

// ==========================================
// 🌟 ROUTE WALI KELAS - CETAK RAPOR
// ==========================================
Route::get('/e-rapor/walas/cetak-rapor', [\App\Http\Controllers\EraporController::class, 'walasCetakRaporIndex'])->name('erapor.walas.cetakrapor');
Route::get('/e-rapor/walas/cetak-rapor/{kelas_id}/detail', [\App\Http\Controllers\EraporController::class, 'walasCetakRaporDetail'])->name('erapor.walas.cetakrapor.detail');

// Route Detail Cetak Rapor (Yang sudah ada)
Route::get('/e-rapor/walas/cetak-rapor/{kelas_id}/detail', [\App\Http\Controllers\EraporController::class, 'walasCetakRaporDetail'])->name('erapor.walas.cetakrapor.detail');

// 🌟 ROUTE BARU: Cetak Kelengkapan Rapor (Cover & Biodata)
Route::get('/e-rapor/walas/cetak-rapor/kelengkapan/{siswa_id}', [\App\Http\Controllers\EraporController::class, 'walasCetakKelengkapan'])->name('erapor.walas.cetakrapor.kelengkapan');
Route::get('/e-rapor/walas/cetak-rapor/semester/{siswa_id}', [\App\Http\Controllers\EraporController::class, 'walasCetakSemester'])->name('erapor.walas.cetakrapor.semester');

// 🌟 ROUTE PENGATURAN SEKOLAH (ADMIN)
Route::get('/e-rapor/admin/pengaturan-sekolah', [\App\Http\Controllers\EraporController::class, 'pengaturanSekolah'])->name('erapor.admin.pengaturan');
Route::post('/e-rapor/admin/pengaturan-sekolah', [\App\Http\Controllers\EraporController::class, 'updatePengaturanSekolah'])->name('erapor.admin.pengaturan.update');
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
    Route::post('/mata-pelajaran/update-urutan', [MataPelajaranController::class, 'updateUrutan'])->name('mata-pelajaran.update-urutan');
    Route::post('/mata-pelajaran/{id}/mapping', [\App\Http\Controllers\MataPelajaranController::class, 'updateMapping']);
    Route::get('/pembelajaran', [\App\Http\Controllers\PembelajaranController::class, 'index'])->name('pembelajaran.index');
    Route::post('/pembelajaran', [\App\Http\Controllers\PembelajaranController::class, 'store'])->name('pembelajaran.store');
    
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