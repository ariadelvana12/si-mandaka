<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use Illuminate\Validation\Rule;
use App\Models\Guru; // <--- Sudah benar ditambahkan

class KelasController extends Controller
{
    // Tampil Data, Search, & Pagination
    public function index(Request $request)
    {
        // Cek Tahun Ajaran Aktif
        $ta_aktif = TahunAjaran::where('is_active', true)->first();

        // Jika tidak ada TA aktif, kembalikan tampilan kosong dengan pesan error
        if (!$ta_aktif) {
            $dataKelas = collect(); // Bikin data kosong
            return view('kelas.index', compact('dataKelas'))->with('error', 'Silakan aktifkan Tahun Ajaran terlebih dahulu!');
        }

        // 🌟 PERBAIKAN: Tambahkan with('waliKelas') agar tidak berat saat meload relasi di tabel
        $query = Kelas::with('waliKelas')->withCount('siswas')->where('tahun_ajaran_id', $ta_aktif->id);

        if ($request->has('search') && $request->search != '') {
            $query->where('nama_kelas', 'like', '%' . $request->search . '%');
        }

        // Urutkan berdasarkan Abjad Nama Kelas (A-Z)
        $dataKelas = $query->orderBy('nama_kelas', 'asc')->paginate(10);
        
        $dataKelas->appends($request->all());

        // 🌟 BARU: Ambil semua data guru (urut abjad) untuk ditampilkan di Dropdown form tambah/edit
        $gurus = Guru::orderBy('nama_lengkap', 'asc')->get();

        // 🌟 PERBAIKAN: Sertakan variabel $gurus ke dalam view
        return view('kelas.index', compact('dataKelas', 'ta_aktif', 'gurus'));
    }

    // Proses Tambah Data
    public function store(Request $request)
    {
        $ta_aktif = TahunAjaran::where('is_active', true)->first();

        if (!$ta_aktif) {
            return back()->with('error', 'Gagal! Tidak ada Tahun Ajaran yang aktif.');
        }

        // VALIDASI
        $request->validate([
            'nama_kelas' => [
                'required',
                'string',
                'max:255',
                Rule::unique('kelas')->where(function ($query) use ($ta_aktif) {
                    return $query->where('tahun_ajaran_id', $ta_aktif->id);
                })
            ],
            // 🌟 BARU: Validasi agar wali_kelas_id yang diinput benar-benar ada di tabel gurus
            'wali_kelas_id' => 'nullable|exists:gurus,id',
        ], [
            'nama_kelas.unique' => 'Gagal! Kelas dengan nama ini sudah ada di Tahun Ajaran yang sedang aktif.'
        ]);

        $dataKelas = $request->all();
        $dataKelas['tahun_ajaran_id'] = $ta_aktif->id;

        Kelas::create($dataKelas);

        return back()->with('success', 'Kelas berhasil ditambahkan untuk Tahun Ajaran ini!');
    }

    // Proses Update Data
    public function update(Request $request, $id)
    {
        $kelas = Kelas::findOrFail($id);

        // VALIDASI
        $request->validate([
            'nama_kelas' => [
                'required',
                'string',
                'max:255',
                Rule::unique('kelas')->where(function ($query) use ($kelas) {
                    return $query->where('tahun_ajaran_id', $kelas->tahun_ajaran_id);
                })->ignore($kelas->id)
            ],
            // 🌟 BARU: Validasi saat update wali kelas
            'wali_kelas_id' => 'nullable|exists:gurus,id',
        ], [
            'nama_kelas.unique' => 'Nama Kelas ini sudah digunakan di Tahun Ajaran ini!'
        ]);

        $kelas->update($request->all());

        return back()->with('success', 'Data Kelas berhasil diperbarui!');
    }

    // Proses Hapus Data
    public function destroy($id)
    {
        Kelas::findOrFail($id)->delete();
        return back()->with('success', 'Data Kelas berhasil dihapus!');
    }

    // Tampilkan Halaman Mapping
    public function mapping($id)
    {
        $kelas = Kelas::findOrFail($id);

        // Urutkan siswa di dalam kelas berdasarkan ID (sesuai urutan import Excel)
        $siswaDiKelas = Siswa::where('kelas_id', $id)->orderBy('id', 'asc')->get();

        // Urutkan siswa yang tersedia berdasarkan ID (sesuai urutan import Excel)
        $siswaTersedia = Siswa::whereNull('kelas_id')->orderBy('id', 'asc')->get();

        return view('kelas.mapping', compact('kelas', 'siswaDiKelas', 'siswaTersedia'));
    }

    // Proses Simpan Centangan Siswa ke Kelas
    public function storeMapping(Request $request, $id)
    {
        $request->validate([
            'siswa_ids' => 'required|array',
        ], [
            'siswa_ids.required' => 'Pilih minimal satu siswa untuk dimasukkan!'
        ]);

        // Masukkan semua siswa yang dicentang ke kelas ini
        Siswa::whereIn('id', $request->siswa_ids)->update(['kelas_id' => $id]);

        return back()->with('success', 'Siswa berhasil ditambahkan ke kelas!');
    }

    // Proses Keluarkan Siswa dari Kelas
    public function removeMapping($id, $siswa_id)
    {
        $siswa = Siswa::where('id', $siswa_id)->where('kelas_id', $id)->firstOrFail();
        
        // Ubah status kelas_id nya jadi kosong lagi
        $siswa->update(['kelas_id' => null]);

        return back()->with('success', 'Siswa berhasil dikeluarkan dari kelas!');
    }
}