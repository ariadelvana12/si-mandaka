<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\TahunAjaran; 
use Illuminate\Http\Request;
use App\Imports\SiswaImport;
use App\Exports\TemplateSiswaExport;
use Maatwebsite\Excel\Facades\Excel;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        // 1. Cek Tahun Ajaran Aktif
        $ta_aktif = TahunAjaran::where('is_active', true)->first();

        // JIKA TIDAK ADA TA AKTIF, KOSONGKAN DATA
        if (!$ta_aktif) {
            $siswas = collect(); // Bikin data kosong
            return view('siswa.index', compact('siswas'))->with('error', 'Silakan aktifkan Tahun Ajaran terlebih dahulu!');
        }

        // 2. QUERY DASAR: FILTER SISWA UNTUK TAHUN AJARAN TERSEBUT
        $query = Siswa::where('tahun_ajaran_id', $ta_aktif->id);

        // ==========================================
        // 🌟 LOGIKA HAK AKSES KHUSUS SISWA 🌟
        // ==========================================
        $user = auth()->user();
        $userRoles = is_array($user->role) ? $user->role : [];
        $isAdminOrGuru = in_array('Admin', $userRoles) || in_array('Guru', $userRoles);

        // Jika dia murni siswa (Bukan Admin/Guru), maka HANYA BISA LIHAT DATANYA SENDIRI
        if (!$isAdminOrGuru) {
            // 🌟 PERBAIKAN: Menggunakan LIKE dan trim() agar kebal terhadap spasi lebih dari Excel
            $query->where('nama_lengkap', 'LIKE', '%' . trim($user->name) . '%');
        }

        // Fitur Pencarian (Hanya berguna untuk Admin/Guru yang datanya banyak)
        if ($request->has('search') && $request->search != '') {
            $query->where(function($q) use ($request) {
                $q->where('nama_lengkap', 'like', '%' . $request->search . '%')
                  ->orWhere('nis', 'like', '%' . $request->search . '%');
            });
        }

        // Mengurutkan berdasarkan ID dari yang terkecil (sama persis dengan urutan baris di Excel)
        $siswas = $query->orderBy('id', 'asc')->paginate(10);
        $siswas->appends($request->all());

        return view('siswa.index', compact('siswas', 'ta_aktif', 'isAdminOrGuru'));
    }

    public function store(Request $request)
    {
        // 🌟 PROTEKSI: Siswa tidak boleh menambah data baru
        $userRoles = is_array(auth()->user()->role) ? auth()->user()->role : [];
        if (!in_array('Admin', $userRoles) && !in_array('Guru', $userRoles)) {
            return back()->with('error', 'Akses ditolak! Anda tidak memiliki izin untuk menambah data.');
        }

        $ta_aktif = TahunAjaran::where('is_active', true)->first();

        if (!$ta_aktif) {
            return back()->with('error', 'Gagal! Tidak ada Tahun Ajaran yang aktif. Silakan atur di menu Tahun Ajaran.');
        }

        $request->validate([
            'nis' => 'required|unique:siswas,nis',
            'nama_lengkap' => 'required',
            'jenis_kelamin' => 'required|in:L,P',
        ]);

        $dataSiswa = $request->all();
        $dataSiswa['tahun_ajaran_id'] = $ta_aktif->id;

        Siswa::create($dataSiswa);
        return back()->with('success', 'Data Siswa berhasil ditambahkan ke Tahun Ajaran ini!');
    }

    public function update(Request $request, $id)
    {
        // 🌟 CATATAN: Siswa BOLEH melakukan UPDATE untuk melengkapi datanya sendiri
        $request->validate([
            'nis' => 'required|unique:siswas,nis,'.$id,
            'nama_lengkap' => 'required',
            'jenis_kelamin' => 'required|in:L,P',
        ]);

        Siswa::findOrFail($id)->update($request->all());
        return back()->with('success', 'Data Siswa berhasil diperbarui!');
    }

    public function destroy($id)
    {
        // 🌟 PROTEKSI: Siswa tidak boleh menghapus data
        $userRoles = is_array(auth()->user()->role) ? auth()->user()->role : [];
        if (!in_array('Admin', $userRoles) && !in_array('Guru', $userRoles)) {
            return back()->with('error', 'Akses ditolak! Anda tidak memiliki izin untuk menghapus data.');
        }

        Siswa::findOrFail($id)->delete();
        return back()->with('success', 'Data Siswa berhasil dihapus!');
    }

    public function importExcel(Request $request)
    {
        // 🌟 PROTEKSI: Siswa tidak boleh import data
        $userRoles = is_array(auth()->user()->role) ? auth()->user()->role : [];
        if (!in_array('Admin', $userRoles) && !in_array('Guru', $userRoles)) {
            return back()->with('error', 'Akses ditolak! Anda tidak memiliki izin.');
        }

        $request->validate(['file' => 'required|mimes:xlsx,xls,csv|max:2048']);
        
        try {
            Excel::import(new SiswaImport, $request->file('file'));
            return back()->with('success', 'Data Siswa berhasil di-import dari Excel!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mengimport data. Pastikan format Excel sesuai template.');
        }
    }

    public function downloadTemplate()
    {
        return Excel::download(new TemplateSiswaExport, 'Template_Data_Siswa.xlsx');
    }

    // Fungsi Upload Berkas (Siswa BOLEH upload berkasnya sendiri)
    public function uploadBerkas(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);

        $rules = [
            'berkas_kk' => 'nullable|mimes:pdf,jpg,jpeg|max:500',
            'berkas_akta' => 'nullable|mimes:pdf,jpg,jpeg|max:500',
            'berkas_ijazah_sd' => 'nullable|mimes:pdf,jpg,jpeg|max:500',
            'berkas_ijazah_smp' => 'nullable|mimes:pdf,jpg,jpeg|max:500',
            'berkas_pasfoto' => 'nullable|mimes:pdf,jpg,jpeg|max:500',
        ];

        $request->validate($rules, [
            'mimes' => 'Format file harus PDF, JPG, atau JPEG!',
            'max' => 'Ukuran masing-masing file maksimal 500KB!'
        ]);

        $data = [];
        $path = 'berkas_siswa/' . $siswa->nis;

        if ($request->hasFile('berkas_kk')) {
            $data['berkas_kk'] = $request->file('berkas_kk')->store($path, 'public');
        }
        if ($request->hasFile('berkas_akta')) {
            $data['berkas_akta'] = $request->file('berkas_akta')->store($path, 'public');
        }
        if ($request->hasFile('berkas_ijazah_sd')) {
            $data['berkas_ijazah_sd'] = $request->file('berkas_ijazah_sd')->store($path, 'public');
        }
        if ($request->hasFile('berkas_ijazah_smp')) {
            $data['berkas_ijazah_smp'] = $request->file('berkas_ijazah_smp')->store($path, 'public');
        }
        if ($request->hasFile('berkas_pasfoto')) {
            $data['berkas_pasfoto'] = $request->file('berkas_pasfoto')->store($path, 'public');
        }

        if(!empty($data)){
            $siswa->update($data);
            return back()->with('success', 'Berkas pendukung berhasil diunggah dan disimpan!');
        }

        return back()->with('success', 'Tidak ada berkas baru yang dipilih.');
    }

    // Fungsi Simpan Geotag GPS (Siswa BOLEH simpan titik koordinatnya)
    public function updateGeotag(Request $request, $id)
    {
        $request->validate([
            'latitude' => 'required',
            'longitude' => 'required',
        ]);

        Siswa::findOrFail($id)->update([
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
        ]);

        return back()->with('success', 'Titik koordinat GPS berhasil disimpan!');
    }
}