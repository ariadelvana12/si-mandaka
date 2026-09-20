<?php

namespace App\Http\Controllers;

use App\Models\MataPelajaran;
use App\Models\User;
use App\Models\Kelas;
use Illuminate\Http\Request;
use App\Imports\MataPelajaranImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TemplateMapelExport;

class MataPelajaranController extends Controller
{
   public function index(Request $request)
    {
        $query = MataPelajaran::with(['kelas']);

        if ($request->has('search') && $request->search != '') {
            $query->where('kode_mapel', 'like', '%' . $request->search . '%')
                  ->orWhere('nama_mapel', 'like', '%' . $request->search . '%');
        }

        // 1. Variabel ini (paginated) khusus untuk Tabel Master Mapel utama
        $mataPelajarans = $query->orderBy('nama_mapel', 'asc')->paginate(10);
        $mataPelajarans->appends($request->all());

        // 🌟 2. TAMBAHAN BARU: Variabel khusus untuk Tab "Atur Urutan Rapor"
        // Menggunakan whereHas('kelas') agar HANYA mapel yang sudah di-mapping yang ditarik,
        // dan menggunakan get() (tanpa paginate) agar SEMUA mapel muncul di form urutan.
        $mapelUrutan = MataPelajaran::whereHas('kelas')->orderBy('nama_mapel', 'asc')->get();

        $listGuru = User::where('role', 'like', '%guru%')->orderBy('name', 'asc')->get();
        $listKelas = Kelas::orderBy('nama_kelas', 'asc')->get()->unique('nama_kelas');
        
        // Dictionary untuk mempercepat pemanggilan nama guru di UI
        $guruDict = $listGuru->mapWithKeys(function ($item) {
            return [$item->id => $item->nama_lengkap ?? $item->name ?? $item->nama_guru];
        })->toArray();

        // 🌟 JANGAN LUPA: Tambahkan 'mapelUrutan' ke dalam compact
        return view('mata-pelajaran.index', compact('mataPelajarans', 'listGuru', 'listKelas', 'guruDict', 'mapelUrutan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_mapel' => 'required|unique:mata_pelajarans,kode_mapel',
            'nama_mapel' => 'required',
            'urutan_x'   => 'nullable|numeric',
            'urutan_xi'  => 'nullable|numeric',
            'urutan_xii' => 'nullable|numeric',
        ]);

        MataPelajaran::create($request->all());
        return back()->with('success', 'Master Mata Pelajaran berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kode_mapel' => 'required|unique:mata_pelajarans,kode_mapel,'.$id,
            'nama_mapel' => 'required',
            'urutan_x'   => 'nullable|numeric',
            'urutan_xi'  => 'nullable|numeric',
            'urutan_xii' => 'nullable|numeric',
        ]);

        MataPelajaran::findOrFail($id)->update($request->all());
        return back()->with('success', 'Data Mata Pelajaran berhasil diperbarui!');
    }

    // 🌟 FUNGSI BARU: Untuk menyimpan Mapping Guru ke Kelas
    public function updateMapping(Request $request, $id)
    {
        $mapel = MataPelajaran::findOrFail($id);
        $syncData = [];

        if ($request->has('mapping_guru')) {
            foreach ($request->mapping_guru as $kelasId => $guruId) {
                if (!empty($guruId)) {
                    $syncData[$kelasId] = ['guru_id' => $guruId];
                }
            }
        }

        $mapel->kelas()->sync($syncData);
        return back()->with('success', 'Mapping pengampu untuk mapel ' . $mapel->nama_mapel . ' berhasil disimpan!');
    }

    public function updateUrutan(Request $request)
    {
        if ($request->has('urutan_x')) {
            foreach ($request->urutan_x as $id => $urutan) MataPelajaran::where('id', $id)->update(['urutan_x' => $urutan]);
        }
        if ($request->has('urutan_xi')) {
            foreach ($request->urutan_xi as $id => $urutan) MataPelajaran::where('id', $id)->update(['urutan_xi' => $urutan]);
        }
        if ($request->has('urutan_xii')) {
            foreach ($request->urutan_xii as $id => $urutan) MataPelajaran::where('id', $id)->update(['urutan_xii' => $urutan]);
        }
        return back()->with('success', 'Urutan Cetak Rapor berhasil diperbarui!');
    }

    public function destroy($id)
    {
        MataPelajaran::findOrFail($id)->delete();
        return back()->with('success', 'Mata Pelajaran berhasil dihapus!');
    }

    public function importExcel(Request $request)
    {
        $request->validate(['file' => 'required|mimes:xlsx,xls,csv|max:2048']);
        try {
            Excel::import(new MataPelajaranImport, $request->file('file'));
            return back()->with('success', 'Data Mata Pelajaran berhasil di-import!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mengimport data. Cek format kolom!');
        }
    }
    
    public function downloadTemplate()
    {
        return Excel::download(new TemplateMapelExport, 'Template_Mata_Pelajaran.xlsx');
    }
}