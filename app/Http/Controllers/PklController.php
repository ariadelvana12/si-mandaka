<?php

namespace App\Http\Controllers;

use App\Models\Pkl;
use App\Models\Perusahaan;
use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\Request;
use App\Models\TahunAjaran;

class PklController extends Controller
{
    // 1. Tampil Daftar Perusahaan
    public function index(Request $request)
    {
        $query = Perusahaan::withCount('pkls');
        
        if ($request->has('search') && $request->search != '') {
            $query->where('nama_perusahaan', 'like', '%' . $request->search . '%');
        }

        $perusahaans = $query->latest()->paginate(10)->appends($request->all());
        
        return view('pkl.index', compact('perusahaans'));
    }

    // 2. Tambah Perusahaan Baru
    public function storePerusahaan(Request $request)
    {
        $request->validate(['nama_perusahaan' => 'required']);
        Perusahaan::create($request->all());
        return back()->with('success', 'Perusahaan berhasil ditambahkan!');
    }

    // 3. Tampil Daftar Kelas di Perusahaan Tertentu
   // 3. Tampil Daftar Kelas di Perusahaan Tertentu
    public function showKelas($perusahaan_id)
    {
        $perusahaan = Perusahaan::findOrFail($perusahaan_id);
        
        // Ambil kelas yang sudah ada siswa PKL di perusahaan ini
        $kelasIds = Pkl::where('perusahaan_id', $perusahaan_id)
                       ->join('siswas', 'pkls.siswa_id', '=', 'siswas.id')
                       ->pluck('siswas.kelas_id')
                       ->unique();
        
        $kelasMapped = Kelas::whereIn('id', $kelasIds)->get();
        
        // 🌟 PERBAIKAN: Hanya panggil kelas dari Tahun Ajaran yang AKTIF
        $ta_aktif = TahunAjaran::where('is_active', true)->first();
        
        if ($ta_aktif) {
            $semuaKelas = Kelas::where('tahun_ajaran_id', $ta_aktif->id)->orderBy('nama_kelas', 'asc')->get();
        } else {
            $semuaKelas = collect(); // Kosongkan jika tidak ada TA aktif
        }

        return view('pkl.kelas', compact('perusahaan', 'kelasMapped', 'semuaKelas'));
    }

    // 4. Tampil Siswa PKL per Kelas & Perusahaan
    // 4. Tampil Siswa PKL per Kelas & Perusahaan (Dengan Search & Pagination)
    public function showSiswa(Request $request, $perusahaan_id, $kelas_id)
    {
        $perusahaan = Perusahaan::findOrFail($perusahaan_id);
        $kelas = Kelas::findOrFail($kelas_id);
        
        $query = Pkl::with('siswa')
                   ->where('perusahaan_id', $perusahaan_id)
                   ->whereHas('siswa', function($q) use($kelas_id) {
                       $q->where('kelas_id', $kelas_id);
                   });
                   
        // Fitur Pencarian (Berdasarkan Nama atau NIS)
        if ($request->has('search') && $request->search != '') {
            $query->whereHas('siswa', function($q) use($request) {
                $q->where('nama_lengkap', 'like', '%' . $request->search . '%')
                  ->orWhere('nis', 'like', '%' . $request->search . '%');
            });
        }

        // Pagination 10 data per halaman
        $pkls = $query->paginate(10)->appends($request->all());
                   
        // Siswa di kelas ini yang belum masuk PKL manapun (untuk Modal Tambah Manual)
        $siswaTersedia = \App\Models\Siswa::where('kelas_id', $kelas_id)
                              ->whereNotIn('id', Pkl::pluck('siswa_id'))
                              ->get();

        return view('pkl.siswa', compact('perusahaan', 'kelas', 'pkls', 'siswaTersedia'));
    }

    // 5. Tambah Mapping Siswa ke PKL
    public function storeMapping(Request $request)
    {
        $request->validate(['siswa_id' => 'required', 'perusahaan_id' => 'required']);

        Pkl::create([
            'siswa_id' => $request->siswa_id,
            'perusahaan_id' => $request->perusahaan_id,
        ]);

        return back()->with('success', 'Siswa berhasil dimasukkan ke daftar PKL Perusahaan ini!');
    }

    // 6. Update Form Spesifik PKL (Baju, Penyakit, dll)
    public function updatePkl(Request $request, $id)
    {
        $pkl = Pkl::findOrFail($id);
        $data = $request->except(['_token', '_method', 'foto']);

        if ($request->hasFile('foto')) {
            $request->validate(['foto' => 'mimes:jpg,jpeg,png|max:500']);
            $data['foto'] = $request->file('foto')->store('foto_pkl', 'public');
        }

        $pkl->update($data);
        return back()->with('success', 'Data formulir PKL Siswa berhasil diperbarui!');
    }

    // 7. Hapus Siswa dari PKL Perusahaan
    public function destroyPkl($id)
    {
        Pkl::findOrFail($id)->delete();
        return back()->with('success', 'Siswa dihapus dari daftar PKL perusahaan ini!');
    }
    // 8. Tarik Semua Siswa Satu Kelas Secara Massal (SINKRONISASI)
    public function tarikKelas(Request $request, $perusahaan_id)
    {
        $request->validate(['kelas_id' => 'required']);
        $kelas = Kelas::findOrFail($request->kelas_id);
        
        // Cari siswa yang duduk di kelas ini, TAPI belum masuk ke tabel PKL mana pun
        $siswas = Siswa::where('kelas_id', $kelas->id)
                       ->whereNotIn('id', Pkl::pluck('siswa_id'))
                       ->get();

        if ($siswas->isEmpty()) {
            return back()->with('error', 'Gagal! Kelas kosong atau semua siswa di kelas ini sudah di-mapping ke perusahaan lain.');
        }

        $berhasil = 0;
        foreach ($siswas as $siswa) {
            Pkl::create([
                'siswa_id' => $siswa->id,
                'perusahaan_id' => $perusahaan_id,
            ]);
            $berhasil++;
        }

        // Arahkan langsung ke halaman siswa di perusahaan tersebut
        return redirect("/pkl/{$perusahaan_id}/kelas/{$kelas->id}")
               ->with('success', "Sinkronisasi berhasil! $berhasil siswa dari kelas {$kelas->nama_kelas} otomatis masuk ke perusahaan ini.");
    }
    // 9. Hapus Massal Mapping Kelas dari Perusahaan
    public function hapusKelasMapping($perusahaan_id, $kelas_id)
    {
        // Cari semua ID siswa yang duduk di kelas tersebut
        $siswaIds = Siswa::where('kelas_id', $kelas_id)->pluck('id');
        
        // Hapus mapping PKL mereka HANYA di perusahaan ini
        Pkl::where('perusahaan_id', $perusahaan_id)
           ->whereIn('siswa_id', $siswaIds)
           ->delete();
           
        return back()->with('success', 'Mapping seluruh siswa dari kelas tersebut berhasil dihapus dari perusahaan ini!');
    }
    // 11. Hapus Mapping Siswa secara Massal (Checkbox)
    public function destroyMassal(Request $request, $perusahaan_id, $kelas_id)
    {
        if(!$request->has('pkl_ids')) {
            return back()->with('error', 'Pilih minimal satu siswa untuk dihapus!');
        }

        Pkl::whereIn('id', $request->pkl_ids)->delete();
        
        return back()->with('success', count($request->pkl_ids) . ' Data mapping siswa berhasil dihapus!');
    }
}