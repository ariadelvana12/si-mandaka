<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class TemplateSiswaExport implements FromArray, WithHeadings
{
    public function headings(): array
    {
        return [
            // Identitas Utama
            'nis', 'nisn', 'nama_lengkap', 'jenis_kelamin', 'nama_panggilan', 'nik', 'tempat_lahir', 'tanggal_lahir', 'agama', 'kewarganegaraan',
            // Keluarga
            'anak_ke', 'status_anak', 'bahasa_sehari_hari', 
            // Tempat Tinggal
            'alamat', 'kelurahan', 'kecamatan', 'kabupaten', 'kode_pos', 'no_hp_siswa', 'jarak_sekolah', 'transportasi',
            // Kesehatan
            'golongan_darah', 'riwayat_penyakit', 'tinggi_badan', 'berat_badan',
            // Pendidikan
            'asal_sekolah', 'alamat_sekolah_asal', 'ijazah_sebelumnya',
            // Penerimaan
            'tanggal_diterima', 'diterima_di_kelas', 'jalur_penerimaan',
            // Ayah
            'nama_ayah', 'nik_ayah', 'ttl_ayah', 'pendidikan_ayah', 'pekerjaan_ayah', 'penghasilan_ayah', 'hp_ayah', 'status_ayah', 'alamat_ayah',
            // Ibu
            'nama_ibu', 'nik_ibu', 'ttl_ibu', 'pendidikan_ibu', 'pekerjaan_ibu', 'penghasilan_ibu', 'hp_ibu', 'status_ibu', 'alamat_ibu',
            // Wali
            'nama_wali', 'hubungan_wali', 'nik_wali', 'pendidikan_wali', 'pekerjaan_wali', 'penghasilan_wali', 'hp_wali', 'alamat_wali',
            // Minat & Bakat
            'kesenian', 'olahraga', 'organisasi', 'prestasi'
        ];
    }

    public function array(): array
    {
        return [
            [
                // Contoh Data Dummy Baris 1
                '23241001', '0061234567', 'Ahmad Budiman', 'L', 'Ahmad', '3204000000000001', 'Bandung', '2006-08-17', 'Islam', 'WNI',
                '1', 'Kandung', 'Sunda',
                'Jl. Raya Cicalengka No. 10', 'Cicalengka Kulon', 'Cicalengka', 'Bandung', '40395', '081234567890', '2 Km', 'Sepeda Motor',
                'O', '-', '165', '55',
                'SMPN 1 Cicalengka', 'Jl. Cicalengka', '12-06-2023 / DN-02 1234567',
                '2023-07-15', 'X RPL 1', 'Zonasi',
                'Budi Santoso', '3204000000000002', 'Bandung, 1980-05-10', 'SMA', 'Wiraswasta', 'Rp 4.000.000', '081200001111', 'Hidup', 'Jl. Raya Cicalengka No. 10',
                'Siti Aminah', '3204000000000003', 'Bandung, 1982-12-12', 'SMP', 'Ibu Rumah Tangga', '-', '081200002222', 'Hidup', 'Jl. Raya Cicalengka No. 10',
                '-', '-', '-', '-', '-', '-', '-', '-',
                'Bermain Gitar', 'Futsal', 'Pramuka', 'Juara 1 Futsal Antar Kelas'
            ],
            // Kamu bisa sisakan baris kosong selanjutnya
        ];
    }
}