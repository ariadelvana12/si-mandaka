<?php

namespace App\Imports;

use App\Models\Siswa;
use App\Models\TahunAjaran; // <- Wajib untuk manggil Database Tahun Ajaran
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class SiswaImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        // Pengecekan agar tidak terjadi error jika kolom wajib Excel (seperti nis) kosong
        if (!isset($row['nis']) || $row['nis'] == null) {
            return null;
        }

        // 1. Tarik Tahun Ajaran yang sedang Aktif
        $ta_aktif = TahunAjaran::where('is_active', true)->first();

        // Siapkan kumpulan 60+ data yang diambil dari kolom Excel
        $dataSiswa = [
            // 2. OTOMATIS TEMPELKAN ID TAHUN AJARAN
            'tahun_ajaran_id' => $ta_aktif ? $ta_aktif->id : null, 
            
            'nisn' => $row['nisn'] ?? null,
            'nama_lengkap' => $row['nama_lengkap'] ?? '-',
            
            // 3. GUNAKAN FUNGSI PENERJEMAH OTOMATIS UNTUK JENIS KELAMIN
            'jenis_kelamin' => $this->formatJenisKelamin($row['jenis_kelamin'] ?? null),
            
            'nama_panggilan' => $row['nama_panggilan'] ?? null,
            'nik' => $row['nik'] ?? null,
            'tempat_lahir' => $row['tempat_lahir'] ?? null,
            'tanggal_lahir' => $row['tanggal_lahir'] ?? null,
            'agama' => $row['agama'] ?? null,
            'kewarganegaraan' => $row['kewarganegaraan'] ?? 'WNI',
            'anak_ke' => $row['anak_ke'] ?? null,
            'status_anak' => $row['status_anak'] ?? null,
            'bahasa_sehari_hari' => $row['bahasa_sehari_hari'] ?? null,
            'alamat' => $row['alamat'] ?? null,
            'kelurahan' => $row['kelurahan'] ?? null,
            'kecamatan' => $row['kecamatan'] ?? null,
            'kabupaten' => $row['kabupaten'] ?? null,
            'kode_pos' => $row['kode_pos'] ?? null,
            'no_hp_siswa' => $row['no_hp_siswa'] ?? null,
            'jarak_sekolah' => $row['jarak_sekolah'] ?? null,
            'transportasi' => $row['transportasi'] ?? null,
            'golongan_darah' => $row['golongan_darah'] ?? null,
            'riwayat_penyakit' => $row['riwayat_penyakit'] ?? null,
            'tinggi_badan' => $row['tinggi_badan'] ?? null,
            'berat_badan' => $row['berat_badan'] ?? null,
            'asal_sekolah' => $row['asal_sekolah'] ?? null,
            'alamat_sekolah_asal' => $row['alamat_sekolah_asal'] ?? null,
            'ijazah_sebelumnya' => $row['ijazah_sebelumnya'] ?? null,
            'tanggal_diterima' => $row['tanggal_diterima'] ?? null,
            'diterima_di_kelas' => $row['diterima_di_kelas'] ?? null,
            'jalur_penerimaan' => $row['jalur_penerimaan'] ?? null,
            
            'nama_ayah' => $row['nama_ayah'] ?? null,
            'nik_ayah' => $row['nik_ayah'] ?? null,
            'ttl_ayah' => $row['ttl_ayah'] ?? null,
            'pendidikan_ayah' => $row['pendidikan_ayah'] ?? null,
            'pekerjaan_ayah' => $row['pekerjaan_ayah'] ?? null,
            'penghasilan_ayah' => $row['penghasilan_ayah'] ?? null,
            'hp_ayah' => $row['hp_ayah'] ?? null,
            'status_ayah' => $row['status_ayah'] ?? null,
            'alamat_ayah' => $row['alamat_ayah'] ?? null,
            
            'nama_ibu' => $row['nama_ibu'] ?? null,
            'nik_ibu' => $row['nik_ibu'] ?? null,
            'ttl_ibu' => $row['ttl_ibu'] ?? null,
            'pendidikan_ibu' => $row['pendidikan_ibu'] ?? null,
            'pekerjaan_ibu' => $row['pekerjaan_ibu'] ?? null,
            'penghasilan_ibu' => $row['penghasilan_ibu'] ?? null,
            'hp_ibu' => $row['hp_ibu'] ?? null,
            'status_ibu' => $row['status_ibu'] ?? null,
            'alamat_ibu' => $row['alamat_ibu'] ?? null,
            
            'nama_wali' => $row['nama_wali'] ?? null,
            'hubungan_wali' => $row['hubungan_wali'] ?? null,
            'nik_wali' => $row['nik_wali'] ?? null,
            'pendidikan_wali' => $row['pendidikan_wali'] ?? null,
            'pekerjaan_wali' => $row['pekerjaan_wali'] ?? null,
            'penghasilan_wali' => $row['penghasilan_wali'] ?? null,
            'hp_wali' => $row['hp_wali'] ?? null,
            'alamat_wali' => $row['alamat_wali'] ?? null,
            
            'kesenian' => $row['kesenian'] ?? null,
            'olahraga' => $row['olahraga'] ?? null,
            'organisasi' => $row['organisasi'] ?? null,
            'prestasi' => $row['prestasi'] ?? null,
        ];

        // Cek apakah NIS ini sudah ada di database
        $siswa = Siswa::where('nis', $row['nis'])->first();

        if ($siswa) {
            // Kalau ada, perbarui data yang lama (Update) termasuk Tahun Ajaran Aktifnya
            $siswa->update($dataSiswa);
            return null;
        }

        // Kalau belum ada, masukkan NIS-nya ke dalam array dan buat data baru (Create)
        $dataSiswa['nis'] = $row['nis'];
        return new Siswa($dataSiswa);
    }

    /**
     * FUNGSI PENERJEMAH OTOMATIS JENIS KELAMIN
     * Mengubah berbagai jenis input teks dari Excel menjadi 'L' atau 'P'
     */
    private function formatJenisKelamin($jk)
    {
        // Jika kosong, berikan nilai default (misalnya 'L')
        if (!$jk) return 'L';
        
        // Ubah ke huruf kecil semua dan hapus spasi di awal/akhir
        $jk = strtolower(trim($jk)); 
        
        // Daftar kata yang dianggap Laki-laki
        if (in_array($jk, ['l', 'laki-laki', 'laki - laki', 'laki', 'pria', 'cowok'])) {
            return 'L';
        } 
        // Daftar kata yang dianggap Perempuan
        elseif (in_array($jk, ['p', 'perempuan', 'wanita', 'cewek'])) {
            return 'P';
        }
        
        // Jika ketikan di Excel sama sekali tidak dikenali, kembalikan 'L' sebagai default
        return 'L'; 
    }
}