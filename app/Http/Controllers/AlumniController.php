<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;

class AlumniController extends Controller
{
    // 1. Halaman Tampil Data Alumni
    public function index(Request $request)
    {
        $query = Alumni::query();
        
        if ($request->has('search') && $request->search != '') {
            $query->where('nama_lengkap', 'like', '%' . $request->search . '%')
                  ->orWhere('nis', 'like', '%' . $request->search . '%');
        }

        $alumnis = $query->latest()->paginate(10)->appends($request->all());
        
        // Cek TA Aktif
        $ta_aktif = TahunAjaran::where('is_active', true)->first();
        $kelasXII = collect();

        if ($ta_aktif) {
            // FILTER DIPERKETAT: Hanya mencari kelas yang DIAWALI dengan "XII" atau "12"
            $kelasXII = Kelas::where('tahun_ajaran_id', $ta_aktif->id)
                ->where(function($q) {
                    $q->where('nama_kelas', 'like', 'XII %')  
                      ->orWhere('nama_kelas', 'like', 'XII-%') 
                      ->orWhere('nama_kelas', 'like', '12 %')
                      ->orWhere('nama_kelas', 'like', '12-%')
                      ->orWhere('nama_kelas', 'XII')
                      ->orWhere('nama_kelas', '12');
                })->get();
        }

        return view('alumni.index', compact('alumnis', 'kelasXII', 'ta_aktif'));
    }

    // 2. Fungsi Eksekusi Tarik Data Kelas XII Massal
    public function tarikData(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required'
        ], [
            'kelas_id.required' => 'Pilih kelas XII terlebih dahulu!'
        ]);

        $kelas = Kelas::findOrFail($request->kelas_id);
        
        // Cari semua siswa yang ada di kelas yang dipilih
        $siswas = Siswa::where('kelas_id', $kelas->id)->get();

        if ($siswas->isEmpty()) {
            return back()->with('error', 'Gagal! Tidak ada siswa di kelas ' . $kelas->nama_kelas);
        }

        $berhasil = 0;

        foreach ($siswas as $siswa) {
            // Cek biar nggak dobel masuknya
            $cekAlumni = Alumni::where('siswa_id', $siswa->id)->orWhere('nis', $siswa->nis)->first();
            
            if (!$cekAlumni) {
                Alumni::create([
                    'siswa_id'      => $siswa->id,
                    'nis'           => $siswa->nis,
                    'nisn'          => $siswa->nisn,
                    'nama_lengkap'  => $siswa->nama_lengkap,
                    'jenis_kelamin' => $siswa->jenis_kelamin,
                    'tahun_lulus'   => date('Y'), 
                    'jurusan'       => $kelas->nama_kelas, 
                    'no_hp_aktif'   => $siswa->no_hp_siswa,
                    'alamat_sekarang' => $siswa->alamat,
                    'status_kegiatan' => 'Belum Ada Data'
                ]);

                // 🌟 PERBAIKAN PENTING: 
                // Kita TIDAK LAGI menghapus/men-null-kan tahun_ajaran_id.
                // Kita hanya mencopotnya dari kelas (agar mejanya kosong buat angkatan baru).
                // Dengan begini, datanya di Data Siswa (berdasarkan TA) TIDAK AKAN HILANG.
                $siswa->update([
                    'kelas_id' => null
                ]);

                $berhasil++;
            }
        }

        return back()->with('success', "Proses kelulusan selesai! $berhasil siswa dari kelas {$kelas->nama_kelas} berhasil disalin ke Data Alumni.");
    }

    // 4. Proses Batal Lulus / Hapus Data Alumni
    public function destroy($id)
    {
        $alumni = Alumni::findOrFail($id);

        // 1. Cari data asli siswa ini di tabel siswas
        $siswa = Siswa::find($alumni->siswa_id);
        
        if ($siswa) {
            // Cek Tahun Ajaran Aktif
            $ta_aktif = TahunAjaran::where('is_active', true)->first();
            
            // 2. Kembalikan dia ke daftar siswa aktif penuh
            $siswa->update([
                'tahun_ajaran_id' => $ta_aktif ? $ta_aktif->id : $siswa->tahun_ajaran_id,
            ]);
        }

        // 3. Hapus data alumninya
        $alumni->delete();

        return back()->with('success', 'Berhasil! Data Alumni dihapus.');
    }
    public function batalTarikData(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required'
        ]);

        $kelas = Kelas::findOrFail($request->kelas_id);
        
        // Cari semua alumni yang dulu ditarik dari kelas ini
        $alumnis = Alumni::where('jurusan', $kelas->nama_kelas)->get();

        if ($alumnis->isEmpty()) {
            return back()->with('error', 'Tidak ada data alumni yang ditemukan untuk kelas ' . $kelas->nama_kelas);
        }

        // 🌟 KUNCI PERBAIKAN: Ambil Tahun Ajaran Aktif
        $ta_aktif = TahunAjaran::where('is_active', true)->first();

        $berhasil = 0;
        foreach ($alumnis as $alumni) {
            $siswa = Siswa::find($alumni->siswa_id);
            
            if ($siswa) {
                // Kembalikan ke kelas asal DAN isi kembali Tahun Ajarannya
                $siswa->update([
                    'kelas_id' => $kelas->id,
                    'tahun_ajaran_id' => $ta_aktif ? $ta_aktif->id : null // <-- Ini yang bikin datanya muncul lagi!
                ]);
            }
            
            // Hapus data alumninya
            $alumni->delete();
            $berhasil++;
        }

        return back()->with('success', "Berhasil! $berhasil siswa dari kelas {$kelas->nama_kelas} telah dikembalikan ke Data Siswa.");
    }
}