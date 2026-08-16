<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;

    // Masukkan SEMUA nama kolom di sini agar bisa di-save
    protected $fillable = [
        'nis', 'nisn', 'nama_lengkap', 'jenis_kelamin', 'kelas_id',
        'nama_panggilan', 'nik', 'tempat_lahir', 'tanggal_lahir', 'agama', 'kewarganegaraan',
        'anak_ke', 'status_anak', 'bahasa_sehari_hari', 
        'alamat', 'kelurahan', 'kecamatan', 'kabupaten', 'kode_pos', 'no_hp_siswa', 'jarak_sekolah', 'transportasi',
        'golongan_darah', 'riwayat_penyakit', 'tinggi_badan', 'berat_badan',
        'asal_sekolah', 'alamat_sekolah_asal', 'ijazah_sebelumnya',
        'tanggal_diterima', 'diterima_di_kelas', 'jalur_penerimaan',
        'nama_ayah', 'nik_ayah', 'ttl_ayah', 'pendidikan_ayah', 'pekerjaan_ayah', 'penghasilan_ayah', 'hp_ayah', 'status_ayah', 'alamat_ayah',
        'nama_ibu', 'nik_ibu', 'ttl_ibu', 'pendidikan_ibu', 'pekerjaan_ibu', 'penghasilan_ibu', 'hp_ibu', 'status_ibu', 'alamat_ibu',
        'nama_wali', 'hubungan_wali', 'nik_wali', 'pendidikan_wali', 'pekerjaan_wali', 'penghasilan_wali', 'hp_wali', 'alamat_wali',
        'kesenian', 'olahraga', 'organisasi', 'prestasi', 'berkas_kk', 'berkas_akta', 'berkas_ijazah_sd', 'berkas_ijazah_smp', 'berkas_pasfoto', 'latitude', 'longitude', 'tahun_ajaran_id'
        ];

    // Tambahkan fungsi relasi ini di bawah array $fillable
    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class);
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }
    
}