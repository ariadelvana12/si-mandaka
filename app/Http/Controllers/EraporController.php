<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\TahunAjaran;

class EraporController extends Controller
{
    // 1. Tampilkan Halaman Login
    public function showLogin()
    {
        // Ambil semua data tahun ajaran dari database
        $tahun_ajaran = TahunAjaran::all(); 
        
        // Kirim datanya ke halaman login e-rapor
        return view('erapor.login', compact('tahun_ajaran'));
    }

   // 2. Proses Cek Password Khusus E-Rapor
    public function prosesLogin(Request $request)
    {
        $request->validate([
            'identitas' => 'required',
            'password' => 'required'
        ]);

        if (Auth::attempt(['email' => $request->identitas, 'password' => $request->password])) {
            
            $role_pengguna = auth()->user()->role; 
            $is_allowed = false; // Status awal: Tidak diizinkan

            // 🌟 DETEKTOR OTOMATIS: Cek apakah role berupa Array (seperti ["GURU"]) atau Teks (seperti "GURU")
            if (is_array($role_pengguna)) {
                // Jika Array: Ubah semua isi array jadi huruf kecil, lalu cek apakah ada kata 'guru' atau 'admin'
                $role_kecil = array_map('strtolower', $role_pengguna);
                if (in_array('guru', $role_kecil) || in_array('admin', $role_kecil)) {
                    $is_allowed = true;
                }
            } else {
                // Jika Teks Biasa (String): Langsung ubah ke huruf kecil dan bandingkan
                if (strtolower($role_pengguna) == 'guru' || strtolower($role_pengguna) == 'admin') {
                    $is_allowed = true;
                }
            }

            // 🌟 KEPUTUSAN AKHIR
            if ($is_allowed) {
                // Jika diizinkan -> Masuk ke Dashboard E-Rapor
                $request->session()->regenerate();
                return redirect()->intended('/e-rapor/dashboard');
            } else {
                // Jika tidak diizinkan -> Tendang keluar
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->with('error', 'Akses Ditolak! Portal E-Rapor hanya untuk Guru dan Admin.');
            }
        }

        // Jika salah password atau email tidak ditemukan
        return back()->with('error', 'Email/Username atau Password salah!');
    }

    // 3. Tampilkan Dashboard E-Rapor
    public function dashboard()
    {
        $user = auth()->user();
        
        // 1. Amankan pembacaan Role (Mendukung format Array maupun String dari database)
        $role_raw = is_array($user->role) ? $user->role[0] : $user->role;
        $role = strtolower($role_raw); // Hasilnya pasti 'admin' atau 'guru'

        // 2. Deteksi otomatis apakah Guru ini adalah Wali Kelas
        $is_walikelas = false;

        if ($role == 'guru') {
            /* 
             * ⚠️ PENTING: Logika Database Wali Kelas 
             * Jika di sistem Si-Mandaka kamu sudah punya tabel Kelas (App\Models\Kelas), 
             * kamu bisa menggunakan query ini:
             * 
             * $is_walikelas = \App\Models\Kelas::where('wali_kelas_id', $user->id)->exists();
             * 
             * (Pastikan 'wali_kelas_id' disesuaikan dengan nama kolom di database-mu).
             * Untuk tes UI malam ini, saya "paksa" nilainya menjadi true agar kamu bisa lihat menunya.
             */
            $is_walikelas = true; // <-- Nanti ganti dengan query database di atas
        }

        // Lempar datanya ke tampilan Dashboard
        return view('erapor.dashboard', compact('role', 'is_walikelas'));
    }

    // 4. Proses Keluar (Logout) Khusus E-Rapor
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Kembalikan ke halaman login E-Rapor
        return redirect('/e-rapor/login');
    }
    // Tampilkan Halaman Data Pengguna (Khusus Admin E-Rapor)
  
    public function dataPengguna(Request $request)
    {
        $user = auth()->user();
        
        // Cek Role
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        
        $is_walikelas = false;
        if ($role == 'guru') {
            $is_walikelas = true; // Sesuai logika sebelumnya
        }

        // 🌟 PROTEKSI
        if ($role != 'admin') {
            return redirect('/e-rapor/dashboard')->with('error', 'Akses Ditolak! Halaman ini khusus Administrator.');
        }

        // 🌟 MULAI QUERY PENCARIAN & FILTER
        $query = \App\Models\User::query();

        // 1. Fitur Pencarian (Search Nama / Email)
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        // 2. Fitur Filter Role (Admin, Guru, Siswa, dll)
        if ($request->has('role_filter') && $request->role_filter != '' && $request->role_filter != 'Semua') {
            $query->where('role', 'like', '%' . $request->role_filter . '%');
        }

        // 3. Fitur Pengurutan (A-Z, Z-A, Terbaru)
        if ($request->has('sort')) {
            if ($request->sort == 'az') {
                $query->orderBy('name', 'asc');
            } elseif ($request->sort == 'za') {
                $query->orderBy('name', 'desc');
            } elseif ($request->sort == 'terlama') {
                $query->orderBy('created_at', 'asc');
            } else {
                $query->orderBy('created_at', 'desc'); // Default Terbaru
            }
        } else {
            $query->orderBy('created_at', 'desc'); // Default saat pertama buka
        }

        // 4. Pagination per 10 data
        $pengguna = $query->paginate(10)->appends($request->all());

        return view('erapor.pengguna', compact('role', 'is_walikelas', 'pengguna'));
    }
    // Tampilkan Halaman Tahun Ajaran (Khusus Admin E-Rapor)
    public function dataTahunAjaran(Request $request)
    {
        $user = auth()->user();
        
        // Cek Role
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        
        $is_walikelas = false;
        if ($role == 'guru') {
            $is_walikelas = true;
        }

        // 🌟 PROTEKSI
        if ($role != 'admin') {
            return redirect('/e-rapor/dashboard')->with('error', 'Akses Ditolak! Halaman ini khusus Administrator.');
        }

        // 1. Ambil Tahun Ajaran yang sedang Aktif (Berdasarkan is_active atau status)
        // 1. Ambil Tahun Ajaran yang sedang Aktif (Berdasarkan is_active)
        $ta_aktif = \App\Models\TahunAjaran::where('is_active', true)->first();

        // 2. Ambil Semua Daftar Tahun Ajaran untuk Tabel Riwayat
        $query = \App\Models\TahunAjaran::query();

        if ($request->has('search') && $request->search != '') {
            $query->where('tahun', 'like', '%' . $request->search . '%')
                  ->orWhere('semester', 'like', '%' . $request->search . '%');
        }

        $semua_ta = $query->orderBy('created_at', 'desc')->paginate(10)->appends($request->all());

        return view('erapor.tahun_ajaran', compact('role', 'is_walikelas', 'ta_aktif', 'semua_ta'));
    }
    // Tampilkan Halaman Mata Pelajaran (Khusus Admin E-Rapor)
    public function dataMataPelajaran(Request $request)
    {
        $user = auth()->user();
        
        // Cek Role
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        
        $is_walikelas = false;
        if ($role == 'guru') {
            $is_walikelas = true;
        }

        // 🌟 PROTEKSI
        if ($role != 'admin') {
            return redirect('/e-rapor/dashboard')->with('error', 'Akses Ditolak! Halaman ini khusus Administrator.');
        }

      
       // 🌟 QUERY DATA MATA PELAJARAN
        $query = \App\Models\MataPelajaran::query();

        // Fitur Pencarian (Mendeteksi berbagai kemungkinan nama kolom)
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_pelajaran', 'like', '%' . $search . '%')
                  ->orWhere('nama_mapel', 'like', '%' . $search . '%')
                  ->orWhere('kode_pelajaran', 'like', '%' . $search . '%')
                  ->orWhere('kode_mapel', 'like', '%' . $search . '%')
                  ->orWhere('kode', 'like', '%' . $search . '%');
            });
        }

        $mapel = $query->orderBy('created_at', 'desc')->paginate(10)->appends($request->all());

        return view('erapor.mata_pelajaran', compact('role', 'is_walikelas', 'mapel'));
    }
    // Tampilkan Halaman Data Ekstrakurikuler
    public function dataEkstrakurikuler(Request $request)
    {
        $user = auth()->user();
        
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        $is_walikelas = ($role == 'guru');

        if ($role != 'admin') {
            return redirect('/e-rapor/dashboard')->with('error', 'Akses Ditolak!');
        }

        // 1. Ambil Data Guru untuk Dropdown Pembina di Modal Tambah
        // (Asumsi mengambil User yang rolenya mengandung kata 'Guru')
        $guru = \App\Models\User::where('role', 'like', '%Guru%')->orderBy('name', 'asc')->get();

        // 2. Ambil Data Ekstrakurikuler + Hitung Jumlah Anggotanya (Mapping Siswa)
        // (Gunakan withCount jika relasinya bernama 'siswas' di model Ekstrakurikuler)
        $query = \App\Models\Ekstrakurikuler::withCount('siswas')->with('pembina');

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_ekskul', 'like', '%' . $search . '%')
                  ->orWhere('nama_ekstrakurikuler', 'like', '%' . $search . '%');
            });
        }

        // Jika kamu punya relasi belongsToMany ke tabel Siswa, bisa pakai ->withCount('siswas')
        // $query->withCount('siswas'); 

        $ekskul = $query->orderBy('created_at', 'desc')->paginate(10)->appends($request->all());

        return view('erapor.ekstrakurikuler', compact('role', 'is_walikelas', 'ekskul', 'guru'));
    }
    // Proses Simpan Ekstrakurikuler Baru
    public function storeEkstrakurikuler(Request $request)
    {
        $user = auth()->user();
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');

        // 🌟 PROTEKSI: Hanya admin yang boleh menambah Ekskul
        if ($role != 'admin') {
            return redirect()->back()->with('error', 'Akses Ditolak! Hanya Admin yang dapat menambah data.');
        }

        // 1. Validasi Input
        $request->validate([
            'nama_ekskul' => 'required|string|max:255',
            'pembina_id'  => 'required|exists:users,id',
        ], [
            'nama_ekskul.required' => 'Nama Ekstrakurikuler wajib diisi.',
            'pembina_id.required'  => 'Guru Pembina wajib dipilih.',
        ]);

        // 2. Simpan ke Database
        \App\Models\Ekstrakurikuler::create([
            'nama_ekskul' => $request->nama_ekskul,
            'pembina_id'  => $request->pembina_id,
        ]);

        // 3. Kembalikan ke halaman sebelumnya dengan pesan sukses
        return redirect()->back()->with('success', 'Ekstrakurikuler ' . $request->nama_ekskul . ' berhasil ditambahkan!');
    }
    // Proses Edit Ekskul
    public function updateEkstrakurikuler(Request $request, $id)
    {
        $request->validate([
            'nama_ekskul' => 'required|string|max:255',
            'pembina_id'  => 'required|exists:users,id',
        ]);
        
        \App\Models\Ekstrakurikuler::findOrFail($id)->update([
            'nama_ekskul' => $request->nama_ekskul,
            'pembina_id'  => $request->pembina_id,
        ]);
        return redirect()->back()->with('success', 'Data Ekstrakurikuler berhasil diperbarui!');
    }

    // Proses Hapus Ekskul
    public function destroyEkstrakurikuler($id)
    {
        \App\Models\Ekstrakurikuler::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Data Ekstrakurikuler berhasil dihapus!');
    }

    // Tampilkan Halaman Mapping Anggota Siswa
    public function mappingEkstrakurikuler($id)
    {
        $user = auth()->user();
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        $is_walikelas = ($role == 'guru');

        if ($role != 'admin') return redirect('/e-rapor/dashboard')->with('error', 'Akses Ditolak!');

        $ekskul = \App\Models\Ekstrakurikuler::with('siswas')->findOrFail($id);
        
        // Ambil data siswa diurutkan per Kelas
        $siswas = \App\Models\Siswa::with('kelas')->orderBy('kelas_id')->orderBy('nama_lengkap')->get();

        // Ambil ID siswa yang sudah terdaftar di ekskul ini
        $anggota_ids = $ekskul->siswas->pluck('id')->toArray();

        return view('erapor.mapping_ekskul', compact('role', 'is_walikelas', 'ekskul', 'siswas', 'anggota_ids'));
    }

    // Simpan Data Mapping Siswa
    public function storeMappingEkstrakurikuler(Request $request, $id)
    {
        $ekskul = \App\Models\Ekstrakurikuler::findOrFail($id);
        
        // Fungsi sync() bawaan Laravel sangat sakti: akan otomatis menghapus yang tidak diceklis 
        // dan menambahkan yang diceklis tanpa khawatir duplikat data!
        $ekskul->siswas()->sync($request->siswa_ids ?? []);

        return redirect()->route('erapor.ekstrakurikuler')->with('success', 'Anggota Ekstrakurikuler ' . $ekskul->nama_ekskul . ' berhasil diperbarui!');
    }

    // Tampilkan Halaman Data Kelas (Khusus Admin E-Rapor)
    public function dataKelas(Request $request)
    {
        $user = auth()->user();
        
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        $is_walikelas = ($role == 'guru');

        if ($role != 'admin') {
            return redirect('/e-rapor/dashboard')->with('error', 'Akses Ditolak!');
        }

        // 1. CEK TAHUN AJARAN AKTIF DULU
        $ta_aktif = \App\Models\TahunAjaran::where('is_active', true)->first();

        $query = \App\Models\Kelas::query();

        // 2. 🌟 FILTER ANTI GANDA: Hanya ambil kelas di Tahun Ajaran Aktif
        if ($ta_aktif) {
            // Catatan: Jika kolom di databasemu bernama 'id_tahun_ajaran' atau lainnya, ubah tulisan 'tahun_ajaran_id' di bawah ini!
            $query->where('tahun_ajaran_id', $ta_aktif->id);
        }

        // Fitur Pencarian
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('nama_kelas', 'like', '%' . $search . '%');
        }

        $kelas = $query->orderBy('nama_kelas', 'asc')
                       ->paginate(10)
                       ->appends($request->all());

        return view('erapor.kelas', compact('role', 'is_walikelas', 'kelas'));
    }
    // Tampilkan Halaman Data Guru (Khusus Admin E-Rapor)
    public function dataGuru(Request $request)
    {
        $user = auth()->user();
        
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        $is_walikelas = ($role == 'guru');

        // 🌟 PROTEKSI
        if ($role != 'admin') {
            return redirect('/e-rapor/dashboard')->with('error', 'Akses Ditolak! Halaman ini khusus Administrator.');
        }

        // 🌟 QUERY DATA GURU DARI SI-MANDAKA
        // Asumsi menggunakan model Guru. 
        $query = \App\Models\Guru::query();

        // Fitur Pencarian Pintar (Mengecek berbagai kemungkinan nama kolom)
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_guru', 'like', '%' . $search . '%')
                  ->orWhere('nama', 'like', '%' . $search . '%')
                  ->orWhere('nama_lengkap', 'like', '%' . $search . '%')
                  ->orWhere('nip', 'like', '%' . $search . '%');
            });
        }

        // Urutkan berdasarkan nama secara A-Z
        // Menggunakan get() lalu dikoleksi agar bisa diurutkan secara aman jika nama kolom berbeda
        $guru = $query->paginate(10)->appends($request->all());

        return view('erapor.guru', compact('role', 'is_walikelas', 'guru'));
    }
    // Tampilkan Halaman Data Siswa (Khusus Admin E-Rapor)
    public function dataSiswa(Request $request)
    {
        $user = auth()->user();
        
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        $is_walikelas = ($role == 'guru');

        // 🌟 PROTEKSI
        if ($role != 'admin') {
            return redirect('/e-rapor/dashboard')->with('error', 'Akses Ditolak!');
        }

        // 🌟 1. CEK TAHUN AJARAN AKTIF DULU
        $ta_aktif = \App\Models\TahunAjaran::where('is_active', true)->first();

        // 🌟 2. AMBIL LIST KELAS (ANTI GANDA) UNTUK DROPDOWN
        $kelasQuery = \App\Models\Kelas::query();
        if ($ta_aktif) {
            // Memastikan dropdown HANYA berisi kelas dari Tahun Ajaran saat ini
            $kelasQuery->where('tahun_ajaran_id', $ta_aktif->id);
        }
        $listKelas = $kelasQuery->orderBy('nama_kelas', 'asc')->get();

        // 🌟 3. QUERY DATA SISWA DARI SI-MANDAKA
        $query = \App\Models\Siswa::with('kelas');

        // Fitur Pencarian (Nama / NIS / NISN)
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_lengkap', 'like', '%' . $search . '%')
                  ->orWhere('nama', 'like', '%' . $search . '%')
                  ->orWhere('nis', 'like', '%' . $search . '%')
                  ->orWhere('nisn', 'like', '%' . $search . '%');
            });
        }

        // Fitur Filter Berdasarkan Kelas
        if ($request->has('kelas_id') && $request->kelas_id != '') {
            $query->where('kelas_id', $request->kelas_id);
        }

        // Urutkan berdasarkan Kelas terlebih dahulu, baru Nama Siswa A-Z
        $siswa = $query->orderBy('kelas_id', 'asc')
                       ->orderBy('nama_lengkap', 'asc')
                       ->paginate(10)
                       ->appends($request->all());

        return view('erapor.siswa', compact('role', 'is_walikelas', 'siswa', 'listKelas'));
    }
    // Tampilkan Halaman Data Kehadiran (Khusus Admin E-Rapor)
    public function dataKehadiran(Request $request)
    {
        $user = auth()->user();
        
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        $is_walikelas = ($role == 'guru');

        if ($role != 'admin') {
            return redirect('/e-rapor/dashboard')->with('error', 'Akses Ditolak!');
        }

        $ta_aktif = \App\Models\TahunAjaran::where('is_active', true)->first();

        // 🌟 AMBIL DATA KELAS UNTUK DIREKAP
        $query = \App\Models\Kelas::withCount('siswas');
        if ($ta_aktif) {
            $query->where('tahun_ajaran_id', $ta_aktif->id);
        }

        if ($request->has('search') && $request->search != '') {
            $query->where('nama_kelas', 'like', '%' . $request->search . '%');
        }

        $kelas = $query->orderBy('nama_kelas', 'asc')->paginate(10)->appends($request->all());

        // Hitung Persentase Kehadiran Total Tiap Kelas
        foreach ($kelas as $k) {
            $totalHadir = \App\Models\Kehadiran::where('kelas_id', $k->id)->where('status', 'H')->count();
            $totalRecord = \App\Models\Kehadiran::where('kelas_id', $k->id)->count();
            
            $k->persentase = $totalRecord > 0 ? round(($totalHadir / $totalRecord) * 100, 1) : 0;
            $k->total_absen = $totalRecord;
        }

        return view('erapor.kehadiran', compact('role', 'is_walikelas', 'kelas', 'ta_aktif'));
    }

    // Fungsi Cetak Rekap PDF Bulanan (Versi E-Rapor)
    public function exportPdfKehadiran(Request $request, $kelas_id)
    {
        $user = auth()->user();
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [];
        if (!in_array('Admin', $roleArr)) {
            return abort(403, 'Akses Ditolak.');
        }

        $ta_aktif = \App\Models\TahunAjaran::where('is_active', true)->first();
        $kelas = \App\Models\Kelas::findOrFail($kelas_id);
        
        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');

        $siswas = \App\Models\Siswa::where('kelas_id', $kelas_id)->orderBy('nama_lengkap', 'asc')->get();
        $jumlahHari = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);

        foreach ($siswas as $siswa) {
            $absenBulanIni = \App\Models\Kehadiran::where('siswa_id', $siswa->id)
                ->whereMonth('tanggal', $bulan)
                ->whereYear('tanggal', $tahun)
                ->get()
                ->keyBy(function($item) {
                    return date('d', strtotime($item->tanggal));
                });

            $siswa->absen_harian = $absenBulanIni;
            $siswa->total_H = $absenBulanIni->where('status', 'H')->count();
            $siswa->total_S = $absenBulanIni->where('status', 'S')->count();
            $siswa->total_I = $absenBulanIni->where('status', 'I')->count();
            $siswa->total_A = $absenBulanIni->where('status', 'A')->count();
        }

        // Menggunakan view rekap-pdf bawaan Si-Mandaka yang sudah kamu buat sebelumnya
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('kehadiran.rekap-pdf', compact('kelas', 'siswas', 'bulan', 'tahun', 'jumlahHari', 'ta_aktif'))->setPaper('a4', 'landscape');
        
        $namaFile = 'Rekap_Absen_Kelas_'.$kelas->nama_kelas.'_'.$bulan.'_'.$tahun.'.pdf';
        
        // 🌟 JURUS PREVIEW: Tambahkan array ['Attachment' => false] di sini
        return $pdf->stream($namaFile, ['Attachment' => false]); 
    }
    // ====================================================================
    // 🌟 MODUL KO-KURIKULER (DIMENSI PROFIL PELAJAR PANCASILA)
    // ====================================================================

    public function dataDimensi(Request $request)
    {
        $user = auth()->user();
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        $is_walikelas = ($role == 'guru');

        if ($role != 'admin') return redirect('/e-rapor/dashboard')->with('error', 'Akses Ditolak!');

        $query = \App\Models\Dimensi::query();
        if ($request->has('search') && $request->search != '') {
            $query->where('nama_dimensi', 'like', '%' . $request->search . '%');
        }

        $dimensi = $query->orderBy('id', 'asc')->paginate(10)->appends($request->all());
        return view('erapor.dimensi', compact('role', 'is_walikelas', 'dimensi'));
    }

    public function storeDimensi(Request $request)
    {
        $request->validate(['nama_dimensi' => 'required|string|max:255']);
        \App\Models\Dimensi::create(['nama_dimensi' => $request->nama_dimensi]);
        return redirect()->back()->with('success', 'Dimensi Profil berhasil ditambahkan!');
    }

    public function updateDimensi(Request $request, $id)
    {
        $request->validate(['nama_dimensi' => 'required|string|max:255']);
        \App\Models\Dimensi::findOrFail($id)->update(['nama_dimensi' => $request->nama_dimensi]);
        return redirect()->back()->with('success', 'Dimensi Profil berhasil diperbarui!');
    }

    public function destroyDimensi($id)
    {
        \App\Models\Dimensi::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Dimensi Profil berhasil dihapus!');
    }
    // ====================================================================
    // 🌟 MODUL DATA KEGIATAN (KO-KURIKULER)
    // ====================================================================

    public function dataKegiatan(Request $request)
    {
        $user = auth()->user();
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        $is_walikelas = ($role == 'guru');

        if ($role != 'admin') return redirect('/e-rapor/dashboard')->with('error', 'Akses Ditolak!');

        $query = \App\Models\Kegiatan::query();
        
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('tema', 'like', '%' . $search . '%')
                  ->orWhere('nama_kegiatan', 'like', '%' . $search . '%')
                  ->orWhere('deskripsi', 'like', '%' . $search . '%');
            });
        }

        $kegiatan = $query->orderBy('created_at', 'desc')->paginate(10)->appends($request->all());
        
        return view('erapor.kegiatan', compact('role', 'is_walikelas', 'kegiatan'));
    }

    public function storeKegiatan(Request $request)
    {
        $request->validate([
            'tema' => 'required|string|max:255',
            'nama_kegiatan' => 'required|string|max:255',
            'deskripsi' => 'required|string',
        ]);

        \App\Models\Kegiatan::create($request->only(['tema', 'nama_kegiatan', 'deskripsi']));
        return redirect()->back()->with('success', 'Data Kegiatan berhasil ditambahkan!');
    }

    public function updateKegiatan(Request $request, $id)
    {
        $request->validate([
            'tema' => 'required|string|max:255',
            'nama_kegiatan' => 'required|string|max:255',
            'deskripsi' => 'required|string',
        ]);

        \App\Models\Kegiatan::findOrFail($id)->update($request->only(['tema', 'nama_kegiatan', 'deskripsi']));
        return redirect()->back()->with('success', 'Data Kegiatan berhasil diperbarui!');
    }

    public function destroyKegiatan($id)
    {
        \App\Models\Kegiatan::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Data Kegiatan berhasil dihapus!');
    }
    // ====================================================================
    // 🌟 MODUL KELOMPOK KOKURIKULER (P5)
    // ====================================================================

    public function dataKelompok(Request $request)
    {
        $user = auth()->user();
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        $is_walikelas = ($role == 'guru');

        if ($role != 'admin') return redirect('/e-rapor/dashboard')->with('error', 'Akses Ditolak!');

        $ta_aktif = \App\Models\TahunAjaran::where('is_active', true)->first();

        $query = \App\Models\KelompokKegiatan::with(['kelas', 'koordinator']);
        
        // Filter Tahun Ajaran Aktif
        if ($ta_aktif) {
            $query->where('tahun_ajaran_id', $ta_aktif->id);
        }

        // Fitur Pencarian
        if ($request->has('search') && $request->search != '') {
            $query->where('nama_kelompok', 'like', '%' . $request->search . '%');
        }

        // Fitur Filter Kelas & Guru
        if ($request->has('kelas_id') && $request->kelas_id != '') {
            $query->where('kelas_id', $request->kelas_id);
        }
        if ($request->has('guru_id') && $request->guru_id != '') {
            $query->where('guru_id', $request->guru_id);
        }

        $kelompok = $query->orderBy('created_at', 'desc')->paginate(10)->appends($request->all());
        
        // Data untuk Dropdown Modal Tambah & Filter
        $listKelas = \App\Models\Kelas::orderBy('nama_kelas', 'asc')->get();
        // Asumsi role guru ada di tabel users
        $listGuru = \App\Models\User::where('role', 'like', '%guru%')->orderBy('name', 'asc')->get();

        return view('erapor.kelompok', compact('role', 'is_walikelas', 'kelompok', 'listKelas', 'listGuru', 'ta_aktif'));
    }

    public function storeKelompok(Request $request)
    {
        $ta_aktif = \App\Models\TahunAjaran::where('is_active', true)->first();
        
        $request->validate([
            'nama_kelompok' => 'required|string|max:255',
            'kelas_id' => 'required',
            'guru_id' => 'required',
        ]);

        \App\Models\KelompokKegiatan::create([
            'nama_kelompok' => $request->nama_kelompok,
            'kelas_id' => $request->kelas_id,
            'guru_id' => $request->guru_id,
            'tahun_ajaran_id' => $ta_aktif ? $ta_aktif->id : null,
        ]);

        return redirect()->back()->with('success', 'Kelompok Kegiatan berhasil dibuat!');
    }

    public function updateKelompok(Request $request, $id)
    {
        $request->validate([
            'nama_kelompok' => 'required|string|max:255',
            'kelas_id' => 'required',
            'guru_id' => 'required',
        ]);

        \App\Models\KelompokKegiatan::findOrFail($id)->update([
            'nama_kelompok' => $request->nama_kelompok,
            'kelas_id' => $request->kelas_id,
            'guru_id' => $request->guru_id,
        ]);

        return redirect()->back()->with('success', 'Kelompok Kegiatan berhasil diperbarui!');
    }

    public function destroyKelompok($id)
    {
        \App\Models\KelompokKegiatan::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Kelompok Kegiatan berhasil dihapus!');
    }
    // ====================================================================
    // 🌟 KELOLA ANGGOTA KELOMPOK P5
    // ====================================================================
    public function anggotaKelompok($id)
    {
        $user = auth()->user();
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        $is_walikelas = ($role == 'guru');

        $kelompok = \App\Models\KelompokKegiatan::with(['kelas', 'koordinator', 'siswas'])->findOrFail($id);
        
        // Ambil ID siswa yang sudah masuk ke kelompok ini
        $anggota_ids = $kelompok->siswas->pluck('id')->toArray();

        $querySiswa = \App\Models\Siswa::with('kelas');
        
        // 🌟 JURUS ANTI-NYASAR: Tarik siswa berdasarkan "Nama Kelas", bukan ID Kelas.
        if ($kelompok->kelas) {
            $nama_kelas = $kelompok->kelas->nama_kelas;
            
            // Cari SEMUA ID kelas yang bernama "X P 1" di database
            $semua_id_kelas = \App\Models\Kelas::where('nama_kelas', $nama_kelas)->pluck('id');
            
            // Filter siswa yang ada di dalam kumpulan ID kelas tersebut
            $querySiswa->whereIn('kelas_id', $semua_id_kelas);
        }

        // Singkirkan siswa yang sudah jadi anggota di kelompok ini
        if (count($anggota_ids) > 0) {
            $querySiswa->whereNotIn('id', $anggota_ids);
        }

        // Tarik datanya, lalu urutkan menggunakan PHP (Sangat aman dari error SQL)
        $siswaTersedia = $querySiswa->get()->sortBy(function($siswa) {
            return strtolower($siswa->nama_lengkap ?? $siswa->nama ?? '');
        });

        return view('erapor.anggota_kelompok', compact('role', 'is_walikelas', 'kelompok', 'siswaTersedia'));
    }

    public function storeAnggotaKelompok(Request $request, $id)
    {
        $kelompok = \App\Models\KelompokKegiatan::findOrFail($id);
        // syncWithoutDetaching agar data yang sudah ada tidak terhapus saat menambah baru
        if($request->has('siswa_ids')) {
            $kelompok->siswas()->syncWithoutDetaching($request->siswa_ids);
        }
        return redirect()->back()->with('success', 'Anggota berhasil ditambahkan!');
    }

    public function destroyAnggotaKelompok($id, $siswa_id)
    {
        $kelompok = \App\Models\KelompokKegiatan::findOrFail($id);
        $kelompok->siswas()->detach($siswa_id); // Lepaskan relasinya
        return redirect()->back()->with('success', 'Siswa berhasil dihapus dari kelompok!');
    }


    // ====================================================================
    // 🌟 KELOLA KEGIATAN KELOMPOK P5
    // ====================================================================
    public function kegiatanKelompok($id)
    {
        // 🌟 PERBAIKAN: Definisikan Role agar Sidebar tidak hilang
        $user = auth()->user();
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        $is_walikelas = ($role == 'guru');

        $kelompok = \App\Models\KelompokKegiatan::with(['kelas', 'koordinator', 'kegiatans'])->findOrFail($id);
        
        $kegiatan_ids = $kelompok->kegiatans->pluck('id')->toArray();

        // Ambil semua kegiatan P5 yang BELUM ditambahkan ke kelompok ini
        $kegiatanTersedia = \App\Models\Kegiatan::whereNotIn('id', $kegiatan_ids)
                            ->orderBy('created_at', 'desc')
                            ->get();

        // 🌟 PERBAIKAN: Sisipkan compact('role', 'is_walikelas')
        return view('erapor.kegiatan_kelompok', compact('role', 'is_walikelas', 'kelompok', 'kegiatanTersedia'));
    }

    public function storeKegiatanKelompok(Request $request, $id)
    {
        $kelompok = \App\Models\KelompokKegiatan::findOrFail($id);
        if($request->has('kegiatan_ids')) {
            $kelompok->kegiatans()->syncWithoutDetaching($request->kegiatan_ids);
        }
        return redirect()->back()->with('success', 'Kegiatan P5 berhasil ditambahkan ke kelompok!');
    }

    public function destroyKegiatanKelompok($id, $kegiatan_id)
    {
        $kelompok = \App\Models\KelompokKegiatan::findOrFail($id);
        $kelompok->kegiatans()->detach($kegiatan_id);
        return redirect()->back()->with('success', 'Kegiatan berhasil dihapus dari kelompok!');
    }
    // ====================================================================
    // 🌟 MODUL LEGER NILAI AKADEMIK
    // ====================================================================

    public function legerNilai(Request $request)
    {
        $user = auth()->user();
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        $is_walikelas = ($role == 'guru');

        if ($role != 'admin') return redirect('/e-rapor/dashboard')->with('error', 'Akses Ditolak!');

        $ta_aktif = \App\Models\TahunAjaran::where('is_active', true)->first();

        // Mengambil data kelas, guru walikelas, dan menghitung jumlah siswa di dalamnya
        $query = \App\Models\Kelas::with('walikelas')->withCount('siswas');
        
        if ($ta_aktif) {
            $query->where('tahun_ajaran_id', $ta_aktif->id);
        }

        if ($request->has('search') && $request->search != '') {
            $query->where('nama_kelas', 'like', '%' . $request->search . '%');
        }

        if ($request->has('tingkat') && $request->tingkat != '') {
            $query->where('tingkat', $request->tingkat); // Asumsi ada kolom 'tingkat' di tabel kelas
        }

        $kelas = $query->orderBy('nama_kelas', 'asc')->paginate(10)->appends($request->all());

        return view('erapor.leger', compact('role', 'is_walikelas', 'kelas', 'ta_aktif'));
    }
public function detailLeger($kelas_id)
    {
        $user = auth()->user();
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        $is_walikelas = ($role == 'guru');

        $kelas = \App\Models\Kelas::with('walikelas')->findOrFail($kelas_id);
        $mapels = \App\Models\MataPelajaran::orderBy('nama_mapel', 'asc')->get(); 
        $siswas = \App\Models\Siswa::where('kelas_id', $kelas_id)->orderBy('nama_lengkap', 'asc')->get();

        $kumpulanTotalNilai = [];

        foreach ($siswas as $siswa) {
            $totalNilai = 0;
            $jumlahMapel = $mapels->count() > 0 ? $mapels->count() : 1;
            
            // 🌟 PERBAIKAN: Gunakan variabel sementara (Temporary Array)
            $temp_nilai = []; 
            
            foreach ($mapels as $mapel) {
                $nilai_dummy = rand(75, 95); 
                $temp_nilai[$mapel->id] = $nilai_dummy; // Masukkan ke variabel sementara
                $totalNilai += $nilai_dummy;
            }

            // Setelah selesai, baru oper bulat-bulat ke objek siswa
            $siswa->nilai_mapel = $temp_nilai;
            $siswa->total_nilai = $totalNilai;
            $siswa->rata_rata = round($totalNilai / $jumlahMapel, 1);
            $kumpulanTotalNilai[$siswa->id] = $totalNilai;
        }

        arsort($kumpulanTotalNilai); 
        $rank = 1; $prevScore = null; $actualRank = 1;
        
        foreach ($kumpulanTotalNilai as $siswa_id => $score) {
            if ($prevScore !== null && $prevScore != $score) {
                $actualRank = $rank;
            }
            $siswaTarget = $siswas->firstWhere('id', $siswa_id);
            if ($siswaTarget) {
                $siswaTarget->ranking = $actualRank;
            }
            $prevScore = $score;
            $rank++;
        }

        return view('erapor.leger_detail', compact('role', 'is_walikelas', 'kelas', 'siswas', 'mapels'));
    }

    // Fungsi Export PDF
    public function exportLegerPdf($kelas_id)
    {
        $kelas = \App\Models\Kelas::with('walikelas')->findOrFail($kelas_id);
        $mapels = \App\Models\MataPelajaran::orderBy('nama_mapel', 'asc')->get();
        $siswas = \App\Models\Siswa::where('kelas_id', $kelas_id)->orderBy('nama_lengkap', 'asc')->get();

        $kumpulanTotalNilai = [];
        foreach ($siswas as $siswa) {
            $totalNilai = 0;
            $jumlahMapel = $mapels->count() > 0 ? $mapels->count() : 1;
            
            // 🌟 PERBAIKAN DI SINI JUGA
            $temp_nilai = []; 
            
            foreach ($mapels as $mapel) {
                $nilai_dummy = rand(75, 95); 
                $temp_nilai[$mapel->id] = $nilai_dummy;
                $totalNilai += $nilai_dummy;
            }
            
            $siswa->nilai_mapel = $temp_nilai;
            $siswa->total_nilai = $totalNilai;
            $siswa->rata_rata = round($totalNilai / $jumlahMapel, 1);
            $kumpulanTotalNilai[$siswa->id] = $totalNilai;
        }

        arsort($kumpulanTotalNilai);
        $rank = 1; $prevScore = null; $actualRank = 1;
        foreach ($kumpulanTotalNilai as $siswa_id => $score) {
            if ($prevScore !== null && $prevScore != $score) $actualRank = $rank;
            $siswaTarget = $siswas->firstWhere('id', $siswa_id);
            if ($siswaTarget) $siswaTarget->ranking = $actualRank;
            $prevScore = $score; $rank++;
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('erapor.leger_pdf', compact('kelas', 'siswas', 'mapels'))->setPaper('legal', 'landscape');
        $namaFile = 'LEGER_NILAI_' . strtoupper($kelas->nama_kelas) . '.pdf';
        return $pdf->stream($namaFile, ['Attachment' => false]); 
    }

    // Fungsi Export Excel
    public function exportLegerExcel($kelas_id)
    {
        $kelas = \App\Models\Kelas::with('walikelas')->findOrFail($kelas_id);
        $mapels = \App\Models\MataPelajaran::orderBy('nama_mapel', 'asc')->get();
        $siswas = \App\Models\Siswa::where('kelas_id', $kelas_id)->orderBy('nama_lengkap', 'asc')->get();

        $kumpulanTotalNilai = [];
        foreach ($siswas as $siswa) {
            $totalNilai = 0;
            $jumlahMapel = $mapels->count() > 0 ? $mapels->count() : 1;
            
            // 🌟 PERBAIKAN DI SINI JUGA
            $temp_nilai = []; 
            
            foreach ($mapels as $mapel) {
                $nilai_dummy = rand(75, 95); 
                $temp_nilai[$mapel->id] = $nilai_dummy;
                $totalNilai += $nilai_dummy;
            }
            
            $siswa->nilai_mapel = $temp_nilai;
            $siswa->total_nilai = $totalNilai;
            $siswa->rata_rata = round($totalNilai / $jumlahMapel, 1);
            $kumpulanTotalNilai[$siswa->id] = $totalNilai;
        }

        arsort($kumpulanTotalNilai);
        $rank = 1; $prevScore = null; $actualRank = 1;
        foreach ($kumpulanTotalNilai as $siswa_id => $score) {
            if ($prevScore !== null && $prevScore != $score) $actualRank = $rank;
            $siswaTarget = $siswas->firstWhere('id', $siswa_id);
            if ($siswaTarget) $siswaTarget->ranking = $actualRank;
            $prevScore = $score; $rank++;
        }

        $namaFile = 'LEGER_NILAI_' . strtoupper($kelas->nama_kelas) . '.xlsx';
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\LegerExport($kelas, $siswas, $mapels), $namaFile);
    }
    // ====================================================================
    // 🌟 MODUL CETAK RAPOR
    // ====================================================================

    public function cetakRapor(Request $request)
    {
        $user = auth()->user();
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        $is_walikelas = ($role == 'guru');

        if ($role != 'admin' && !$is_walikelas) return redirect('/e-rapor/dashboard')->with('error', 'Akses Ditolak!');

        $ta_aktif = \App\Models\TahunAjaran::where('is_active', true)->first();

        $query = \App\Models\Kelas::with('walikelas')->withCount('siswas');
        
        if ($ta_aktif) {
            $query->where('tahun_ajaran_id', $ta_aktif->id);
        }

        if ($request->has('search') && $request->search != '') {
            $query->where('nama_kelas', 'like', '%' . $request->search . '%');
        }

        $kelas = $query->orderBy('nama_kelas', 'asc')->paginate(10)->appends($request->all());

        return view('erapor.cetakrapor', compact('role', 'is_walikelas', 'kelas', 'ta_aktif'));
    }

    public function detailCetakRapor($kelas_id)
    {
        $user = auth()->user();
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        $is_walikelas = ($role == 'guru');

        $kelas = \App\Models\Kelas::with('walikelas')->findOrFail($kelas_id);
        $ta_aktif = \App\Models\TahunAjaran::where('is_active', true)->first();
        $siswas = \App\Models\Siswa::where('kelas_id', $kelas_id)->orderBy('nama_lengkap', 'asc')->get();

        return view('erapor.cetakrapor_detail', compact('role', 'is_walikelas', 'kelas', 'siswas', 'ta_aktif'));
    }
    // ====================================================================
    // 🌟 LOGIKA GENERATE PDF RAPOR
    // ====================================================================

    public function pdfKelengkapan(Request $request, $siswa_id)
    {
        $siswa = \App\Models\Siswa::with('kelas')->findOrFail($siswa_id);
        $jenis_kertas = $request->query('kertas', 'F4');
        
        // Data Sekolah Dummy (Bisa diganti jika sudah ada tabel Profil Sekolah)
        $sekolah = [
            'nama' => 'SMK MAARIF CICALENGKA',
            'npsn' => '20234567',
            'nss' => '203040807',
            'alamat' => 'Jl. Raya Cicalengka No. 17',
            'kodepos' => '40395',
            'telepon' => '081234567890',
            'desa' => 'Cicalengka',
            'kecamatan' => 'Cicalengka',
            'kabupaten' => 'Bandung',
            'provinsi' => 'Jawa Barat',
            'website' => 'smkmaarifcicalengka33.sch.id',
            'email' => 'info@smkmaarifcicalengka33.sch.id'
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('erapor.pdf_kelengkapan', compact('siswa', 'sekolah'));
        
        // Seting Ukuran Kertas (F4/Folio vs A4)
        if ($jenis_kertas == 'F4') {
            $pdf->setPaper([0, 0, 612.00, 936.00], 'portrait'); // Ukuran Folio dalam pixel
        } else {
            $pdf->setPaper('a4', 'portrait');
        }

        $namaFile = 'KELENGKAPAN_RAPOR_' . strtoupper(str_replace(' ', '_', $siswa->nama_lengkap ?? $siswa->nama)) . '.pdf';
        return $pdf->stream($namaFile, ['Attachment' => false]);
    }

    public function pdfSemester(Request $request, $siswa_id)
    {
        $siswa = \App\Models\Siswa::with(['kelas.walikelas'])->findOrFail($siswa_id);
        $ta_aktif = \App\Models\TahunAjaran::where('is_active', true)->first();
        $jenis_kertas = $request->query('kertas', 'F4');
        
        // Ambil Data Mata Pelajaran & Nilai Akademik
        $mapels = \App\Models\MataPelajaran::orderBy('nama_mapel', 'asc')->get();
        
        // 🌟 PERBAIKAN: Gunakan Temporary Array agar Eloquent tidak marah
        $temp_nilai = [];
        foreach ($mapels as $mapel) {
            // TODO: Nanti diganti query ke tabel nilai sungguhan
            $temp_nilai[$mapel->id] = rand(80, 95); 
        }
        // Masukkan bulat-bulat ke objek siswa
        $siswa->nilai_mapel = $temp_nilai;

        // Ambil Data Kelompok P5 untuk Siswa Ini
        $kelompok = \App\Models\KelompokKegiatan::whereHas('siswas', function($q) use($siswa_id) {
            $q->where('siswa_id', $siswa_id);
        })->with('kegiatans')->first();

        // Data Sekolah
        $sekolah = [
            'nama' => 'SMK MAARIF CICALENGKA', 
            'alamat' => 'Jl. Raya Cicalengka No. 17'
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('erapor.pdf_semester', compact('siswa', 'ta_aktif', 'mapels', 'kelompok', 'sekolah'));
        
        // Seting Kertas
        if ($jenis_kertas == 'F4') {
            $pdf->setPaper([0, 0, 612.00, 936.00], 'portrait');
        } else {
            $pdf->setPaper('a4', 'portrait');
        }

        $namaFile = 'RAPOR_SEMESTER_' . strtoupper(str_replace(' ', '_', $siswa->nama_lengkap ?? $siswa->nama)) . '.pdf';
        return $pdf->stream($namaFile, ['Attachment' => false]);
    }
}