<?php

namespace App\Http\Controllers;

use App\Models\MataPelajaran;
use Illuminate\Http\Request;
use App\Imports\MataPelajaranImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TemplateMapelExport;

class MataPelajaranController extends Controller
{
    // Tampil Data, Search, & Pagination
    public function index(Request $request)
    {
        $query = MataPelajaran::query();

        // Fitur Pencarian (Search)
        if ($request->has('search') && $request->search != '') {
            $query->where('kode_mapel', 'like', '%' . $request->search . '%')
                  ->orWhere('nama_mapel', 'like', '%' . $request->search . '%');
        }

        // 🌟 PERBAIKAN: Mengurutkan berdasarkan Abjad Nama Mapel (A-Z)
        $mataPelajarans = $query->orderBy('nama_mapel', 'asc')->paginate(10);
        
        // Mempertahankan query search saat pindah halaman
        $mataPelajarans->appends($request->all());

        return view('mata-pelajaran.index', compact('mataPelajarans'));
    }

    // Tambah Data
    public function store(Request $request)
    {
        $request->validate([
            'kode_mapel' => 'required|unique:mata_pelajarans,kode_mapel',
            'nama_mapel' => 'required',
        ], [
            'kode_mapel.unique' => 'Kode Mata Pelajaran sudah digunakan!'
        ]);

        MataPelajaran::create($request->all());

        return back()->with('success', 'Mata Pelajaran berhasil ditambahkan!');
    }

    // Update Data
    public function update(Request $request, $id)
    {
        $request->validate([
            'kode_mapel' => 'required|unique:mata_pelajarans,kode_mapel,'.$id,
            'nama_mapel' => 'required',
        ]);

        $mapel = MataPelajaran::findOrFail($id);
        $mapel->update($request->all());

        return back()->with('success', 'Mata Pelajaran berhasil diperbarui!');
    }

    // Hapus Data
    public function destroy($id)
    {
        MataPelajaran::findOrFail($id)->delete();
        return back()->with('success', 'Mata Pelajaran berhasil dihapus!');
    }

    // Fitur Import Excel
    public function importExcel(Request $request)
    {
        // 1. Validasi file harus excel/csv dan maksimal 2MB
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:2048'
        ], [
            'file.mimes' => 'Format file harus .xlsx atau .csv!',
            'file.max' => 'Ukuran file maksimal 2MB!'
        ]);

        try {
            // 2. Proses eksekusi import
            Excel::import(new MataPelajaranImport, $request->file('file'));
            
            return back()->with('success', 'Data Mata Pelajaran berhasil di-import dari Excel!');
        } catch (\Exception $e) {
            // 3. Kalau ada error di Excel-nya (misal salah format kolom)
            // 🌟 PERBAIKAN: Diseragamkan notifikasinya dengan controller lain
            return back()->with('error', 'Gagal mengimport data. Pastikan format kolom Excel Anda benar: kode_mapel | nama_mapel.');
        }
    }
    
    // Fitur Download Template Excel
    public function downloadTemplate()
    {
        return Excel::download(new TemplateMapelExport, 'Template_Mata_Pelajaran.xlsx');
    }
}