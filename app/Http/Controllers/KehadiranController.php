<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Kehadiran;
use Illuminate\Http\Request;
use App\Models\Siswa; 
use App\Models\TahunAjaran;
use Barryvdh\DomPDF\Facade\Pdf;

class KehadiranController extends Controller
{
    // Halaman Utama: Daftar Kelas & Persentase
    public function index(Request $request)
    {
        // 🌟 PROTEKSI KEAMANAN GANDA UNTUK SISWA BIASA 🌟
        $user = auth()->user();
        $userRoles = is_array($user->role) ? $user->role : [];
        $isAdminOrGuru = in_array('Admin', $userRoles) || in_array('Guru', $userRoles);
        $isSekretaris = in_array('Sekretaris', $userRoles);

        // Jika dia MURNI SISWA (bukan admin, bukan guru, dan BUKAN sekretaris)
        // Maka langsung TENDANG kembali ke Dashboard!
        if (!$isAdminOrGuru && !$isSekretaris) {
            return redirect('/dashboard')->with('error', 'Akses Ditolak! Menu kehadiran hanya untuk Admin, Guru, atau Sekretaris Kelas.');
        }

        // 1. Cek Tahun Ajaran Aktif
        $ta_aktif = TahunAjaran::where('is_active', true)->first();

        if (!$ta_aktif) {
            $dataKelas = collect();
            return view('kehadiran.index', compact('dataKelas'))->with('error', 'Silakan aktifkan Tahun Ajaran terlebih dahulu!');
        }

        // 2. QUERY DASAR: Ambil Kelas di Tahun Ajaran Aktif
        $query = Kelas::withCount('siswas')->where('tahun_ajaran_id', $ta_aktif->id);

        // Jika yang login SEKRETARIS (yang bukan Admin/Guru)
        if (!$isAdminOrGuru && $isSekretaris) {
            $siswa = Siswa::where('nama_lengkap', $user->name)->first();

            if ($siswa && $siswa->kelas_id) {
                $query->where('id', $siswa->kelas_id);
            } else {
                $query->where('id', 0);
            }
        }

        if ($request->has('search') && $request->search != '') {
            $query->where('nama_kelas', 'like', '%' . $request->search . '%');
        }

        $dataKelas = $query->paginate(10)->appends($request->all());

        // Hitung Persentase Kehadiran Total Tiap Kelas
        foreach ($dataKelas as $kelas) {
            $totalHadir = Kehadiran::where('kelas_id', $kelas->id)->where('status', 'H')->count();
            $totalRecord = Kehadiran::where('kelas_id', $kelas->id)->count();
            
            $kelas->persentase = $totalRecord > 0 ? round(($totalHadir / $totalRecord) * 100, 1) : 0;
            $kelas->total_absen = $totalRecord;
        }

        return view('kehadiran.index', compact('dataKelas', 'ta_aktif', 'isAdminOrGuru'));
    }

    // Halaman Form Input Absen
    public function input(Request $request, $kelas_id)
    {
        // ==========================================
        // 🌟 PROTEKSI KEAMANAN GANDA 🌟
        // ==========================================
        $user = auth()->user();
        $userRoles = is_array($user->role) ? $user->role : [];
        $isAdminOrGuru = in_array('Admin', $userRoles) || in_array('Guru', $userRoles);
        $isSekretaris = in_array('Sekretaris', $userRoles);

        if (!$isAdminOrGuru) {
            // Syarat 1: Dia harus punya role Sekretaris
            if (!$isSekretaris) {
                return back()->with('error', 'Akses Ditolak! Hanya Sekretaris Kelas, Guru, atau Admin yang boleh mengisi absen.');
            }

            // Syarat 2: Kelas yang mau diabsen HARUS kelasnya sendiri (Mencegah edit URL manual)
            $siswa = Siswa::where('nama_lengkap', $user->name)->first();
            if (!$siswa || $siswa->kelas_id != $kelas_id) {
                return back()->with('error', 'Dilarang nakal! Anda hanya boleh mengabsen kelas Anda sendiri.');
            }
        }

        // Gembok Keamanan: Pastikan ada TA aktif
        $ta_aktif = TahunAjaran::where('is_active', true)->first();
        if (!$ta_aktif) return redirect('/kehadiran')->with('error', 'Tidak ada Tahun Ajaran aktif.');

        // Gembok Keamanan: Pastikan Kelas yang mau diabsen BENAR milik Tahun Ajaran Aktif
        $kelas = Kelas::where('id', $kelas_id)->where('tahun_ajaran_id', $ta_aktif->id)->firstOrFail();
        
        $tanggal = $request->tanggal ?? date('Y-m-d'); 

        $siswas = Siswa::where('kelas_id', $kelas_id)->orderBy('nama_lengkap', 'asc')->get();

        $kehadiranHariIni = Kehadiran::where('kelas_id', $kelas_id)
                                     ->where('tanggal', $tanggal)
                                     ->pluck('status', 'siswa_id'); 

        foreach ($siswas as $siswa) {
            $totalHadir = Kehadiran::where('siswa_id', $siswa->id)->where('status', 'H')->count();
            $totalSakit = Kehadiran::where('siswa_id', $siswa->id)->where('status', 'S')->count();
            $totalIzin  = Kehadiran::where('siswa_id', $siswa->id)->where('status', 'I')->count();
            $totalAlpa  = Kehadiran::where('siswa_id', $siswa->id)->where('status', 'A')->count();
            
            $totalRecord = $totalHadir + $totalSakit + $totalIzin + $totalAlpa;
            $siswa->persentase = $totalRecord > 0 ? round(($totalHadir / $totalRecord) * 100, 1) : 0;
            $siswa->rekap = "H: $totalHadir | S: $totalSakit | I: $totalIzin | A: $totalAlpa";
        }

        return view('kehadiran.input', compact('kelas', 'tanggal', 'siswas', 'kehadiranHariIni', 'ta_aktif'));
    }

    // Proses Simpan Data Absen ke Database
    public function storeInput(Request $request, $kelas_id)
    {
        // Gembok Proteksi Saat Submit
        $user = auth()->user();
        $userRoles = is_array($user->role) ? $user->role : [];
        if (!in_array('Admin', $userRoles) && !in_array('Guru', $userRoles) && !in_array('Sekretaris', $userRoles)) {
            return back()->with('error', 'Akses Ditolak!');
        }

        // Gembok Keamanan TA
        $ta_aktif = TahunAjaran::where('is_active', true)->first();
        if (!$ta_aktif) return back()->with('error', 'Tidak ada Tahun Ajaran aktif.');

        $request->validate([
            'tanggal' => 'required|date',
            'status' => 'required|array'
        ]);

        $tanggal = $request->tanggal;

        foreach ($request->status as $siswa_id => $statusValue) {
            Kehadiran::updateOrCreate(
                [
                    'siswa_id' => $siswa_id,
                    'kelas_id' => $kelas_id,
                    'tanggal' => $tanggal,
                ],
                [
                    'status' => $statusValue
                ]
            );
        }

        return back()->with('success', 'Data kehadiran tanggal ' . date('d M Y', strtotime($tanggal)) . ' berhasil disimpan!');
    }

    // Fungsi Cetak Rekap PDF Bulanan
    public function exportPdf(Request $request, $kelas_id)
    {
        // Proteksi cetak PDF (Mencegah sekretaris kelas lain iseng mendownload)
        $user = auth()->user();
        $userRoles = is_array($user->role) ? $user->role : [];
        if (!in_array('Admin', $userRoles) && !in_array('Guru', $userRoles)) {
            $siswa = Siswa::where('nama_lengkap', $user->name)->first();
            if (!$siswa || $siswa->kelas_id != $kelas_id) {
                return abort(403, 'Akses Ditolak. Anda hanya bisa mencetak rekap kelas Anda sendiri.');
            }
        }

        $ta_aktif = TahunAjaran::where('is_active', true)->first();
        $kelas = Kelas::findOrFail($kelas_id);
        
        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');

        $siswas = Siswa::where('kelas_id', $kelas_id)->orderBy('nama_lengkap', 'asc')->get();

        $jumlahHari = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);

        foreach ($siswas as $siswa) {
            $absenBulanIni = Kehadiran::where('siswa_id', $siswa->id)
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

        $pdf = Pdf::loadView('kehadiran.rekap-pdf', compact('kelas', 'siswas', 'bulan', 'tahun', 'jumlahHari', 'ta_aktif'))->setPaper('a4', 'landscape');
        
        $namaFile = 'Rekap_Absen_Kelas_'.$kelas->nama_kelas.'_'.$bulan.'_'.$tahun.'.pdf';
        
        return $pdf->stream($namaFile); 
    }
}