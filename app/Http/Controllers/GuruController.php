<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;
use App\Imports\GuruImport;
use App\Exports\TemplateGuruExport;
use Maatwebsite\Excel\Facades\Excel;

class GuruController extends Controller
{
    public function index(Request $request)
    {
        $query = Guru::query();

        // Fitur Search
        if ($request->has('search') && $request->search != '') {
            $query->where('nama_lengkap', 'like', '%' . $request->search . '%')
                  ->orWhere('nip_nuptk', 'like', '%' . $request->search . '%');
        }

        // 🌟 PERBAIKAN: Default Pengurutan (Sort)
        if ($request->sort == 'terbaru') {
            $query->latest(); 
        } elseif ($request->sort == 'za') {
            $query->orderBy('nama_lengkap', 'desc');
        } else {
            // DEFAULT KINI BERDASARKAN ABJAD A-Z
            $query->orderBy('nama_lengkap', 'asc'); 
        }

        $gurus = $query->paginate(10)->appends($request->all());

        return view('guru.index', compact('gurus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required', 
            'jenis_kelamin' => 'required|in:L,P'
        ]);
        
        Guru::create($request->all());
        
        return back()->with('success', 'Data Guru berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_lengkap' => 'required', 
            'jenis_kelamin' => 'required|in:L,P'
        ]);
        
        Guru::findOrFail($id)->update($request->all());
        
        return back()->with('success', 'Data Guru berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Guru::findOrFail($id)->delete();
        return back()->with('success', 'Data Guru berhasil dihapus!');
    }

    public function importExcel(Request $request)
    {
        $request->validate(['file' => 'required|mimes:xlsx,xls,csv|max:2048']);
        
        // 🌟 PERBAIKAN: Tambahkan Try-Catch agar saat import gagal aplikasi tidak crash
        try {
            Excel::import(new GuruImport, $request->file('file'));
            return back()->with('success', 'Data Guru berhasil di-import dari Excel!');
        } catch (\Exception $e) {
            // Jika ingin debug saat error, ganti baris bawah dengan: dd($e->getMessage());
            return back()->with('error', 'Gagal mengimport. Silakan periksa kembali format file Excel Anda.');
        }
    }

    public function downloadTemplate()
    {
        return Excel::download(new TemplateGuruExport, 'Template_Data_Guru.xlsx');
    }
}