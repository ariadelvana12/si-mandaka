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
        $is_walikelas = $this->cekWaliKelas($user); // Panggil fungsi pintar kita

        return view('erapor.dashboard', compact('role', 'is_walikelas'));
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

    // Tampilkan Halaman Data Ekstrakurikuler
    public function dataEkstrakurikuler(Request $request)
    {
        $user = auth()->user();
        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? [$user->role];
        $role = strtolower($roleArr[0] ?? '');
        $is_walikelas = $this->cekWaliKelas($user);

        if ($role != 'admin') {
            return redirect('/e-rapor/dashboard')->with('error', 'Akses Ditolak!');
        }

        $guru = \App\Models\User::where('role', 'like', '%Guru%')->orderBy('name', 'asc')->get();
        $query = \App\Models\Ekstrakurikuler::withCount('siswas')->with('pembina');

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_ekskul', 'like', '%' . $search . '%')
                  ->orWhere('nama_ekstrakurikuler', 'like', '%' . $search . '%');
            });
        }

        $ekskul = $query->orderBy('created_at', 'desc')->paginate(10)->appends($request->all());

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
        $is_walikelas = $this->cekWaliKelas($user);

        if ($role != 'admin') return redirect('/e-rapor/dashboard')->with('error', 'Akses Ditolak!');

        $ekskul = \App\Models\Ekstrakurikuler::with('siswas')->findOrFail($id);
        $siswas = \App\Models\Siswa::with('kelas')->orderBy('kelas_id')->orderBy('nama_lengkap')->get();
        $anggota_ids = $ekskul->siswas->pluck('id')->toArray();

        return view('erapor.mapping_ekskul', compact('role', 'is_walikelas', 'ekskul', 'siswas', 'anggota_ids'));
    }

    public function storeMappingEkstrakurikuler(Request $request, $id)
    {
        $ekskul = \App\Models\Ekstrakurikuler::findOrFail($id);
        $ekskul->siswas()->sync($request->siswa_ids ?? []);

        return redirect()->route('erapor.ekstrakurikuler')->with('success', 'Anggota Ekstrakurikuler ' . $ekskul->nama_ekskul . ' berhasil diperbarui!');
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
        $is_walikelas = $this->cekWaliKelas($user);

        if ($role != 'guru' && $role != 'admin') {
            return redirect('/e-rapor/dashboard')->with('error', 'Akses Ditolak!');
        }

        $nama_user = $user->nama_lengkap ?? $user->name ?? '';
        $guru_id_asli = $user->id;
        if (!empty($nama_user)) {
            $guru = \Illuminate\Support\Facades\DB::table('gurus')->where('nama_lengkap', $nama_user)->first();
            if ($guru) { $guru_id_asli = $guru->id; }
        }

        $mapels = \App\Models\MataPelajaran::whereHas('kelas', function($query) use ($guru_id_asli, $user) {
                $query->where('kelas_mata_pelajaran.guru_id', $guru_id_asli)->orWhere('kelas_mata_pelajaran.guru_id', $user->id);
            })->with(['kelas' => function($query) use ($guru_id_asli, $user) {
                $query->where('kelas_mata_pelajaran.guru_id', $guru_id_asli)->orWhere('kelas_mata_pelajaran.guru_id', $user->id);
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

        // Cari ID guru asli
        $nama_user = $user->nama_lengkap ?? $user->name ?? '';
        $guru_id_asli = $user->id;
        if (!empty($nama_user)) {
            $guru = \Illuminate\Support\Facades\DB::table('gurus')->where('nama_lengkap', $nama_user)->first();
            if ($guru) { $guru_id_asli = $guru->id; }
        }

        // Simpan setiap nilai yang diinput ke database
        if ($request->has('nilai_angka')) {
            foreach ($request->nilai_angka as $siswa_id => $nilai) {
                if ($nilai !== null && $nilai !== '') {
                    \App\Models\PenilaianAkhir::updateOrCreate(
                        [
                            'guru_id' => $guru_id_asli,
                            'mata_pelajaran_id' => $mapel_id,
                            'kelas_id' => $kelas_id,
                            'siswa_id' => $siswa_id,
                        ],
                        [
                            'nilai_akhir' => $nilai,
                        ]
                    );
                }
            }
        }

        return redirect()->back()->with('success', 'Nilai angka berhasil disimpan sementara!');
    }
}