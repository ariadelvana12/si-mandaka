<?php

namespace App\Http\Controllers;

use App\Models\TahunAjaran;
use Illuminate\Http\Request;

class TahunAjaranController extends Controller
{
    // Nampilin Halaman & Data
    public function index()
    {
        // Ambil semua data urut dari yang paling baru
        $tahunAjarans = TahunAjaran::orderBy('nama', 'desc')->orderBy('semester', 'desc')->get();
        return view('tahun-ajaran.index', compact('tahunAjarans'));
    }

    // Proses Tambah Data
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'semester' => 'required|in:Ganjil,Genap',
        ]);

        // Kalau ini data pertama kali yang dibuat, otomatis jadikan AKTIF
        $isActive = TahunAjaran::count() == 0 ? true : false;

        TahunAjaran::create([
            'nama' => $request->nama,
            'semester' => $request->semester,
            'is_active' => $isActive
        ]);

        return back()->with('success', 'Tahun Ajaran berhasil ditambahkan!');
    }

    // Proses Edit Data
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'semester' => 'required|in:Ganjil,Genap',
        ]);

        $tahunAjaran = TahunAjaran::findOrFail($id);
        $tahunAjaran->update([
            'nama' => $request->nama,
            'semester' => $request->semester,
        ]);

        return back()->with('success', 'Data berhasil diperbarui!');
    }

    // Proses Hapus Data
    public function destroy($id)
    {
        $tahunAjaran = TahunAjaran::findOrFail($id);
        
        // Mencegah penghapusan jika tahun ajaran sedang aktif
        if ($tahunAjaran->is_active) {
            return back()->with('error', 'Tahun ajaran yang sedang aktif tidak boleh dihapus!');
        }

        $tahunAjaran->delete();
        return back()->with('success', 'Tahun Ajaran berhasil dihapus!');
    }

    // Proses Set Aktif
    public function setAktif($id)
    {
        // 1. Matikan semua tahun ajaran dulu
        TahunAjaran::query()->update(['is_active' => false]);
        
        // 2. Aktifkan HANYA yang dipilih
        TahunAjaran::findOrFail($id)->update(['is_active' => true]);

        return back()->with('success', 'Tahun Ajaran berhasil diaktifkan!');
    }
}