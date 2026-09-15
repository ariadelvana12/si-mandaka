<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\User;
use Illuminate\Http\Request;

class PembelajaranController extends Controller
{
    public function index(Request $request)
    {
        // 1. Ambil daftar semua kelas dan guru untuk dropdown
        $listKelas = Kelas::orderBy('nama_kelas', 'asc')->get();
        $listGuru = User::where('role', 'like', '%guru%')->orderBy('name', 'asc')->get();
        
        $kelasAktif = null;
        $mataPelajarans = collect();

        // 2. Jika admin sudah memilih kelas, tampilkan form mapping-nya
        if ($request->has('kelas_id') && $request->kelas_id != '') {
            $kelasAktif = Kelas::with('mataPelajarans')->findOrFail($request->kelas_id);
            // Ambil semua mapel, urutkan berdasarkan nama
            $mataPelajarans = MataPelajaran::orderBy('nama_mapel', 'asc')->get();
        }

        return view('pembelajaran.index', compact('listKelas', 'listGuru', 'kelasAktif', 'mataPelajarans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'guru_mapel' => 'nullable|array' // Array berisi [mapel_id => guru_id]
        ]);

        $kelas = Kelas::findOrFail($request->kelas_id);
        $syncData = [];

        // 3. Susun data untuk disimpan ke tabel pivot kelas_mata_pelajaran
        if ($request->has('guru_mapel')) {
            foreach ($request->guru_mapel as $mapelId => $guruId) {
                // Hanya simpan jika dropdown Guru dipilih (tidak kosong)
                if (!empty($guruId)) {
                    $syncData[$mapelId] = ['guru_id' => $guruId];
                }
            }
        }

        // 4. Sync ke database (Otomatis menghapus yang tidak diceklis/dipilih, dan menambah yang baru)
        $kelas->mataPelajarans()->sync($syncData);

        return back()->with('success', 'Mapping Pembelajaran untuk Kelas ' . $kelas->nama_kelas . ' berhasil disimpan!');
    }
}