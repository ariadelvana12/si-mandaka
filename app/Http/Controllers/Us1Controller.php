<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\TahunAjaran;

class Us1Controller extends Controller
{
    public function index(Request $request)
    {
        $ta_aktif = TahunAjaran::where('is_active', true)->first();

        if ($ta_aktif) {
            $kelasIds = Kelas::where('tahun_ajaran_id', $ta_aktif->id)
                ->where(function($q) {
                    $q->where('nama_kelas', 'LIKE', '%XII%')
                      ->orWhere('nama_kelas', 'LIKE', '%12%');
                })->pluck('id');

            $query = Siswa::with('kelas')->whereIn('kelas_id', $kelasIds);

            if ($request->has('search') && $request->search != '') {
                $query->where(function($q) use ($request) {
                    $q->where('nama_lengkap', 'like', '%' . $request->search . '%')
                      ->orWhere('nis', 'like', '%' . $request->search . '%');
                });
            }

            $siswas = $query->orderBy('kelas_id')->paginate(15)->appends($request->all());

            // 🌟 LOGIKA CERDAS: Hitung persentase kelengkapan data SUPER AKURAT (61 Kolom)
            $indikatorKelengkapan = [
                // Tab 1: Identitas
                'nama_lengkap', 'nama_panggilan', 'nis', 'nisn', 'nik', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'agama', 'kewarganegaraan',
                // Tab 2: Keluarga
                'anak_ke', 'status_anak', 'bahasa_sehari_hari',
                // Tab 3: Tempat Tinggal
                'alamat', 'kelurahan', 'kecamatan', 'kabupaten', 'kode_pos', 'no_hp_siswa', 'jarak_sekolah', 'transportasi',
                // Tab 4: Kesehatan
                'golongan_darah', 'riwayat_penyakit', 'tinggi_badan', 'berat_badan',
                // Tab 5: Pendidikan
                'asal_sekolah', 'alamat_sekolah_asal', 'ijazah_sebelumnya',
                // Tab 6: Penerimaan
                'tanggal_diterima', 'diterima_di_kelas', 'jalur_penerimaan',
                // Tab 7: Data Ayah
                'nama_ayah', 'nik_ayah', 'ttl_ayah', 'pendidikan_ayah', 'pekerjaan_ayah', 'penghasilan_ayah', 'hp_ayah', 'status_ayah', 'alamat_ayah',
                // Tab 8: Data Ibu
                'nama_ibu', 'nik_ibu', 'ttl_ibu', 'pendidikan_ibu', 'pekerjaan_ibu', 'penghasilan_ibu', 'hp_ibu', 'status_ibu', 'alamat_ibu',
                // Tab 9: Data Wali
                'nama_wali', 'hubungan_wali', 'nik_wali', 'pendidikan_wali', 'pekerjaan_wali', 'penghasilan_wali', 'hp_wali', 'alamat_wali',
                // Tab 10: Minat Bakat
                'kesenian', 'olahraga', 'organisasi', 'prestasi'
            ];

            $siswas->getCollection()->transform(function ($siswa) use ($indikatorKelengkapan) {
                $terisi = 0;
                foreach ($indikatorKelengkapan as $kolom) {
                    if (!empty($siswa->$kolom)) $terisi++;
                }
                $siswa->progress_us1 = round(($terisi / count($indikatorKelengkapan)) * 100);
                return $siswa;
            });

        } else {
            $siswas = collect();
        }

        return view('us1.index', compact('siswas', 'ta_aktif'));
    }

    // 🌟 FUNGSI UPDATE DATA LENGKAP (Sinkron dengan Data Siswa)
    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);
        
        // Simpan semua data yang diinput ke tabel Siswa
        $siswa->update($request->except(['_token', '_method']));

        return back()->with('success', 'Data identitas US-1 atas nama ' . $siswa->nama_lengkap . ' berhasil diperbarui dan disinkronkan!');
    }

    // 🌟 FUNGSI EXPORT EXCEL
    public function exportExcel()
    {
        $ta_aktif = TahunAjaran::where('is_active', true)->first();
        if (!$ta_aktif) return back()->with('error', 'Tidak ada Tahun Ajaran Aktif.');

        $kelasIds = Kelas::where('tahun_ajaran_id', $ta_aktif->id)
            ->where(function($q) {
                $q->where('nama_kelas', 'LIKE', '%XII%')->orWhere('nama_kelas', 'LIKE', '%12%');
            })->pluck('id');

        // Ambil semua data siswa tanpa pagination
        $siswas = Siswa::whereIn('kelas_id', $kelasIds)->orderBy('kelas_id')->orderBy('nama_lengkap')->get();

        return view('us1.export-excel', compact('siswas', 'ta_aktif'));
    }

    // 🌟 FUNGSI EXPORT PDF (Otomatis Print Landscape)
    public function exportPdf()
    {
        $ta_aktif = TahunAjaran::where('is_active', true)->first();
        if (!$ta_aktif) return back()->with('error', 'Tidak ada Tahun Ajaran Aktif.');

        $kelasIds = Kelas::where('tahun_ajaran_id', $ta_aktif->id)
            ->where(function($q) {
                $q->where('nama_kelas', 'LIKE', '%XII%')->orWhere('nama_kelas', 'LIKE', '%12%');
            })->pluck('id');

        $siswas = Siswa::whereIn('kelas_id', $kelasIds)->orderBy('kelas_id')->orderBy('nama_lengkap')->get();

        return view('us1.export-pdf', compact('siswas', 'ta_aktif'));
    }
}