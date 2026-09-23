<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\TahunAjaran;
use Illuminate\Support\Facades\DB; // Tambahkan ini agar DB::table bisa jalan

class EraporController extends Controller
{
    // ====================================================================
    // 🌟 FUNGSI RAHASIA: DETEKSI WALI KELAS OTOMATIS (SMART CHECK)
    // ====================================================================
    private function cekWaliKelas($user)
    {
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        
        // Jika bukan guru, pasti bukan wali kelas
        if ($role != 'guru') return false;

        // Ambil nama user yang sedang login dari tabel users
        $nama_user = $user->nama_lengkap ?? $user->name ?? '';

        if (!empty($nama_user)) {
            // 🌟 JEMBATAN PINTAR: Cari data guru berdasarkan 'nama_lengkap'
            $guru = \Illuminate\Support\Facades\DB::table('gurus')
                        ->where('nama_lengkap', $nama_user)
                        ->first();

            // Jika guru ditemukan, ambil ID Gurunya (misal: 14), lalu cek ke tabel kelas
            if ($guru) {
                return \App\Models\Kelas::where('wali_kelas_id', $guru->id)->exists();
            }
        }

        return false;
    }
    // ====================================================================

    // 1. Tampilkan Halaman Login
    public function showLogin()
    {
        $tahun_ajaran = TahunAjaran::all(); 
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
            $is_allowed = false;

            if (is_array($role_pengguna)) {
                $role_kecil = array_map('strtolower', $role_pengguna);
                if (in_array('guru', $role_kecil) || in_array('admin', $role_kecil)) {
                    $is_allowed = true;
                }
            } else {
                if (strtolower($role_pengguna) == 'guru' || strtolower($role_pengguna) == 'admin') {
                    $is_allowed = true;
                }
            }

            if ($is_allowed) {
                $request->session()->regenerate();
                return redirect()->intended('/e-rapor/dashboard');
            } else {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return back()->with('error', 'Akses Ditolak! Portal E-Rapor hanya untuk Guru dan Admin.');
            }
        }

        return back()->with('error', 'Email/Username atau Password salah!');
    }

   // 3. Tampilkan Dashboard E-Rapor
    public function dashboard()
    {
        $user = auth()->user();
        
        $role_raw = is_array($user->role) ? $user->role[0] : $user->role;
        $role = strtolower($role_raw);
        $is_walikelas = method_exists($this, 'cekWaliKelas') ? $this->cekWaliKelas($user) : false; 

        // 🌟 FITUR BARU: WIDGET PROGRES & RANKING (SEMUA KELAS - SUPER CEPAT)
        $data_ranking_kelas = [];

        if ($role == 'guru' || $role == 'admin') {
            $nama_user = $user->nama_lengkap ?? $user->name ?? '';
            $guru = \Illuminate\Support\Facades\DB::table('gurus')->where('nama_lengkap', $nama_user)->first();
            $guru_id_asli = $guru ? $guru->id : $user->id;

            // 1. Ambil Semua Kelas & Siswa
            // 1. Ambil Semua Kelas & Siswa (Tanpa order by tingkat)
            $semua_kelas = \App\Models\Kelas::orderBy('nama_kelas', 'asc')->get();
            $semua_siswa = \Illuminate\Support\Facades\DB::table('siswas')->get()->groupBy('kelas_id');
            
            // 2. QUERY OPTIMASI: Ambil total nilai seluruh siswa se-sekolah dalam 1 tarikan (Mencegah Lemot)
            $semua_nilai = \Illuminate\Support\Facades\DB::table('penilaian_akhirs')
                ->select('siswa_id', \Illuminate\Support\Facades\DB::raw('SUM(nilai_akhir) as total_nilai'))
                ->where('nilai_akhir', '>', 0)
                ->groupBy('siswa_id')
                ->get()
                ->keyBy('siswa_id');

            foreach ($semua_kelas as $kelas) {
                // Tandai mana yang kelas perwaliannya sendiri
                $is_my_class = ($kelas->wali_kelas_id == $guru_id_asli || $kelas->wali_kelas_id == $user->id);
                
                $siswas = $semua_siswa->get($kelas->id, collect([]));
                $jumlah_sudah_dinilai = 0;
                $siswa_ranking = [];

                foreach ($siswas as $siswa) {
                    // Ambil nilai dari hasil tarikan super cepat
                    $nilai_siswa = $semua_nilai->get($siswa->id);
                    $total_nilai = $nilai_siswa ? $nilai_siswa->total_nilai : 0;

                    if ($total_nilai > 0) {
                        $jumlah_sudah_dinilai++;
                    }

                    $siswa->total_nilai = $total_nilai;
                    $siswa_ranking[] = $siswa;
                }

                // Urutkan Ranking
                $siswa_ranking = collect($siswa_ranking)->sortByDesc('total_nilai')->values();
                foreach ($siswa_ranking as $index => $s) {
                    $s->ranking = $index + 1;
                }

                $data_ranking_kelas[] = (object) [
                    'kelas' => $kelas,
                    'is_my_class' => $is_my_class,
                    'total_siswa' => count($siswas),
                    'jumlah_sudah_dinilai' => $jumlah_sudah_dinilai,
                    'ranking' => $siswa_ranking
                ];
            }

            // Urutkan Array: Kelas Perwalian Sendiri ditaruh Paling Atas (Bintang 1)
            $data_ranking_kelas = collect($data_ranking_kelas)->sortByDesc('is_my_class')->values()->all();
        }

        return view('erapor.dashboard', compact('role', 'is_walikelas', 'data_ranking_kelas'));
    }

    // 4. Proses Keluar (Logout) Khusus E-Rapor
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/e-rapor/login');
    }
    
    // Tampilkan Halaman Data Pengguna
    public function dataPengguna(Request $request)
    {
        $user = auth()->user();
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        $is_walikelas = $this->cekWaliKelas($user);

        if ($role != 'admin') {
            return redirect('/e-rapor/dashboard')->with('error', 'Akses Ditolak! Halaman ini khusus Administrator.');
        }

        $query = \App\Models\User::query();

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        if ($request->has('role_filter') && $request->role_filter != '' && $request->role_filter != 'Semua') {
            $query->where('role', 'like', '%' . $request->role_filter . '%');
        }

        if ($request->has('sort')) {
            if ($request->sort == 'az') {
                $query->orderBy('name', 'asc');
            } elseif ($request->sort == 'za') {
                $query->orderBy('name', 'desc');
            } elseif ($request->sort == 'terlama') {
                $query->orderBy('created_at', 'asc');
            } else {
                $query->orderBy('created_at', 'desc'); 
            }
        } else {
            $query->orderBy('created_at', 'desc'); 
        }

        $pengguna = $query->paginate(10)->appends($request->all());

        return view('erapor.pengguna', compact('role', 'is_walikelas', 'pengguna'));
    }

    // Tampilkan Halaman Tahun Ajaran
    public function dataTahunAjaran(Request $request)
    {
        $user = auth()->user();
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        $is_walikelas = $this->cekWaliKelas($user);

        if ($role != 'admin') {
            return redirect('/e-rapor/dashboard')->with('error', 'Akses Ditolak! Halaman ini khusus Administrator.');
        }

        $ta_aktif = \App\Models\TahunAjaran::where('is_active', true)->first();
        $query = \App\Models\TahunAjaran::query();

        if ($request->has('search') && $request->search != '') {
            $query->where('tahun', 'like', '%' . $request->search . '%')
                  ->orWhere('semester', 'like', '%' . $request->search . '%');
        }

        $semua_ta = $query->orderBy('created_at', 'desc')->paginate(10)->appends($request->all());

        return view('erapor.tahun_ajaran', compact('role', 'is_walikelas', 'ta_aktif', 'semua_ta'));
    }

    // Tampilkan Halaman Mata Pelajaran
    public function dataMataPelajaran(Request $request)
    {
        $user = auth()->user();
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        $is_walikelas = $this->cekWaliKelas($user);

        if ($role != 'admin' && $role != 'guru') {
            return redirect('/e-rapor/dashboard')->with('error', 'Akses Ditolak!');
        }

        $query = \App\Models\MataPelajaran::with(['kelas']);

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

        $mapel = $query->orderBy('nama_mapel', 'asc')->paginate(10)->appends($request->all());

        $listGuru = \App\Models\User::where('role', 'like', '%guru%')->get();
        $guruDict = $listGuru->mapWithKeys(function ($item) {
            return [$item->id => $item->nama_lengkap ?? $item->name ?? $item->nama_guru];
        })->toArray();

        return view('erapor.mata_pelajaran', compact('role', 'is_walikelas', 'mapel', 'guruDict'));
    }

   // Tampilkan Halaman Data Ekstrakurikuler (ADMIN)
    public function dataEkstrakurikuler(Request $request)
    {
        $user = auth()->user();
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        $is_walikelas = method_exists($this, 'cekWaliKelas') ? $this->cekWaliKelas($user) : false;

        if ($role != 'admin') return redirect('/e-rapor/dashboard')->with('error', 'Akses Ditolak!');

        $guru = \App\Models\User::where('role', 'like', '%Guru%')->orderBy('name', 'asc')->get();
        $query = \App\Models\Ekstrakurikuler::with('pembina');

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_ekskul', 'like', '%' . $search . '%')
                  ->orWhere('nama_ekstrakurikuler', 'like', '%' . $search . '%');
            });
        }

        $ekskul = $query->orderBy('created_at', 'desc')->paginate(10)->appends($request->all());

        // 🌟 SINKRONISASI ADMIN: Hitung jumlah anggota dari tabel aslinya
        foreach($ekskul as $e) {
            $e->siswas_count = \App\Models\EkstrakurikulerAnggota::where('ekstrakurikuler_id', $e->id)->count();
        }

        return view('erapor.ekstrakurikuler', compact('role', 'is_walikelas', 'ekskul', 'guru'));
    }

    
    public function storeEkstrakurikuler(Request $request)
    {
        $user = auth()->user();
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');

        if ($role != 'admin') {
            return redirect()->back()->with('error', 'Akses Ditolak! Hanya Admin yang dapat menambah data.');
        }

        $request->validate([
            'nama_ekskul' => 'required|string|max:255',
            'pembina_id'  => 'required|exists:users,id',
        ]);

        \App\Models\Ekstrakurikuler::create([
            'nama_ekskul' => $request->nama_ekskul,
            'pembina_id'  => $request->pembina_id,
        ]);

        return redirect()->back()->with('success', 'Ekstrakurikuler ' . $request->nama_ekskul . ' berhasil ditambahkan!');
    }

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

    public function destroyEkstrakurikuler($id)
    {
        \App\Models\Ekstrakurikuler::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Data Ekstrakurikuler berhasil dihapus!');
    }

   public function mappingEkstrakurikuler($id)
    {
        $user = auth()->user();
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        $is_walikelas = method_exists($this, 'cekWaliKelas') ? $this->cekWaliKelas($user) : false;

        if ($role != 'admin') return redirect('/e-rapor/dashboard')->with('error', 'Akses Ditolak!');

        $ekskul = \App\Models\Ekstrakurikuler::findOrFail($id);
        $siswas = \App\Models\Siswa::with('kelas')->orderBy('kelas_id')->orderBy('nama_lengkap')->get();
        
        // 🌟 SINKRONISASI ADMIN: Tarik anggota dari EkstrakurikulerAnggota
        $anggota_ids = \App\Models\EkstrakurikulerAnggota::where('ekstrakurikuler_id', $id)->pluck('siswa_id')->toArray();

        return view('erapor.mapping_ekskul', compact('role', 'is_walikelas', 'ekskul', 'siswas', 'anggota_ids'));
    }

    public function storeMappingEkstrakurikuler(Request $request, $id)
    {
        $ekskul = \App\Models\Ekstrakurikuler::findOrFail($id);
        $siswa_ids = $request->siswa_ids ?? [];

        // 🌟 SINKRONISASI ADMIN: Hapus yang dicopot Admin (TANPA mereset Predikat/Deskripsi siswa yang masih dicentang)
        \App\Models\EkstrakurikulerAnggota::where('ekstrakurikuler_id', $id)
            ->whereNotIn('siswa_id', $siswa_ids)
            ->delete();

        // 🌟 Insert siswa baru yang ditambahkan Admin
        foreach ($siswa_ids as $sid) {
            \App\Models\EkstrakurikulerAnggota::firstOrCreate([
                'ekstrakurikuler_id' => $id,
                'siswa_id' => $sid
            ]);
        }

        return redirect()->route('erapor.ekstrakurikuler')->with('success', 'Anggota Ekstrakurikuler ' . $ekskul->nama_ekskul . ' berhasil disinkronkan!');
    }

    public function dataKelas(Request $request)
    {
        $user = auth()->user();
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        $is_walikelas = $this->cekWaliKelas($user);

        if ($role != 'admin') return redirect('/e-rapor/dashboard')->with('error', 'Akses Ditolak!');

        $ta_aktif = \App\Models\TahunAjaran::where('is_active', true)->first();
        $query = \App\Models\Kelas::query();

        if ($ta_aktif) {
            $query->where('tahun_ajaran_id', $ta_aktif->id);
        }

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('nama_kelas', 'like', '%' . $search . '%');
        }

        $kelas = $query->orderBy('nama_kelas', 'asc')->paginate(10)->appends($request->all());

        return view('erapor.kelas', compact('role', 'is_walikelas', 'kelas'));
    }

    public function dataGuru(Request $request)
    {
        $user = auth()->user();
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        $is_walikelas = $this->cekWaliKelas($user);

        if ($role != 'admin') {
            return redirect('/e-rapor/dashboard')->with('error', 'Akses Ditolak! Halaman ini khusus Administrator.');
        }

        $query = \App\Models\Guru::query();

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_guru', 'like', '%' . $search . '%')
                  ->orWhere('nama', 'like', '%' . $search . '%')
                  ->orWhere('nama_lengkap', 'like', '%' . $search . '%')
                  ->orWhere('nip', 'like', '%' . $search . '%');
            });
        }

        $guru = $query->paginate(10)->appends($request->all());

        return view('erapor.guru', compact('role', 'is_walikelas', 'guru'));
    }

    public function dataSiswa(Request $request)
    {
        $user = auth()->user();
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        $is_walikelas = $this->cekWaliKelas($user);

        if ($role != 'admin') return redirect('/e-rapor/dashboard')->with('error', 'Akses Ditolak!');

        $ta_aktif = \App\Models\TahunAjaran::where('is_active', true)->first();

        $kelasQuery = \App\Models\Kelas::query();
        if ($ta_aktif) {
            $kelasQuery->where('tahun_ajaran_id', $ta_aktif->id);
        }
        $listKelas = $kelasQuery->orderBy('nama_kelas', 'asc')->get();

        $query = \App\Models\Siswa::with('kelas');

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_lengkap', 'like', '%' . $search . '%')
                  ->orWhere('nama', 'like', '%' . $search . '%')
                  ->orWhere('nis', 'like', '%' . $search . '%')
                  ->orWhere('nisn', 'like', '%' . $search . '%');
            });
        }

        if ($request->has('kelas_id') && $request->kelas_id != '') {
            $query->where('kelas_id', $request->kelas_id);
        }

        $siswa = $query->orderBy('kelas_id', 'asc')
                       ->orderBy('nama_lengkap', 'asc')
                       ->paginate(10)
                       ->appends($request->all());

        return view('erapor.siswa', compact('role', 'is_walikelas', 'siswa', 'listKelas'));
    }

    public function dataKehadiran(Request $request)
    {
        $user = auth()->user();
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        $is_walikelas = $this->cekWaliKelas($user);

        if ($role != 'admin') return redirect('/e-rapor/dashboard')->with('error', 'Akses Ditolak!');

        $ta_aktif = \App\Models\TahunAjaran::where('is_active', true)->first();

        $query = \App\Models\Kelas::withCount('siswas');
        if ($ta_aktif) {
            $query->where('tahun_ajaran_id', $ta_aktif->id);
        }

        if ($request->has('search') && $request->search != '') {
            $query->where('nama_kelas', 'like', '%' . $request->search . '%');
        }

        $kelas = $query->orderBy('nama_kelas', 'asc')->paginate(10)->appends($request->all());

        foreach ($kelas as $k) {
            $totalHadir = \App\Models\Kehadiran::where('kelas_id', $k->id)->where('status', 'H')->count();
            $totalRecord = \App\Models\Kehadiran::where('kelas_id', $k->id)->count();
            
            $k->persentase = $totalRecord > 0 ? round(($totalHadir / $totalRecord) * 100, 1) : 0;
            $k->total_absen = $totalRecord;
        }

        return view('erapor.kehadiran', compact('role', 'is_walikelas', 'kelas', 'ta_aktif'));
    }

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

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('kehadiran.rekap-pdf', compact('kelas', 'siswas', 'bulan', 'tahun', 'jumlahHari', 'ta_aktif'))->setPaper('a4', 'landscape');
        $namaFile = 'Rekap_Absen_Kelas_'.$kelas->nama_kelas.'_'.$bulan.'_'.$tahun.'.pdf';
        
        return $pdf->stream($namaFile, ['Attachment' => false]); 
    }

    public function dataDimensi(Request $request)
    {
        $user = auth()->user();
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        $is_walikelas = $this->cekWaliKelas($user);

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

    public function dataKegiatan(Request $request)
    {
        $user = auth()->user();
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        $is_walikelas = $this->cekWaliKelas($user);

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

    public function dataKelompok(Request $request)
    {
        $user = auth()->user();
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        $is_walikelas = $this->cekWaliKelas($user);

        if ($role != 'admin') return redirect('/e-rapor/dashboard')->with('error', 'Akses Ditolak!');

        $ta_aktif = \App\Models\TahunAjaran::where('is_active', true)->first();

        $query = \App\Models\KelompokKegiatan::with(['kelas', 'koordinator']);
        
        if ($ta_aktif) {
            $query->where('tahun_ajaran_id', $ta_aktif->id);
        }

        if ($request->has('search') && $request->search != '') {
            $query->where('nama_kelompok', 'like', '%' . $request->search . '%');
        }

        if ($request->has('kelas_id') && $request->kelas_id != '') {
            $query->where('kelas_id', $request->kelas_id);
        }
        if ($request->has('guru_id') && $request->guru_id != '') {
            $query->where('guru_id', $request->guru_id);
        }

        $kelompok = $query->orderBy('created_at', 'desc')->paginate(10)->appends($request->all());
        
        $listKelas = \App\Models\Kelas::orderBy('nama_kelas', 'asc')->get();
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

    public function anggotaKelompok($id)
    {
        $user = auth()->user();
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        $is_walikelas = $this->cekWaliKelas($user);

        $kelompok = \App\Models\KelompokKegiatan::with(['kelas', 'koordinator', 'siswas'])->findOrFail($id);
        
        $anggota_ids = $kelompok->siswas->pluck('id')->toArray();

        $querySiswa = \App\Models\Siswa::with('kelas');
        
        if ($kelompok->kelas) {
            $nama_kelas = $kelompok->kelas->nama_kelas;
            $semua_id_kelas = \App\Models\Kelas::where('nama_kelas', $nama_kelas)->pluck('id');
            $querySiswa->whereIn('kelas_id', $semua_id_kelas);
        }

        if (count($anggota_ids) > 0) {
            $querySiswa->whereNotIn('id', $anggota_ids);
        }

        $siswaTersedia = $querySiswa->get()->sortBy(function($siswa) {
            return strtolower($siswa->nama_lengkap ?? $siswa->nama ?? '');
        });

        return view('erapor.anggota_kelompok', compact('role', 'is_walikelas', 'kelompok', 'siswaTersedia'));
    }

    public function storeAnggotaKelompok(Request $request, $id)
    {
        $kelompok = \App\Models\KelompokKegiatan::findOrFail($id);
        if($request->has('siswa_ids')) {
            $kelompok->siswas()->syncWithoutDetaching($request->siswa_ids);
        }
        return redirect()->back()->with('success', 'Anggota berhasil ditambahkan!');
    }

    public function destroyAnggotaKelompok($id, $siswa_id)
    {
        $kelompok = \App\Models\KelompokKegiatan::findOrFail($id);
        $kelompok->siswas()->detach($siswa_id); 
        return redirect()->back()->with('success', 'Siswa berhasil dihapus dari kelompok!');
    }

    public function kegiatanKelompok($id)
    {
        $user = auth()->user();
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        $is_walikelas = $this->cekWaliKelas($user);

        $kelompok = \App\Models\KelompokKegiatan::with(['kelas', 'koordinator', 'kegiatans'])->findOrFail($id);
        $kegiatan_ids = $kelompok->kegiatans->pluck('id')->toArray();

        $kegiatanTersedia = \App\Models\Kegiatan::whereNotIn('id', $kegiatan_ids)
                            ->orderBy('created_at', 'desc')
                            ->get();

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

    public function legerNilai(Request $request)
    {
        $user = auth()->user();
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        $is_walikelas = $this->cekWaliKelas($user);

        if ($role != 'admin') return redirect('/e-rapor/dashboard')->with('error', 'Akses Ditolak!');

        $ta_aktif = \App\Models\TahunAjaran::where('is_active', true)->first();
        $query = \App\Models\Kelas::with('walikelas')->withCount('siswas');
        
        if ($ta_aktif) {
            $query->where('tahun_ajaran_id', $ta_aktif->id);
        }

        if ($request->has('search') && $request->search != '') {
            $query->where('nama_kelas', 'like', '%' . $request->search . '%');
        }

        if ($request->has('tingkat') && $request->tingkat != '') {
            $query->where('tingkat', $request->tingkat);
        }

        $kelas = $query->orderBy('nama_kelas', 'asc')->paginate(10)->appends($request->all());

        return view('erapor.leger', compact('role', 'is_walikelas', 'kelas', 'ta_aktif'));
    }

    public function detailLeger($kelas_id)
    {
        $user = auth()->user();
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        $is_walikelas = $this->cekWaliKelas($user);

        $kelas = \App\Models\Kelas::with('walikelas')->findOrFail($kelas_id);
        $mapels = \App\Models\MataPelajaran::orderBy('nama_mapel', 'asc')->get(); 
        $siswas = \App\Models\Siswa::where('kelas_id', $kelas_id)->orderBy('nama_lengkap', 'asc')->get();

        $kumpulanTotalNilai = [];

        foreach ($siswas as $siswa) {
            $totalNilai = 0;
            $jumlahMapel = $mapels->count() > 0 ? $mapels->count() : 1;
            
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

    public function exportLegerPdf($kelas_id)
    {
        $kelas = \App\Models\Kelas::with('walikelas')->findOrFail($kelas_id);
        $mapels = \App\Models\MataPelajaran::orderBy('nama_mapel', 'asc')->get();
        $siswas = \App\Models\Siswa::where('kelas_id', $kelas_id)->orderBy('nama_lengkap', 'asc')->get();

        $kumpulanTotalNilai = [];
        foreach ($siswas as $siswa) {
            $totalNilai = 0;
            $jumlahMapel = $mapels->count() > 0 ? $mapels->count() : 1;
            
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

    public function exportLegerExcel($kelas_id)
    {
        $kelas = \App\Models\Kelas::with('walikelas')->findOrFail($kelas_id);
        $mapels = \App\Models\MataPelajaran::orderBy('nama_mapel', 'asc')->get();
        $siswas = \App\Models\Siswa::where('kelas_id', $kelas_id)->orderBy('nama_lengkap', 'asc')->get();

        $kumpulanTotalNilai = [];
        foreach ($siswas as $siswa) {
            $totalNilai = 0;
            $jumlahMapel = $mapels->count() > 0 ? $mapels->count() : 1;
            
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

    public function cetakRapor(Request $request)
    {
        $user = auth()->user();
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        $is_walikelas = $this->cekWaliKelas($user);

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
        $is_walikelas = $this->cekWaliKelas($user);

        $kelas = \App\Models\Kelas::with('walikelas')->findOrFail($kelas_id);
        $ta_aktif = \App\Models\TahunAjaran::where('is_active', true)->first();
        $siswas = \App\Models\Siswa::where('kelas_id', $kelas_id)->orderBy('nama_lengkap', 'asc')->get();

        return view('erapor.cetakrapor_detail', compact('role', 'is_walikelas', 'kelas', 'siswas', 'ta_aktif'));
    }

    public function pdfKelengkapan(Request $request, $siswa_id)
    {
        $siswa = \App\Models\Siswa::with('kelas')->findOrFail($siswa_id);
        $jenis_kertas = $request->query('kertas', 'F4');
        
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
        
        if ($jenis_kertas == 'F4') {
            $pdf->setPaper([0, 0, 612.00, 936.00], 'portrait'); 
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
        
        $mapels = \App\Models\MataPelajaran::orderBy('nama_mapel', 'asc')->get();
        
        $temp_nilai = [];
        foreach ($mapels as $mapel) {
            $temp_nilai[$mapel->id] = rand(80, 95); 
        }
        $siswa->nilai_mapel = $temp_nilai;

        $kelompok = \App\Models\KelompokKegiatan::whereHas('siswas', function($q) use($siswa_id) {
            $q->where('siswa_id', $siswa_id);
        })->with('kegiatans')->first();

        $sekolah = [
            'nama' => 'SMK MAARIF CICALENGKA', 
            'alamat' => 'Jl. Raya Cicalengka No. 17'
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('erapor.pdf_semester', compact('siswa', 'ta_aktif', 'mapels', 'kelompok', 'sekolah'));
        
        if ($jenis_kertas == 'F4') {
            $pdf->setPaper([0, 0, 612.00, 936.00], 'portrait');
        } else {
            $pdf->setPaper('a4', 'portrait');
        }

        $namaFile = 'RAPOR_SEMESTER_' . strtoupper(str_replace(' ', '_', $siswa->nama_lengkap ?? $siswa->nama)) . '.pdf';
        return $pdf->stream($namaFile, ['Attachment' => false]);
    }
    // ====================================================================
    // 🌟 MODUL TUJUAN PEMBELAJARAN (GURU)
    // ====================================================================
    // ====================================================================
    // 🌟 MODUL TUJUAN PEMBELAJARAN (GURU)
    // ====================================================================
    public function tujuanPembelajaran(Request $request)
    {
        $user = auth()->user();
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        $is_walikelas = $this->cekWaliKelas($user);

        if ($role != 'guru' && $role != 'admin') {
            return redirect('/e-rapor/dashboard')->with('error', 'Akses Ditolak!');
        }

        // 🌟 JEMBATAN PINTAR: Cari ID Guru di tabel gurus (karena ID user dan guru berbeda)
        $nama_user = $user->nama_lengkap ?? $user->name ?? '';
        $guru_id_asli = $user->id; // Default
        
        if (!empty($nama_user)) {
            $guru = \Illuminate\Support\Facades\DB::table('gurus')->where('nama_lengkap', $nama_user)->first();
            if ($guru) {
                $guru_id_asli = $guru->id;
            }
        }

        // 🌟 QUERY SAKTI (Pivot Check): 
        // 1. whereHas: Ambil Mapel yang ADA jadwalnya untuk guru ini
        // 2. with: Filter agar daftar Kelas yang muncul HANYA kelas yang diajarkan guru ini
        $mapels = \App\Models\MataPelajaran::whereHas('kelas', function($query) use ($guru_id_asli, $user) {
                $query->where('kelas_mata_pelajaran.guru_id', $guru_id_asli)
                      ->orWhere('kelas_mata_pelajaran.guru_id', $user->id);
            })
            ->with(['kelas' => function($query) use ($guru_id_asli, $user) {
                $query->where('kelas_mata_pelajaran.guru_id', $guru_id_asli)
                      ->orWhere('kelas_mata_pelajaran.guru_id', $user->id);
            }])
            ->get();
        
        // Ambil data tujuan yang sudah diinput guru ini
        $tujuan_list = \App\Models\TujuanPembelajaran::where('guru_id', $user->id)->get();

        return view('erapor.tujuan_pembelajaran', compact('role', 'is_walikelas', 'mapels', 'tujuan_list', 'user'));
    }

    public function simpanTujuanPembelajaran(Request $request)
    {
        $user = auth()->user();
        $mapel_id = $request->mata_pelajaran_id;
        $kelas_id = $request->kelas_id;
        
        // Hapus data lama untuk mapel & kelas ini (Metode Replace All)
        \App\Models\TujuanPembelajaran::where('guru_id', $user->id)
            ->where('mata_pelajaran_id', $mapel_id)
            ->where('kelas_id', $kelas_id)
            ->delete();

        // Insert data baru jika ada
        if ($request->has('deskripsi')) {
            foreach ($request->deskripsi as $key => $teks) {
                if (!empty($teks)) {
                    \App\Models\TujuanPembelajaran::create([
                        'guru_id' => $user->id,
                        'mata_pelajaran_id' => $mapel_id,
                        'kelas_id' => $kelas_id,
                        'deskripsi' => $teks,
                        'is_active' => $request->status[$key] == 'aktif' ? true : false
                    ]);
                }
            }
        }

        return redirect()->back()->with('success', 'Tujuan Pembelajaran berhasil disimpan!');
    }
   public function penilaianAkhir(Request $request)
    {
        $user = auth()->user();
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        $is_walikelas = method_exists($this, 'cekWaliKelas') ? $this->cekWaliKelas($user) : false;

        if ($role != 'guru' && $role != 'admin') {
            return redirect('/e-rapor/dashboard')->with('error', 'Akses Ditolak!');
        }

        $nama_user = $user->nama_lengkap ?? $user->name ?? '';
        $guru_id_asli = $user->id;
        if (!empty($nama_user)) {
            $guru = \Illuminate\Support\Facades\DB::table('gurus')->where('nama_lengkap', $nama_user)->first();
            if ($guru) { $guru_id_asli = $guru->id; }
        }

        // 🌟 PERBAIKAN: Gunakan Eager Loading ('kelas.siswas') agar data siswa ditarik paksa
        // dan langsung diurutkan berdasarkan abjad nama.
        $mapels = \App\Models\MataPelajaran::whereHas('kelas', function($query) use ($guru_id_asli, $user) {
                $query->where('kelas_mata_pelajaran.guru_id', $guru_id_asli)->orWhere('kelas_mata_pelajaran.guru_id', $user->id);
            })->with(['kelas' => function($query) use ($guru_id_asli, $user) {
                $query->where('kelas_mata_pelajaran.guru_id', $guru_id_asli)->orWhere('kelas_mata_pelajaran.guru_id', $user->id);
            }, 'kelas.siswas' => function($q) {
                $q->orderBy('nama_lengkap', 'asc'); // Urutkan siswa dari A-Z
            }])->get();
            
        $tujuan_list = \App\Models\TujuanPembelajaran::where('guru_id', $user->id)->where('is_active', true)->get();
        
        // 🌟 TARIK DATA NILAI YANG SUDAH TERSIMPAN DI DATABASE
        $nilai_list = \App\Models\PenilaianAkhir::where('guru_id', $guru_id_asli)->get();

        return view('erapor.penilaian_akhir', compact('role', 'is_walikelas', 'mapels', 'tujuan_list', 'nilai_list', 'user'));
    }
    
   public function simpanNilaiAkhir(Request $request)
    {
        $user = auth()->user();
        $mapel_id = $request->mapel_id;
        $kelas_id = $request->kelas_id;
        
        $batas_kktp = $request->batas_kktp ?? 75;

        $nama_user = $user->nama_lengkap ?? $user->name ?? '';
        $guru_id_asli = $user->id;
        if (!empty($nama_user)) {
            $guru = \Illuminate\Support\Facades\DB::table('gurus')->where('nama_lengkap', $nama_user)->first();
            if ($guru) { $guru_id_asli = $guru->id; }
        }

        // 🌟 PERBAIKAN UTAMA: Gunakan $user->id untuk menarik Tujuan Pembelajaran
        // agar selaras dengan fungsi simpanTujuanPembelajaran
        $kumpulan_tp = \App\Models\TujuanPembelajaran::where('mata_pelajaran_id', $mapel_id)
                        ->where('kelas_id', $kelas_id)
                        ->where('guru_id', $user->id) 
                        ->pluck('deskripsi')
                        ->implode(', ');
                        
        if (empty($kumpulan_tp)) { 
            $kumpulan_tp = "materi pembelajaran yang telah diajarkan"; 
        }

        if ($request->has('nilai_angka')) {
            foreach ($request->nilai_angka as $siswa_id => $nilai) {
                if ($nilai !== null && $nilai !== '') {
                    
                    $narasi = "";
                    $nilai_angka = (int) $nilai;
                    
                    if ($nilai_angka < $batas_kktp) {
                        $narasi = "Menunjukkan penguasaan yang kurang dalam " . $kumpulan_tp . ". Perlu pendampingan lebih lanjut.";
                    } else if ($nilai_angka == $batas_kktp) {
                        $narasi = "Menunjukkan penguasaan yang cukup dalam " . $kumpulan_tp . ".";
                    } else {
                        $narasi = "Menunjukkan penguasaan yang baik dalam " . $kumpulan_tp . ".";
                    }

                    \App\Models\PenilaianAkhir::updateOrCreate(
                        [
                            'guru_id' => $guru_id_asli,
                            'mata_pelajaran_id' => $mapel_id,
                            'kelas_id' => $kelas_id,
                            'siswa_id' => $siswa_id,
                        ],
                        [
                            'nilai_akhir' => $nilai_angka,
                            'deskripsi_tercapai' => $narasi, 
                        ]
                    );
                }
            }
        }

        return redirect()->back()->with('success', 'Nilai Angka dan Capaian Kompetensi berhasil disimpan permanen ke Rapor!');
    }

    // ====================================================================
    // 🌟 MODUL WALI KELAS: KOKURIKULER (P5)
    // ====================================================================
    public function walasKokurikuler(Request $request)
    {
        $user = auth()->user();
        
        // Tangkap role agar sidebar tidak hilang
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        
        $is_walikelas = $this->cekWaliKelas($user);

        if (!$is_walikelas) {
            return redirect('/e-rapor/dashboard')->with('error', 'Akses Ditolak! Anda bukan Wali Kelas.');
        }

        // 🌟 JEMBATAN PINTAR: Cari ID Guru Asli
        $nama_user = $user->nama_lengkap ?? $user->name ?? '';
        $guru_id_asli = $user->id;
        
        if (!empty($nama_user)) {
            $guru = \Illuminate\Support\Facades\DB::table('gurus')->where('nama_lengkap', $nama_user)->first();
            if ($guru) { 
                $guru_id_asli = $guru->id; 
            }
        }

        // 🌟 TARIK DATA KELAS ASLI DARI DATABASE
        $kelas_walas = \App\Models\Kelas::where('wali_kelas_id', $guru_id_asli)
                            ->orWhere('wali_kelas_id', $user->id)
                            ->first();
                            
        // Ambil nama kelas aslinya
        $nama_kelas_asli = $kelas_walas ? $kelas_walas->nama_kelas : 'Kelas Tidak Ditemukan';

        // 🌟 RENDER DATA (Sementara digabung dengan Dummy ID, tapi Nama Kelas Asli)
        // Nanti ini diganti dengan query dari tabel kelompok kokurikuler beneran
        $kelompok_list = [
            (object)[
                'id' => 1,
                'nama_kelompok' => $nama_kelas_asli . ' - Kelompok 1',
                'kelas' => $nama_kelas_asli,
                'koordinator' => $nama_user,
            ]
        ];

        return view('erapor.walas.kokurikuler', compact('role', 'user', 'is_walikelas', 'kelompok_list'));
    }
    public function anggotaKokurikuler($id)
    {
        $user = auth()->user();
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        $is_walikelas = $this->cekWaliKelas($user);

        // Jembatan Pintar (Cari kelas asli)
        $nama_user = $user->nama_lengkap ?? $user->name ?? '';
        $guru_id_asli = $user->id;
        $guru = \Illuminate\Support\Facades\DB::table('gurus')->where('nama_lengkap', $nama_user)->first();
        if ($guru) { $guru_id_asli = $guru->id; }

        $kelas_walas = \App\Models\Kelas::where('wali_kelas_id', $guru_id_asli)->orWhere('wali_kelas_id', $user->id)->first();
        $nama_kelas_asli = $kelas_walas ? $kelas_walas->nama_kelas : 'Kelas Tidak Ditemukan';

        $kelompok = (object)[
            'id' => $id,
            'nama_kelompok' => $nama_kelas_asli . ' - Kelompok 1',
            'kelas' => $nama_kelas_asli,
            'koordinator' => $nama_user,
        ];

        // Tarik anak-anak asli dari tabel siswa berdasarkan kelas wali ini
        $anggota_list = \Illuminate\Support\Facades\DB::table('siswas')->where('kelas_id', $kelas_walas->id ?? 0)->get();

        return view('erapor.walas.kokurikuler_anggota', compact('role', 'user', 'is_walikelas', 'kelompok', 'anggota_list'));
    }
   public function kegiatanKokurikuler($id)
    {
        $user = auth()->user();
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        $is_walikelas = $this->cekWaliKelas($user);

        $nama_user = $user->nama_lengkap ?? $user->name ?? '';
        $guru_id_asli = $user->id;
        $guru = \Illuminate\Support\Facades\DB::table('gurus')->where('nama_lengkap', $nama_user)->first();
        if ($guru) { $guru_id_asli = $guru->id; }

        $kelas_walas = \App\Models\Kelas::where('wali_kelas_id', $guru_id_asli)->orWhere('wali_kelas_id', $user->id)->first();
        $nama_kelas_asli = $kelas_walas ? $kelas_walas->nama_kelas : 'Kelas Tidak Ditemukan';

        $kelompok = (object)[
            'id' => $id,
            'nama_kelompok' => $nama_kelas_asli . ' - Kelompok 1',
            'kelas' => $nama_kelas_asli,
            'koordinator' => $nama_user,
        ];

        // 🌟 TARIK SEMUA KEGIATAN DARI ADMIN (Untuk ditampilkan di Modal)
        $semua_kegiatan = \App\Models\Kegiatan::all();

        // 🌟 CARI KEGIATAN YANG SUDAH DIPILIH OLEH WALI KELAS INI
        $kegiatan_terpilih_ids = \Illuminate\Support\Facades\DB::table('kegiatan_kelompok')
                                    ->where('kelompok_id', $id)
                                    ->pluck('kegiatan_id')
                                    ->toArray();

        // Tampilkan hanya kegiatan yang dipilih untuk di tabel utama
        $kegiatan_list = \App\Models\Kegiatan::whereIn('id', $kegiatan_terpilih_ids)->get();

        return view('erapor.walas.kokurikuler_kegiatan', compact('role', 'user', 'is_walikelas', 'kelompok', 'semua_kegiatan', 'kegiatan_list', 'kegiatan_terpilih_ids'));
    }

    // 🌟 FUNGSI BARU UNTUK MENYIMPAN PILIHAN KEGIATAN
    public function simpanKegiatanKelompok(Request $request, $id)
    {
        // Bersihkan data lama kelompok ini
        \Illuminate\Support\Facades\DB::table('kegiatan_kelompok')->where('kelompok_id', $id)->delete();

        // Simpan data baru yang diceklis
        if ($request->has('kegiatan_ids')) {
            $data_insert = [];
            foreach ($request->kegiatan_ids as $keg_id) {
                $data_insert[] = [
                    'kelompok_id' => $id,
                    'kegiatan_id' => $keg_id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            \Illuminate\Support\Facades\DB::table('kegiatan_kelompok')->insert($data_insert);
        }

        return redirect()->back()->with('success', 'Kegiatan Pilihan berhasil diperbarui!');
    }
    // 🌟 FUNGSI UNTUK MENGHAPUS KEGIATAN DARI KELAS
    public function hapusKegiatanKelompok($kelompok_id, $kegiatan_id)
    {
        \Illuminate\Support\Facades\DB::table('kegiatan_kelompok')
            ->where('kelompok_id', $kelompok_id)
            ->where('kegiatan_id', $kegiatan_id)
            ->delete();

        return redirect()->back()->with('success', 'Kegiatan berhasil dihapus dari daftar pilihan kelas!');
    }
    // ====================================================================
    // 🌟 HALAMAN CAPAIAN AKHIR KOKURIKULER
    // ====================================================================
    public function capaianAkhirKokurikuler($kelompok_id, $kegiatan_id)
    {
        $user = auth()->user();
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        $is_walikelas = $this->cekWaliKelas($user);

        // Ambil data Kelompok (Menggunakan Dummy sesuai struktur sebelumnya)
        $nama_user = $user->nama_lengkap ?? $user->name ?? '';
        $guru_id_asli = $user->id;
        $guru = \Illuminate\Support\Facades\DB::table('gurus')->where('nama_lengkap', $nama_user)->first();
        if ($guru) { $guru_id_asli = $guru->id; }

        $kelas_walas = \App\Models\Kelas::where('wali_kelas_id', $guru_id_asli)->orWhere('wali_kelas_id', $user->id)->first();
        $nama_kelas_asli = $kelas_walas ? $kelas_walas->nama_kelas : 'Kelas Tidak Ditemukan';

        $kelompok = (object)[
            'id' => $kelompok_id,
            'nama_kelompok' => $nama_kelas_asli . ' - Kelompok 1',
            'kelas' => $nama_kelas_asli,
            'koordinator' => $nama_user,
        ];

        // Ambil Data Kegiatan
        $kegiatan = \App\Models\Kegiatan::findOrFail($kegiatan_id);

        // Ambil Data Master Dimensi (Jika model belum ada, kita pakai static fallback dulu)
        $dimensi_list = class_exists('\App\Models\Dimensi') 
                        ? \App\Models\Dimensi::all() 
                        : [(object)['nama_dimensi' => 'Beriman, Bertakwa kepada Tuhan YME, dan Berakhlak Mulia'], (object)['nama_dimensi' => 'Berkebinekaan Global'], (object)['nama_dimensi' => 'Bergotong Royong'], (object)['nama_dimensi' => 'Mandiri'], (object)['nama_dimensi' => 'Bernalar Kritis'], (object)['nama_dimensi' => 'Kreatif']];

        // Ambil Data Capaian yang sudah diinput
        $capaian_list = \App\Models\KegiatanCapaian::where('kelompok_id', $kelompok_id)
                                                   ->where('kegiatan_id', $kegiatan_id)
                                                   ->get();

        return view('erapor.walas.kokurikuler_capaian', compact('role', 'user', 'is_walikelas', 'kelompok', 'kegiatan', 'dimensi_list', 'capaian_list'));
    }

    public function simpanCapaianAkhirKokurikuler(Request $request, $kelompok_id, $kegiatan_id)
    {
        $request->validate([
            'dimensi' => 'required',
            'capaian_akhir' => 'required',
            'yakin' => 'required' // Wajib di-ceklis
        ]);

        \App\Models\KegiatanCapaian::create([
            'kelompok_id' => $kelompok_id,
            'kegiatan_id' => $kegiatan_id,
            'dimensi' => $request->dimensi,
            'capaian_akhir' => $request->capaian_akhir,
        ]);

        return redirect()->back()->with('success', 'Data capaian akhir berhasil ditambahkan!');
    }

    public function hapusCapaianAkhirKokurikuler($id)
    {
        \App\Models\KegiatanCapaian::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Data capaian akhir berhasil dihapus!');
    }

    public function updateCapaianAkhirKokurikuler(Request $request, $id)
    {
        $request->validate([
            'dimensi' => 'required',
            'capaian_akhir' => 'required',
            'yakin' => 'required' // Wajib di-ceklis
        ]);

        \App\Models\KegiatanCapaian::findOrFail($id)->update([
            'dimensi' => $request->dimensi,
            'capaian_akhir' => $request->capaian_akhir,
        ]);

        return redirect()->back()->with('success', 'Data Capaian Akhir berhasil diperbarui!');
    }
    // ====================================================================
    // 🌟 HALAMAN INPUT NILAI / PREDIKAT KOKURIKULER
    // ====================================================================
    public function nilaiKokurikuler($kelompok_id, $kegiatan_id)
    {
        $user = auth()->user();
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        $is_walikelas = $this->cekWaliKelas($user);

        // Ambil Data Kelas Asli & Kelompok
        $nama_user = $user->nama_lengkap ?? $user->name ?? '';
        $guru_id_asli = $user->id;
        $guru = \Illuminate\Support\Facades\DB::table('gurus')->where('nama_lengkap', $nama_user)->first();
        if ($guru) { $guru_id_asli = $guru->id; }

        $kelas_walas = \App\Models\Kelas::where('wali_kelas_id', $guru_id_asli)->orWhere('wali_kelas_id', $user->id)->first();
        $nama_kelas_asli = $kelas_walas ? $kelas_walas->nama_kelas : 'Kelas Tidak Ditemukan';

        $kelompok = (object)[
            'id' => $kelompok_id,
            'nama_kelompok' => $nama_kelas_asli . ' - Kelompok 1',
            'kelas' => $nama_kelas_asli,
            'koordinator' => $nama_user,
        ];

        // Ambil Data Master Kegiatan
        $kegiatan = \App\Models\Kegiatan::findOrFail($kegiatan_id);
        
        // Ambil Capaian Profil yang sudah diinput sebelumnya
        $capaian_list = \App\Models\KegiatanCapaian::where('kelompok_id', $kelompok_id)->where('kegiatan_id', $kegiatan_id)->get();

        // Ambil Siswa di kelas tersebut
        $anggota_list = \Illuminate\Support\Facades\DB::table('siswas')->where('kelas_id', $kelas_walas->id ?? 0)->get();

        // Ambil Nilai yang sudah tersimpan
        $nilai_list = \App\Models\KegiatanNilai::where('kelompok_id', $kelompok_id)->where('kegiatan_id', $kegiatan_id)->get();

        return view('erapor.walas.kokurikuler_nilai', compact('role', 'user', 'is_walikelas', 'kelompok', 'kegiatan', 'capaian_list', 'anggota_list', 'nilai_list'));
    }

    public function simpanNilaiKokurikuler(Request $request, $kelompok_id, $kegiatan_id)
    {
        $request->validate(['yakin' => 'required']); // Checkbox wajib dicentang

        if ($request->has('predikat')) {
            foreach ($request->predikat as $siswa_id => $val_predikat) {
                if (!empty($val_predikat)) {
                    \App\Models\KegiatanNilai::updateOrCreate(
                        [
                            'kelompok_id' => $kelompok_id,
                            'kegiatan_id' => $kegiatan_id,
                            'siswa_id' => $siswa_id,
                        ],
                        [
                            'predikat' => $val_predikat
                        ]
                    );
                }
            }
        }

        return redirect()->back()->with('success', 'Nilai Predikat berhasil disimpan!');
    }
    // ====================================================================
    // 🌟 HALAMAN DESKRIPSI (AUTO-WRITE) KOKURIKULER
    // ====================================================================
    public function deskripsiKokurikuler($kelompok_id, $kegiatan_id)
    {
        $user = auth()->user();
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        $is_walikelas = $this->cekWaliKelas($user);

        // Ambil Data Kelas Asli & Kelompok
        $nama_user = $user->nama_lengkap ?? $user->name ?? '';
        $guru_id_asli = $user->id;
        $guru = \Illuminate\Support\Facades\DB::table('gurus')->where('nama_lengkap', $nama_user)->first();
        if ($guru) { $guru_id_asli = $guru->id; }

        $kelas_walas = \App\Models\Kelas::where('wali_kelas_id', $guru_id_asli)->orWhere('wali_kelas_id', $user->id)->first();
        $nama_kelas_asli = $kelas_walas ? $kelas_walas->nama_kelas : 'Kelas Tidak Ditemukan';

        $kelompok = (object)[
            'id' => $kelompok_id,
            'nama_kelompok' => $nama_kelas_asli . ' - Kelompok 1',
            'kelas' => $nama_kelas_asli,
            'koordinator' => $nama_user,
        ];

        $kegiatan = \App\Models\Kegiatan::findOrFail($kegiatan_id);
        $anggota_list = \Illuminate\Support\Facades\DB::table('siswas')->where('kelas_id', $kelas_walas->id ?? 0)->get();
        $nilai_list = \App\Models\KegiatanNilai::where('kelompok_id', $kelompok_id)->where('kegiatan_id', $kegiatan_id)->get();
        
        // AMBIL CAPAIAN AKHIR LALU GABUNGKAN
        $capaian_list = \App\Models\KegiatanCapaian::where('kelompok_id', $kelompok_id)->where('kegiatan_id', $kegiatan_id)->get();
        $teks_capaian = $capaian_list->pluck('capaian_akhir')->implode(' dan ');
        if (empty($teks_capaian)) {
            $teks_capaian = "kegiatan ini"; // Default jika guru lupa input capaian
        }

        // 🌟 LOGIKA AUTO-WRITE UNTUK TIAP SISWA (Sesuai Rumus Baru)
        foreach ($anggota_list as $siswa) {
            $nilai_siswa = $nilai_list->firstWhere('siswa_id', $siswa->id);
            $predikat = $nilai_siswa ? $nilai_siswa->predikat : '';
            $nama_panggilan = ucwords(strtolower($siswa->nama_lengkap ?? $siswa->nama ?? 'Siswa'));

            if ($nilai_siswa && !empty($nilai_siswa->deskripsi)) {
                // Jika sudah pernah disimpan, pakai deskripsi dari database
                $siswa->auto_deskripsi = $nilai_siswa->deskripsi;
            } else if ($predikat) {
                // 🌟 JIKA BELUM DISIMPAN, GENERATE OTOMATIS SESUAI RUMUS
                $teks_predikat = strtolower($predikat); // sangat baik, baik, cukup
                if ($teks_predikat == 'kurang') {
                    $teks_predikat = 'masih perlu bimbingan';
                }
                
                // Rumus: "Dalam kegiatan {Nama Kegiatan}, {Nama Siswa} {Predikat} dalam melaksanakan {Capaian Akhir}."
                $siswa->auto_deskripsi = "Dalam kegiatan " . $kegiatan->nama_kegiatan . ", " . $nama_panggilan . " " . $teks_predikat . " dalam melaksanakan " . $teks_capaian . ".";
            } else {
                // Jika predikat belum diisi
                $siswa->auto_deskripsi = "Siswa ini belum diberi Predikat Nilai.";
            }
        }

        return view('erapor.walas.kokurikuler_deskripsi', compact('role', 'user', 'is_walikelas', 'kelompok', 'kegiatan', 'anggota_list'));
    }

   public function simpanDeskripsiKokurikuler(Request $request, $kelompok_id, $kegiatan_id)
    {
        $request->validate(['yakin' => 'required']);

        if ($request->has('deskripsi')) {
            foreach ($request->deskripsi as $siswa_id => $val_deskripsi) {
                if (!empty($val_deskripsi)) {
                    
                    // 🌟 BYPASS MASS ASSIGNMENT (JAMINAN 1000% TERSIMPAN KE DATABASE)
                    $nilai = \App\Models\KegiatanNilai::where('kelompok_id', $kelompok_id)
                                ->where('kegiatan_id', $kegiatan_id)
                                ->where('siswa_id', $siswa_id)
                                ->first();

                    if ($nilai) {
                        // Jika data sudah ada, paksakan update deskripsi
                        $nilai->deskripsi = $val_deskripsi;
                        $nilai->save();
                    } else {
                        // Jika data belum ada, buat baru
                        $baru = new \App\Models\KegiatanNilai();
                        $baru->kelompok_id = $kelompok_id;
                        $baru->kegiatan_id = $kegiatan_id;
                        $baru->siswa_id    = $siswa_id;
                        $baru->deskripsi   = $val_deskripsi;
                        $baru->save();
                    }

                }
            }
        }
        
        return redirect()->back()->with('success', 'Deskripsi Capaian berhasil disimpan permanen ke Database!');
    }
  // ====================================================================
    // 🌟 MODUL PEMBINA EKSTRAKURIKULER
    // ====================================================================
    public function pembinaEkskul(Request $request)
    {
        $user = auth()->user();
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        $is_walikelas = method_exists($this, 'cekWaliKelas') ? $this->cekWaliKelas($user) : false; 
        $nama_user = $user->nama_lengkap ?? $user->name ?? '';

        // 🌟 KUNCI SINKRONISASI: Admin memilih guru dari tabel 'users' saat membuat ekskul, 
        // Jadi kita mencari ekskul berdasarkan ID User ($user->id), BUKAN ID Guru!
        $ekskul_list = \App\Models\Ekstrakurikuler::where('pembina_id', $user->id)->get();
        
        foreach ($ekskul_list as $ekskul) {
            // Hitung anggota langsung dari tabel pusat
            $ekskul->jumlah_anggota = \App\Models\EkstrakurikulerAnggota::where('ekstrakurikuler_id', $ekskul->id)->count();
            $ekskul->nama_pembina_tampil = $nama_user;
        }

        return view('erapor.pembina.ekstrakurikuler', compact('role', 'user', 'is_walikelas', 'ekskul_list', 'nama_user'));
    }

    public function kelolaAnggotaEkskul($id)
    {
        $user = auth()->user();
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        $is_walikelas = $this->cekWaliKelas($user); 
        $nama_user = $user->nama_lengkap ?? $user->name ?? '';

        $ekskul = \App\Models\Ekstrakurikuler::findOrFail($id);

        $anggota_list = \App\Models\EkstrakurikulerAnggota::where('ekstrakurikuler_id', $id)
            ->join('siswas', 'ekstrakurikuler_anggotas.siswa_id', '=', 'siswas.id')
            ->leftJoin('kelas', 'siswas.kelas_id', '=', 'kelas.id')
            ->select('ekstrakurikuler_anggotas.*', 'siswas.nama_lengkap as nama_siswa', 'siswas.nis', 'kelas.nama_kelas', 'siswas.id as id_siswa_asli')
            ->orderBy('kelas.nama_kelas', 'asc')
            ->orderBy('siswas.nama_lengkap', 'asc')
            ->get();

        $anggota_ids = $anggota_list->pluck('siswa_id')->toArray();

        return view('erapor.pembina.ekstrakurikuler_anggota', compact('role', 'user', 'is_walikelas', 'ekskul', 'anggota_list', 'nama_user', 'anggota_ids'));
    }

    public function simpanNilaiEkskul(Request $request, $id)
    {
        $request->validate(['yakin' => 'required']);

        // Kembalikan menggunakan input "deskripsi" dari view blade
        if ($request->has('predikat') && $request->has('deskripsi')) {
            foreach ($request->predikat as $anggota_id => $val_predikat) {
                $val_deskripsi = $request->deskripsi[$anggota_id] ?? '';
                
                \App\Models\EkstrakurikulerAnggota::where('id', $anggota_id)
                    ->where('ekstrakurikuler_id', $id)
                    ->update([
                        'predikat' => $val_predikat,
                        'deskripsi' => $val_deskripsi
                    ]);
            }
        }

        return redirect()->back()->with('success', 'Nilai dan Deskripsi Ekstrakurikuler berhasil disimpan!');
    }


    // ====================================================================
    // 🌟 MODUL WALI KELAS: MAPPING EKSTRAKURIKULER
    // ====================================================================
    public function ekstrakurikulerWalas()
    {
        $user = auth()->user();
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        $is_walikelas = $this->cekWaliKelas($user);

        $nama_user = $user->nama_lengkap ?? $user->name ?? '';
        $guru = \Illuminate\Support\Facades\DB::table('gurus')->where('nama_lengkap', $nama_user)->first();
        $guru_id_asli = $guru ? $guru->id : $user->id;

        $kelas_walas = \App\Models\Kelas::where('wali_kelas_id', $guru_id_asli)->orWhere('wali_kelas_id', $user->id)->first();
        
        if (!$kelas_walas) {
            return redirect()->back()->with('error', 'Anda belum ditugaskan sebagai wali kelas.');
        }

        $anggota_list = \Illuminate\Support\Facades\DB::table('siswas')->where('kelas_id', $kelas_walas->id)->get();
        $semua_ekskul = \App\Models\Ekstrakurikuler::all();

        $mapping_ekskul = \App\Models\EkstrakurikulerAnggota::whereIn('siswa_id', $anggota_list->pluck('id'))->get();

        foreach ($anggota_list as $siswa) {
            $siswa_ekskul = $mapping_ekskul->where('siswa_id', $siswa->id);
            $siswa->ekskul_ids = $siswa_ekskul->pluck('ekstrakurikuler_id')->toArray();
            
            $nama_ekskul_arr = [];
            foreach ($siswa->ekskul_ids as $eid) {
                $ek = $semua_ekskul->firstWhere('id', $eid);
                if ($ek) $nama_ekskul_arr[] = $ek->nama_ekskul;
            }
            $siswa->nama_ekskul_list = empty($nama_ekskul_arr) ? '-' : implode(', ', $nama_ekskul_arr);
        }

        return view('erapor.walas.ekstrakurikuler', compact('role', 'user', 'is_walikelas', 'kelas_walas', 'anggota_list', 'semua_ekskul'));
    }

    public function simpanMappingEkskulWalas(Request $request)
    {
        $siswa_id = $request->siswa_id;
        $ekskul_ids = $request->ekskul_ids ?? []; 

        \App\Models\EkstrakurikulerAnggota::where('siswa_id', $siswa_id)
            ->whereNotIn('ekstrakurikuler_id', $ekskul_ids)
            ->delete();

        foreach ($ekskul_ids as $eid) {
            \App\Models\EkstrakurikulerAnggota::firstOrCreate([
                'siswa_id' => $siswa_id,
                'ekstrakurikuler_id' => $eid
            ]);
        }

        return redirect()->back()->with('success', 'Mapping Ekstrakurikuler siswa berhasil diperbarui!');
    }

    // ====================================================================
    // 🌟 MODUL WALI KELAS: DATA SISWA & BUKU INDUK SINKRON
    // ====================================================================
    public function walasSiswaIndex(Request $request)
    {
        $user = auth()->user();
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        $is_walikelas = $this->cekWaliKelas($user);

        $nama_user = $user->nama_lengkap ?? $user->name ?? '';
        $guru = \Illuminate\Support\Facades\DB::table('gurus')->where('nama_lengkap', $nama_user)->first();
        $guru_id_asli = $guru ? $guru->id : $user->id;

        $kelas_walas = \App\Models\Kelas::where('wali_kelas_id', $guru_id_asli)->orWhere('wali_kelas_id', $user->id)->first();
        
        if (!$kelas_walas) {
            return redirect()->back()->with('error', 'Anda belum ditugaskan sebagai wali kelas.');
        }

        // Fitur Pencarian & Pagination
        $search = $request->input('search');
        $query = \Illuminate\Support\Facades\DB::table('siswas')->where('kelas_id', $kelas_walas->id);

        if (!empty($search)) {
            $query->where(function($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('nis', 'like', "%{$search}%");
            });
        }

        // Tampilkan 10 data per halaman
        $siswa_list = $query->paginate(10)->appends(['search' => $search]);

        return view('erapor.walas.siswa', compact('role', 'user', 'is_walikelas', 'kelas_walas', 'siswa_list'));
    }

    public function walasSiswaSimpan(Request $request)
    {
        $user = auth()->user();
        $nama_user = $user->nama_lengkap ?? $user->name ?? '';
        $guru = \Illuminate\Support\Facades\DB::table('gurus')->where('nama_lengkap', $nama_user)->first();
        $guru_id_asli = $guru ? $guru->id : $user->id;
        $kelas_walas = \App\Models\Kelas::where('wali_kelas_id', $guru_id_asli)->orWhere('wali_kelas_id', $user->id)->first();

        // 🌟 SIHIR LARAVEL: Ambil SEMUA data dari 10 Tab form, kecuali token
        $data = $request->except(['_token']);
        
        // Sisipkan ID Kelas perwalian dan waktu pembuatan
        $data['kelas_id'] = $kelas_walas->id ?? null;
        $data['created_at'] = now();
        $data['updated_at'] = now();

        \Illuminate\Support\Facades\DB::table('siswas')->insert($data);

        return redirect()->back()->with('success', 'Buku Induk siswa berhasil ditambahkan & disinkronkan!');
    }

    public function walasSiswaUpdate(Request $request, $id)
    {
        // 🌟 SIHIR LARAVEL: Ambil SEMUA data update dari 10 Tab form
        $data = $request->except(['_token', '_method']);
        $data['updated_at'] = now();

        \Illuminate\Support\Facades\DB::table('siswas')->where('id', $id)->update($data);

        return redirect()->back()->with('success', 'Buku Induk siswa berhasil diperbarui!');
    }

    public function walasSiswaHapus($id)
    {
        \Illuminate\Support\Facades\DB::table('siswas')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Data siswa berhasil dihapus.');
    }
    public function walasSiswaGeotag(Request $request, $id)
    {
        // Update data latitude dan longitude siswa
        \Illuminate\Support\Facades\DB::table('siswas')->where('id', $id)->update([
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Titik koordinat GPS berhasil disimpan!');
    }
    public function walasSiswaBerkas(Request $request, $id)
    {
        $siswa = \Illuminate\Support\Facades\DB::table('siswas')->where('id', $id)->first();
        if (!$siswa) {
            return redirect()->back()->with('error', 'Siswa tidak ditemukan.');
        }

        $updateData = [];
        $daftar_berkas = ['berkas_kk', 'berkas_akta', 'berkas_ijazah_sd', 'berkas_ijazah_smp', 'berkas_pasfoto'];

        foreach ($daftar_berkas as $berkas) {
            if ($request->hasFile($berkas)) {
                // Simpan file ke folder storage/app/public/berkas_siswa
                $path = $request->file($berkas)->store('berkas_siswa', 'public');
                $updateData[$berkas] = $path;
            }
        }

        if (!empty($updateData)) {
            $updateData['updated_at'] = now();
            \Illuminate\Support\Facades\DB::table('siswas')->where('id', $id)->update($updateData);
            return redirect()->back()->with('success', 'Arsip berkas digital berhasil diupload & disimpan!');
        }

        return redirect()->back()->with('error', 'Tidak ada berkas baru yang dipilih untuk diupload.');
    }
    // ====================================================================
    // 🌟 MODUL WALI KELAS: KETIDAKHADIRAN (ABSENSI)
    // ====================================================================
    public function walasKetidakhadiranIndex(Request $request)
    {
        $user = auth()->user();
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        $is_walikelas = $this->cekWaliKelas($user);

        // Cari ID Asli Guru
        $nama_user = $user->nama_lengkap ?? $user->name ?? '';
        $guru = \Illuminate\Support\Facades\DB::table('gurus')->where('nama_lengkap', $nama_user)->first();
        $guru_id_asli = $guru ? $guru->id : $user->id;

        // Ambil kelas khusus yang diampu oleh Wali Kelas ini (mendukung pencarian jika di masa depan 1 guru pegang > 1 kelas)
        $search = $request->input('search');
        $query = \App\Models\Kelas::withCount('siswas')->where(function($q) use ($guru_id_asli, $user) {
            $q->where('wali_kelas_id', $guru_id_asli)->orWhere('wali_kelas_id', $user->id);
        });

        if (!empty($search)) {
            $query->where('nama_kelas', 'like', "%{$search}%");
        }

        $dataKelas = $query->paginate(10)->appends(['search' => $search]);

        // Kalkulasi Persentase Kehadiran & Total Data Absen per Kelas
        foreach ($dataKelas as $kelas) {
            $siswa_ids = \Illuminate\Support\Facades\DB::table('siswas')->where('kelas_id', $kelas->id)->pluck('id');
            
            // Hitung total record absen untuk anak-anak di kelas ini
            $total_record = \Illuminate\Support\Facades\DB::table('kehadirans')->whereIn('siswa_id', $siswa_ids)->count();
            
            // Hitung total record yang statusnya 'Hadir' (Bisa disesuaikan dengan status di database Abang, e.g. 'H')
            $total_hadir = \Illuminate\Support\Facades\DB::table('kehadirans')
                ->whereIn('siswa_id', $siswa_ids)
                ->whereIn('status', ['Hadir', 'H', 'hadir']) 
                ->count();
            
            $kelas->total_absen = $total_record;
            $kelas->persentase = $total_record > 0 ? round(($total_hadir / $total_record) * 100) : 0;
        }

        return view('erapor.walas.ketidakhadiran.index', compact('role', 'user', 'is_walikelas', 'dataKelas'));
    }
    public function walasKetidakhadiranInput(Request $request, $kelas_id)
    {
        $user = auth()->user();
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        $is_walikelas = $this->cekWaliKelas($user);

        $kelas = \App\Models\Kelas::findOrFail($kelas_id);
        
        // Ambil tanggal dari input GET, defaultnya hari ini
        $tanggal = $request->input('tanggal', date('Y-m-d'));

        $siswas = \Illuminate\Support\Facades\DB::table('siswas')->where('kelas_id', $kelas_id)->get();

        $kehadiranHariIni = [];
        foreach ($siswas as $siswa) {
            // Cek absen hari ini
            $hadirHariIni = \Illuminate\Support\Facades\DB::table('kehadirans')
                ->where('siswa_id', $siswa->id)
                ->where('tanggal', $tanggal)
                ->first();
            $kehadiranHariIni[$siswa->id] = $hadirHariIni ? $hadirHariIni->status : 'H'; // Default Hadir

            // Rekap per anak
            $total_h = \Illuminate\Support\Facades\DB::table('kehadirans')->where('siswa_id', $siswa->id)->whereIn('status', ['Hadir', 'H', 'hadir'])->count();
            $total_s = \Illuminate\Support\Facades\DB::table('kehadirans')->where('siswa_id', $siswa->id)->whereIn('status', ['Sakit', 'S', 'sakit'])->count();
            $total_i = \Illuminate\Support\Facades\DB::table('kehadirans')->where('siswa_id', $siswa->id)->whereIn('status', ['Izin', 'I', 'izin'])->count();
            $total_a = \Illuminate\Support\Facades\DB::table('kehadirans')->where('siswa_id', $siswa->id)->whereIn('status', ['Alpa', 'A', 'alpa'])->count();
            
            $total_semua = $total_h + $total_s + $total_i + $total_a;
            $siswa->rekap = "H: $total_h | S: $total_s | I: $total_i | A: $total_a";
            $siswa->persentase = $total_semua > 0 ? round(($total_h / $total_semua) * 100) : 0;
        }

        return view('erapor.walas.ketidakhadiran.input', compact('role', 'user', 'is_walikelas', 'kelas', 'siswas', 'tanggal', 'kehadiranHariIni'));
    }

   public function walasKetidakhadiranSimpan(Request $request, $kelas_id)
    {
        $tanggal = $request->input('tanggal');
        $status_array = $request->input('status'); // Format: [siswa_id => status]

        if($status_array) {
            foreach ($status_array as $siswa_id => $status) {
                // 🌟 SINKRONISASI MUTLAK: Standarisasi status menjadi 1 huruf (H, S, I, A)
                $status_standar = strtoupper(substr(trim($status), 0, 1));
                if (!in_array($status_standar, ['H', 'S', 'I', 'A'])) {
                    $status_standar = 'H'; // Default jika aneh-aneh
                }

                // 🌟 SINGLE SOURCE OF TRUTH: Tambahkan 'kelas_id' di sini!
                \Illuminate\Support\Facades\DB::table('kehadirans')->updateOrInsert(
                    [
                        'siswa_id' => $siswa_id, 
                        'tanggal' => $tanggal
                    ],
                    [
                        'kelas_id' => $kelas_id, // 👈 INI OBATNYA KAPTEN!
                        'status' => $status_standar, 
                        'created_at' => now(), // Tambahkan created_at juga agar aman
                        'updated_at' => now()
                    ]
                );
            }
        }

        return redirect()->route('erapor.walas.ketidakhadiran.input', ['kelas_id' => $kelas_id, 'tanggal' => $tanggal])
                         ->with('success', 'Data absensi tanggal ' . date('d/m/Y', strtotime($tanggal)) . ' berhasil disinkronkan!');
    }


    public function walasKetidakhadiranPdf(Request $request, $kelas_id)
    {
        $kelas = \App\Models\Kelas::findOrFail($kelas_id);
        
        // Ambil bulan dan tahun dari form modal cetak
        $bulan = $request->input('bulan', date('m'));
        $tahun = $request->input('tahun', date('Y'));

        // Hitung total hari di bulan & tahun terpilih (misal: Feb = 28/29, Jan = 31)
        $jumlahHari = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);

        // Ambil data siswa di kelas tersebut (diurutkan sesuai abjad)
        $siswas = \Illuminate\Support\Facades\DB::table('siswas')
            ->where('kelas_id', $kelas_id)
            ->orderBy('nama_lengkap', 'asc')
            ->get();

        // Ambil data absensi sebulan full untuk kelas ini
        $kehadirans = \Illuminate\Support\Facades\DB::table('kehadirans')
            ->whereIn('siswa_id', $siswas->pluck('id'))
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->get();

        // Rangkai data per siswa agar sesuai dengan kolom tabel PDF
        foreach ($siswas as $siswa) {
            $siswa->absen_harian = [];
            $siswa->total_H = 0;
            $siswa->total_S = 0;
            $siswa->total_I = 0;
            $siswa->total_A = 0;

            for ($i = 1; $i <= $jumlahHari; $i++) {
                $tglFormat = sprintf('%02d', $i);
                $tanggalCari = $tahun . '-' . sprintf('%02d', $bulan) . '-' . $tglFormat;
                
                // Cari apakah anak ini diabsen di tanggal tersebut
                $absen = $kehadirans->where('siswa_id', $siswa->id)->where('tanggal', $tanggalCari)->first();
                
                if ($absen) {
                    $status = strtoupper(substr($absen->status, 0, 1)); // Ambil huruf depan (H/S/I/A)
                    $siswa->absen_harian[$tglFormat] = (object)['status' => $status];
                    
                    // Tambah ke rekap total
                    if ($status == 'H') $siswa->total_H++;
                    elseif ($status == 'S') $siswa->total_S++;
                    elseif ($status == 'I') $siswa->total_I++;
                    elseif ($status == 'A') $siswa->total_A++;
                } else {
                    // Kalau belum diabsen, statusnya kosong '-'
                    $siswa->absen_harian[$tglFormat] = (object)['status' => '-'];
                }
            }
        }

        // Render ke PDF (Menggunakan library DomPDF bawaan Laravel)
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('erapor.walas.ketidakhadiran.rekap-pdf', compact('kelas', 'bulan', 'tahun', 'jumlahHari', 'siswas'))
                ->setPaper('a4', 'landscape');

        // Langsung tampilkan di browser (bisa di-download/print dari sana)
        return $pdf->stream('Rekap_Kehadiran_' . $kelas->nama_kelas . '_' . $bulan . '_' . $tahun . '.pdf');
    }
    // ====================================================================
    // 🌟 MODUL WALI KELAS: CATATAN KELAS
    // ====================================================================
    public function walasCatatanIndex(Request $request)
    {
        $user = auth()->user();
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        $is_walikelas = $this->cekWaliKelas($user);

        $nama_user = $user->nama_lengkap ?? $user->name ?? '';
        $guru = \Illuminate\Support\Facades\DB::table('gurus')->where('nama_lengkap', $nama_user)->first();
        $guru_id_asli = $guru ? $guru->id : $user->id;

        // Ambil kelas perwalian
        $dataKelas = \App\Models\Kelas::withCount('siswas')->where(function($q) use ($guru_id_asli, $user) {
            $q->where('wali_kelas_id', $guru_id_asli)->orWhere('wali_kelas_id', $user->id);
        })->paginate(10);

        return view('erapor.walas.catatan.index', compact('role', 'user', 'is_walikelas', 'dataKelas'));
    }

    public function walasCatatanInput($kelas_id)
    {
        $user = auth()->user();
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        $is_walikelas = $this->cekWaliKelas($user);

        $kelas = \App\Models\Kelas::findOrFail($kelas_id);
        
        // Ambil data siswa di kelas tersebut
        $siswas = \Illuminate\Support\Facades\DB::table('siswas')
            ->where('kelas_id', $kelas_id)
            ->orderBy('nama_lengkap', 'asc')
            ->get();

        return view('erapor.walas.catatan.input', compact('role', 'user', 'is_walikelas', 'kelas', 'siswas'));
    }

    public function walasCatatanSimpan(Request $request, $kelas_id)
    {
        $catatan_array = $request->input('catatan'); // Array [siswa_id => "Isi Catatan"]

        if ($catatan_array) {
            foreach ($catatan_array as $siswa_id => $isi_catatan) {
                // Update kolom catatan_walas (Sesuaikan nama kolom dengan yang ada di database Abang)
                \Illuminate\Support\Facades\DB::table('siswas')
                    ->where('id', $siswa_id)
                    ->update([
                        'catatan_walas' => $isi_catatan, 
                        'updated_at' => now()
                    ]);
            }
        }

        return redirect()->back()->with('success', 'Catatan Wali Kelas berhasil diperbarui!');
    }
    // ====================================================================
    // 🌟 MODUL WALI KELAS: CETAK LEGER
    // ====================================================================
    public function walasLegerIndex()
    {
        $user = auth()->user();
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        $is_walikelas = $this->cekWaliKelas($user);

        // Cari ID Asli Guru
        $nama_user = $user->nama_lengkap ?? $user->name ?? '';
        $guru = \Illuminate\Support\Facades\DB::table('gurus')->where('nama_lengkap', $nama_user)->first();
        $guru_id_asli = $guru ? $guru->id : $user->id;

        // Ambil data kelas perwalian
        $dataKelas = \App\Models\Kelas::withCount('siswas')->where(function($q) use ($guru_id_asli, $user) {
            $q->where('wali_kelas_id', $guru_id_asli)->orWhere('wali_kelas_id', $user->id);
        })->paginate(10);

        return view('erapor.walas.leger.index', compact('role', 'user', 'is_walikelas', 'dataKelas'));
    }

    public function walasLegerExcel($kelas_id)
    {
        // Fitur ditunda, kembalikan pop-up notifikasi Toast ke layar
        return redirect()->back()->with('success', 'Fitur Export Excel akan dibuat nanti! 🚀');
    }

    public function walasLegerDetail($kelas_id)
    {
        $user = auth()->user();
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        $is_walikelas = $this->cekWaliKelas($user);

        // Ambil info Kelas
        $kelas = \App\Models\Kelas::with('walikelas')->findOrFail($kelas_id);

        // Ambil Data Siswa di kelas ini
        $siswas = \Illuminate\Support\Facades\DB::table('siswas')
            ->where('kelas_id', $kelas_id)
            ->get();

        // 🌟 PERBAIKAN 1: Menggunakan tabel 'mata_pelajarans'
        $mapels = \Illuminate\Support\Facades\DB::table('mata_pelajarans')->orderBy('nama_mapel', 'asc')->get();

        // Looping tiap siswa untuk menghitung nilai dan rekap
        foreach ($siswas as $siswa) {
            $siswa->nilai_mapel = [];
            $total_nilai = 0;
            $jumlah_mapel_diikuti = 0;

            foreach ($mapels as $mapel) {
                // 🌟 PERBAIKAN 2: Menggunakan tabel 'penilaian_akhirs' dan kolom 'mata_pelajaran_id'
                $nilai_db = \Illuminate\Support\Facades\DB::table('penilaian_akhirs')
                    ->where('siswa_id', $siswa->id)
                    ->where('mata_pelajaran_id', $mapel->id)
                    ->first();
                
                $nilai_angka = $nilai_db ? $nilai_db->nilai_akhir : 0;
                
                $siswa->nilai_mapel[$mapel->id] = $nilai_angka > 0 ? $nilai_angka : '-';
                
                if ($nilai_angka > 0) {
                    $total_nilai += $nilai_angka;
                    $jumlah_mapel_diikuti++;
                }
            }

            // Simpan hasil komputasi
            $siswa->total_nilai = $total_nilai;
            $siswa->rata_rata = $jumlah_mapel_diikuti > 0 ? round($total_nilai / $jumlah_mapel_diikuti, 2) : 0;
        }

        // ==========================================
        // 🌟 SISTEM RANKING OTOMATIS
        // ==========================================
        $siswas_collection = collect($siswas)->sortByDesc('total_nilai')->values();

        foreach ($siswas_collection as $index => $siswa) {
            $siswa->ranking = $index + 1;
        }

        $siswas = $siswas_collection->sortBy('nis')->values();

        return view('erapor.walas.leger.detail', compact('role', 'user', 'is_walikelas', 'kelas', 'siswas', 'mapels'));
    }
    public function walasLegerPdf($kelas_id)
    {
        // Ambil info Kelas
        $kelas = \App\Models\Kelas::with('walikelas')->findOrFail($kelas_id);

        // Ambil Data Siswa di kelas ini
        $siswas = \Illuminate\Support\Facades\DB::table('siswas')->where('kelas_id', $kelas_id)->get();

        // Ambil Mata Pelajaran 
        $mapels = \Illuminate\Support\Facades\DB::table('mata_pelajarans')->orderBy('nama_mapel', 'asc')->get();

        // Looping hitung nilai (Sama persis seperti detail)
        foreach ($siswas as $siswa) {
            $siswa->nilai_mapel = [];
            $total_nilai = 0;
            $jumlah_mapel_diikuti = 0;

            foreach ($mapels as $mapel) {
                $nilai_db = \Illuminate\Support\Facades\DB::table('penilaian_akhirs')
                    ->where('siswa_id', $siswa->id)
                    ->where('mata_pelajaran_id', $mapel->id)
                    ->first();
                
                $nilai_angka = $nilai_db ? $nilai_db->nilai_akhir : 0;
                $siswa->nilai_mapel[$mapel->id] = $nilai_angka > 0 ? $nilai_angka : '-';
                
                if ($nilai_angka > 0) {
                    $total_nilai += $nilai_angka;
                    $jumlah_mapel_diikuti++;
                }
            }
            $siswa->total_nilai = $total_nilai;
            $siswa->rata_rata = $jumlah_mapel_diikuti > 0 ? round($total_nilai / $jumlah_mapel_diikuti, 2) : 0;
        }

        // Urutkan untuk Ranking
        $siswas_collection = collect($siswas)->sortByDesc('total_nilai')->values();
        foreach ($siswas_collection as $index => $siswa) {
            $siswa->ranking = $index + 1;
        }
        
        // Kembalikan ke urutan Abjad
        $siswas = $siswas_collection->sortBy('nis')->values();

        // Render PDF dengan DOMPDF (Format A4 Landscape)
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('erapor.walas.leger.pdf', compact('kelas', 'siswas', 'mapels'))
                ->setPaper('a4', 'landscape');

        return $pdf->stream('Leger_Nilai_Kelas_' . $kelas->nama_kelas . '.pdf');
    }
    // ====================================================================
    // 🌟 MODUL WALI KELAS: CETAK RAPOR
    // ====================================================================
    public function walasCetakRaporIndex(Request $request)
    {
        $user = auth()->user();
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        $is_walikelas = $this->cekWaliKelas($user);

        // Cari ID Asli Guru
        $nama_user = $user->nama_lengkap ?? $user->name ?? '';
        $guru = \Illuminate\Support\Facades\DB::table('gurus')->where('nama_lengkap', $nama_user)->first();
        $guru_id_asli = $guru ? $guru->id : $user->id;

        // Query Ambil data kelas perwalian
        $query = \App\Models\Kelas::withCount('siswas')->where(function($q) use ($guru_id_asli, $user) {
            $q->where('wali_kelas_id', $guru_id_asli)->orWhere('wali_kelas_id', $user->id);
        });

        // Fitur Pencarian (Opsional, walau biasanya walas cuma pegang 1 kelas)
        if ($request->has('search') && $request->search != '') {
            $query->where('nama_kelas', 'like', '%' . $request->search . '%');
        }

        $dataKelas = $query->paginate(10);

        return view('erapor.walas.rapor.index', compact('role', 'user', 'is_walikelas', 'dataKelas'));
    }
    public function walasCetakRaporDetail($kelas_id)
    {
        $user = auth()->user();
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        $is_walikelas = $this->cekWaliKelas($user);

        // Ambil info Kelas dan Wali Kelas
        $kelas = \App\Models\Kelas::with('walikelas')->findOrFail($kelas_id);

        // Ambil Data Siswa di kelas ini, urutkan berdasarkan Nama
        $siswas = \Illuminate\Support\Facades\DB::table('siswas')
            ->where('kelas_id', $kelas_id)
            ->orderBy('nama_lengkap', 'asc')
            ->get();

        // 🌟 PERBAIKAN: Hanya pakai is_active
        $ta_aktif = \App\Models\TahunAjaran::where('is_active', true)->first();

        return view('erapor.walas.rapor.detail', compact('role', 'user', 'is_walikelas', 'kelas', 'siswas', 'ta_aktif'));
    }
    public function walasCetakKelengkapan(Request $request, $siswa_id)
    {
        // Tangkap jenis kertas dari dropdown (A4 atau F4)
        $jenisKertas = $request->query('kertas', 'A4');
        
        // Ambil Data Siswa
        $siswa = \Illuminate\Support\Facades\DB::table('siswas')->where('id', $siswa_id)->first();
        
        // Ambil Data Kelas dan Walas
        $kelas = \App\Models\Kelas::with('walikelas')->where('id', $siswa->kelas_id)->first();
        
        // Ambil Data Sekolah (Opsional: Sesuaikan dengan nama tabel pengaturan sekolah Abang, misal 'pengaturans' atau 'sekolahs')
        // Jika tabel tidak ada, kita siapkan object kosong agar Blade tidak error.
        try {
            $sekolah = \Illuminate\Support\Facades\DB::table('sekolahs')->first();
        } catch (\Exception $e) {
            $sekolah = null;
        }

        // Setup PDF
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('erapor.walas.rapor.kelengkapan', compact('siswa', 'kelas', 'sekolah'))->setOptions(['isRemoteEnabled' => true]);
        
        // Atur Kertas
        if ($jenisKertas == 'F4') {
            // Ukuran F4 / Folio dalam satuan point (8.5 x 13 inch)
            $pdf->setPaper([0, 0, 609.4488, 935.433], 'portrait');
        } else {
            $pdf->setPaper('a4', 'portrait');
        }

        return $pdf->stream('Kelengkapan_Rapor_' . ($siswa->nama_lengkap ?? $siswa->nama) . '.pdf');
    }
    public function walasCetakSemester(Request $request, $siswa_id)
    {
        $jenisKertas = $request->query('kertas', 'A4');
        
        // 1. Ambil Data Utama
        $siswa = \Illuminate\Support\Facades\DB::table('siswas')->where('id', $siswa_id)->first();
        $kelas = \App\Models\Kelas::with('walikelas')->where('id', $siswa->kelas_id)->first();
        $ta_aktif = \App\Models\TahunAjaran::where('is_active', true)->first();
        
        try {
            $sekolah = \Illuminate\Support\Facades\DB::table('sekolahs')->first();
        } catch (\Exception $e) {
            $sekolah = null;
        }

        // 2. Ambil Data Nilai & Mapel
        $mapels = \Illuminate\Support\Facades\DB::table('mata_pelajarans')->orderBy('nama_mapel', 'asc')->get();
        $nilais = \Illuminate\Support\Facades\DB::table('penilaian_akhirs')->where('siswa_id', $siswa_id)->get()->keyBy('mata_pelajaran_id');

        // 3. Ambil Data Ekstrakurikuler
        try {
            $ekskuls = \Illuminate\Support\Facades\DB::table('ekstrakurikuler_anggotas')
                ->join('ekstrakurikulers', 'ekstrakurikuler_anggotas.ekstrakurikuler_id', '=', 'ekstrakurikulers.id')
                ->where('ekstrakurikuler_anggotas.siswa_id', $siswa_id)
                ->select('ekstrakurikulers.nama_ekskul', 'ekstrakurikuler_anggotas.predikat', 'ekstrakurikuler_anggotas.deskripsi as keterangan')
                ->get();
        } catch (\Exception $e) {
            $ekskuls = collect([]);
        }

       // 4. Ambil Data Kehadiran (SINKRONISASI DENGAN TABEL 'kehadirans' ASLI)
        try {
            // Tarik semua history absen siswa ini
            $data_absen = \Illuminate\Support\Facades\DB::table('kehadirans')
                ->where('siswa_id', $siswa_id)
                ->get();

            // Hitung manual berdasarkan status 1 huruf (S, I, A)
            $kehadiran = (object) [
                'sakit' => $data_absen->whereIn('status', ['S', 'Sakit'])->count(),
                'izin' => $data_absen->whereIn('status', ['I', 'Izin'])->count(),
                'tanpa_keterangan' => $data_absen->whereIn('status', ['A', 'Alpa'])->count(),
            ];
        } catch (\Exception $e) {
            // Jika ada error, kembalikan 0 agar PDF tidak nge-blank
            $kehadiran = (object) ['sakit' => 0, 'izin' => 0, 'tanpa_keterangan' => 0];
        }

       // 5. Ambil Catatan Wali Kelas (HAPUS SAJA BLOK INI KARENA BIKIN ERROR)
        try {
            $catatan = \Illuminate\Support\Facades\DB::table('catatan_walas')
                ->where('siswa_id', $siswa_id)
                ->first();
        } catch (\Exception $e) {
            $catatan = null;
        }

        // 3.5 Ambil Data Kokurikuler (MENGAMBIL SEMUA KEGIATAN)
        try {
            $kokurikulers = \App\Models\KegiatanNilai::where('siswa_id', $siswa_id)
                ->whereNotNull('deskripsi')
                ->where('deskripsi', '!=', '')
                ->orderBy('id', 'asc') // Urutkan dari kegiatan pertama sampai terakhir
                ->get(); // 🌟 WAJIB get(), JANGAN first()
        } catch (\Exception $e) {
            $kokurikulers = collect([]);
        }

    
        // Setup PDF dengan Izin Akses Font External (isRemoteEnabled)
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('erapor.walas.rapor.semester', compact(
            'siswa', 'kelas', 'sekolah', 'ta_aktif', 'mapels', 'nilais', 'ekskuls', 'kokurikulers', 'kehadiran', 'catatan'
        ))->setOptions(['isRemoteEnabled' => true]);
        
        // Atur Kertas
        if ($jenisKertas == 'F4') {
            $pdf->setPaper([0, 0, 609.4488, 935.433], 'portrait');
        } else {
            $pdf->setPaper('a4', 'portrait');
        }

        return $pdf->stream('Rapor_Semester_' . ($siswa->nama_lengkap ?? $siswa->nama) . '.pdf');
    }
    public function pengaturanSekolah()
    {
        // 🌟 PERBAIKAN: Ambil data user dan definisikan $role agar menu sidebar muncul
        $user = auth()->user();
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        
        // Cek walikelas (opsional, sesuaikan jika ada fungsi cekWaliKelas)
        $is_walikelas = method_exists($this, 'cekWaliKelas') ? $this->cekWaliKelas($user) : false;

        // Ambil data sekolah
        $sekolah = \Illuminate\Support\Facades\DB::table('sekolahs')->first();
        
        // 🌟 PERBAIKAN: Kirim $role dan $user ke view dengan compact
        return view('erapor.admin.pengaturan.sekolah', compact('sekolah', 'role', 'user', 'is_walikelas'));
    }

    public function updatePengaturanSekolah(Request $request)
    {
        // PENTING: Tambahkan validasi untuk gambar
        $request->validate([
            'logo_atas' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'logo_tengah' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // 🌟 PERBAIKAN: Abaikan juga input hapus_logo agar tidak masuk sembarangan ke database
        $data = $request->except(['_token', 'logo_atas', 'logo_tengah', 'hapus_logo_atas', 'hapus_logo_tengah']);
        $sekolah = \Illuminate\Support\Facades\DB::table('sekolahs')->first();

        // 🌟 FITUR BARU: Logika Hapus Logo Atas
        if ($request->has('hapus_logo_atas') && $sekolah && $sekolah->logo_atas) {
            if (file_exists(public_path($sekolah->logo_atas))) {
                unlink(public_path($sekolah->logo_atas)); // Hapus file fisik
            }
            $data['logo_atas'] = null; // Kosongkan di database
        }

        // 🌟 FITUR BARU: Logika Hapus Logo Tengah
        if ($request->has('hapus_logo_tengah') && $sekolah && $sekolah->logo_tengah) {
            if (file_exists(public_path($sekolah->logo_tengah))) {
                unlink(public_path($sekolah->logo_tengah));
            }
            $data['logo_tengah'] = null;
        }

       // Logika Upload Gambar Logo Atas
        if ($request->hasFile('logo_atas')) {
            $file = $request->file('logo_atas');
            $filename = time() . '_atas.' . $file->getClientOriginalExtension();
            // Pindahkan file langsung ke public/logos
            $file->move(public_path('logos'), $filename); 
            $data['logo_atas'] = 'logos/' . $filename;
        }

        // Logika Upload Gambar Logo Tengah
        if ($request->hasFile('logo_tengah')) {
            $file = $request->file('logo_tengah');
            $filename = time() . '_tengah.' . $file->getClientOriginalExtension();
            // Pindahkan file langsung ke public/logos
            $file->move(public_path('logos'), $filename); 
            $data['logo_tengah'] = 'logos/' . $filename;
        }

        if ($sekolah) {
            \Illuminate\Support\Facades\DB::table('sekolahs')->where('id', $sekolah->id)->update($data);
        } else {
            \Illuminate\Support\Facades\DB::table('sekolahs')->insert($data);
        }

        return redirect()->back()->with('success', 'Pengaturan & Cover berhasil diperbarui!');
    }
}