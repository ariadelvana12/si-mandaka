<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelengkapan Rapor - {{ $siswa->nama_lengkap ?? $siswa->nama }}</title>
    <style>
        body { font-family: 'Times New Roman', Times, serif; font-size: 12pt; color: #000; line-height: 1.4; }
        .page-break { page-break-after: always; }
        .center { text-align: center; }
        .bold { font-weight: bold; }
        
        /* Utility */
        .mt-1 { margin-top: 10px; } .mt-2 { margin-top: 20px; } .mt-4 { margin-top: 40px; }
        .mb-1 { margin-bottom: 10px; } .mb-2 { margin-bottom: 20px; } .mb-4 { margin-bottom: 40px; }
        
        /* Box Styling untuk Cover */
        .box-cover { border: 2px solid #000; padding: 10px 20px; display: inline-block; width: 60%; font-size: 14pt; margin-top: 5px; }
        
        /* Tabel Umum */
        table { width: 100%; border-collapse: collapse; }
        
        /* Tabel Profil & Biodata */
        .tabel-profil td, .tabel-biodata td { padding: 4px 0; vertical-align: top; }
        .tabel-profil td:nth-child(1) { width: 30%; }
        .tabel-profil td:nth-child(2) { width: 3%; }
        
        /* Tabel Mutasi (Garis) */
        .tabel-garis { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .tabel-garis th, .tabel-garis td { border: 1px solid #000; padding: 8px; text-align: left; vertical-align: top; }
        .tabel-garis th { text-align: center; font-weight: bold; }
    </style>
</head>
<body>

<!-- ======================================================= -->
    <!-- HALAMAN 1 : COVER DEPAN (DINAMIS DARI PENGATURAN) -->
    <!-- ======================================================= -->
    <!-- 🌟 PERBAIKAN: Padding-top ditingkatkan agar konten turun ke tengah vertikal -->
    <div class="center" style="padding-top: 70px;">
        
        <!-- 1. Logo Atas (Tut Wuri / Dinas) -->
        <div style="margin-bottom: 20px;">
            @php
                $pathAtas = !empty($sekolah->logo_atas) ? public_path($sekolah->logo_atas) : public_path('images/tutwuri.png');
                $base64Atas = '';
                if(file_exists($pathAtas)) {
                    $base64Atas = 'data:image/' . pathinfo($pathAtas, PATHINFO_EXTENSION) . ';base64,' . base64_encode(file_get_contents($pathAtas));
                }
            @endphp
            
            @if($base64Atas)
                <img src="{{ $base64Atas }}" style="width: 110px; height: auto;">
            @endif
        </div>
        
        <!-- 2. Teks Judul Cover -->
        <div style="font-weight: bold; font-size: 15pt; line-height: 1.3; text-transform: uppercase;">
            {!! nl2br(e($sekolah->teks_judul_cover ?? "RAPOR\nSEKOLAH MENENGAH KEJURUAN\n( SMK )")) !!}
        </div>
        
        <!-- 3. Logo Tengah (Logo Sekolah / Yayasan) -->
        <div style="margin-top: 30px; margin-bottom: 30px;">
            @php
                $pathTengah = !empty($sekolah->logo_tengah) ? public_path($sekolah->logo_tengah) : public_path('images/logosekolah.png');
                $base64Tengah = '';
                if(file_exists($pathTengah)) {
                    $base64Tengah = 'data:image/' . pathinfo($pathTengah, PATHINFO_EXTENSION) . ';base64,' . base64_encode(file_get_contents($pathTengah));
                }
            @endphp
            
            @if($base64Tengah)
                <img src="{{ $base64Tengah }}" style="width: 140px; height: auto;">
            @endif
        </div>
        
        <!-- Kotak Nama Siswa -->
        <div style="margin-top: 20px;">
            <p style="font-size: 12pt; font-weight: bold; margin-bottom: 3px;">Nama Peserta Didik</p>
            <div class="box-cover bold" style="margin: 0 auto;">{{ strtoupper($siswa->nama_lengkap ?? $siswa->nama ?? '-') }}</div>
        </div>
        
        <!-- Kotak NISN -->
        <div style="margin-top: 20px;">
            <p style="font-size: 12pt; font-weight: bold; margin-bottom: 3px;">NISN / NIS</p>
            <div class="box-cover bold" style="margin: 0 auto;">{{ $siswa->nisn ?? '-' }} / {{ $siswa->nis ?? '-' }}</div>
        </div>
        
        <!-- 4. Teks Kementerian Bawah -->
        <!-- 🌟 PERBAIKAN: Margin disesuaikan agar footer tidak menabrak batas bawah kertas -->
        <div style="margin-top: 60px; font-weight: bold; font-size: 13pt; text-transform: uppercase; line-height: 1.3;">
            {!! nl2br(e($sekolah->kementerian_teks ?? "KEMENTERIAN PENDIDIKAN, KEBUDAYAAN,\nRISET DAN TEKNOLOGI\nREPUBLIK INDONESIA")) !!}
        </div>
    </div>

    <div class="page-break"></div>

    <!-- ======================================================= -->
    <!-- HALAMAN 2 : PROFIL SEKOLAH -->
    <!-- ======================================================= -->
    <div class="center" style="padding-top: 20px; margin-bottom: 40px;">
        <h2 style="font-size: 16pt; margin-bottom: 5px;">RAPOR</h2>
        <h2 style="font-size: 16pt; margin-top: 0;">{{ strtoupper($sekolah->nama_sekolah ?? 'SMPN 1 INDONESIA') }}</h2>
    </div>

    <div style="padding: 0 40px;">
        <table class="tabel-profil">
            <tr><td>Nama Sekolah</td><td>:</td><td class="bold">{{ $sekolah->nama_sekolah ?? 'SMPN 1 INDONESIA' }}</td></tr>
            <tr><td>NPSN</td><td>:</td><td>{{ $sekolah->npsn ?? '20234567' }}</td></tr>
            <tr><td>NIS/NSS/NDS</td><td>:</td><td>{{ $sekolah->nss ?? '202040807' }}</td></tr>
            <tr><td>Alamat Sekolah</td><td>:</td><td>{{ $sekolah->alamat ?? 'Jl. Raya Indonesia, No. 17' }}</td></tr>
            <tr><td>Kode Pos</td><td>:</td><td>{{ $sekolah->kode_pos ?? '43423' }}</td></tr>
            <tr><td>Telepon</td><td>:</td><td>{{ $sekolah->telepon ?? '080790405955' }}</td></tr>
            <tr><td>Desa/Kelurahan</td><td>:</td><td>{{ $sekolah->desa ?? 'Jatimulya' }}</td></tr>
            <tr><td>Kecamatan</td><td>:</td><td>{{ $sekolah->kecamatan ?? 'Bangunharja' }}</td></tr>
            <tr><td>Kota/Kabupaten</td><td>:</td><td>{{ $sekolah->kabupaten ?? 'Bandung' }}</td></tr>
            <tr><td>Provinsi</td><td>:</td><td>{{ $sekolah->provinsi ?? 'Jawa Barat' }}</td></tr>
            <tr><td>Website</td><td>:</td><td>{{ $sekolah->website ?? 'smpn1-idn.sch.id' }}</td></tr>
            <tr><td>Email</td><td>:</td><td>{{ $sekolah->email ?? 'emailsekolah@gmail.com' }}</td></tr>
        </table>
    </div>

    <div class="page-break"></div>

    <!-- ======================================================= -->
    <!-- HALAMAN 3 : BIODATA SISWA -->
    <!-- ======================================================= -->
    <div class="center" style="margin-bottom: 15px;">
        <h2 style="font-size: 13pt;">KETERANGAN TENTANG DIRI MURID</h2>
    </div>

    <!-- 🌟 PERBAIKAN: Padding dikurangi dan font tabel sedikit dipadatkan -->
    <div style="padding: 0 20px; font-size: 11pt;">
        <!-- 🌟 PERBAIKAN: Margin bottom pada tabel ditiadakan agar lebih rapat -->
        <table class="tabel-biodata" style="line-height: 1.2;">
            <tr><td width="5%">1.</td><td width="35%">Nama Lengkap Murid</td><td width="2%">:</td><td>{{ $siswa->nama_lengkap ?? $siswa->nama ?? '-' }}</td></tr>
            <tr><td>2.</td><td>Nomor Induk/NISN</td><td>:</td><td>{{ $siswa->nis ?? '-' }} / {{ $siswa->nisn ?? '-' }}</td></tr>
            <tr><td>3.</td><td>Tempat, Tanggal Lahir</td><td>:</td><td>{{ $siswa->tempat_lahir ?? 'Bandung' }}, {{ isset($siswa->tanggal_lahir) ? \Carbon\Carbon::parse($siswa->tanggal_lahir)->translatedFormat('d F Y') : '-' }}</td></tr>
            <tr><td>4.</td><td>Jenis Kelamin</td><td>:</td><td>{{ ($siswa->jenis_kelamin == 'L' || $siswa->jk == 'L') ? 'Laki-Laki' : 'Perempuan' }}</td></tr>
            <tr><td>5.</td><td>Agama</td><td>:</td><td>{{ $siswa->agama ?? 'Islam' }}</td></tr>
            <tr><td>6.</td><td>Status Dalam Keluarga</td><td>:</td><td>{{ $siswa->status_keluarga ?? 'Anak Kandung' }}</td></tr>
            <tr><td>7.</td><td>Anak Ke</td><td>:</td><td>{{ $siswa->anak_ke ?? '1' }}</td></tr>
            <tr><td>8.</td><td>Alamat Murid</td><td>:</td><td>{{ $siswa->alamat ?? '-' }}</td></tr>
            <tr><td>9.</td><td>Nomor Telepon</td><td>:</td><td>{{ $siswa->telepon ?? $siswa->hp ?? '-' }}</td></tr>
            <tr><td>10.</td><td>Sekolah Asal</td><td>:</td><td>{{ $siswa->sekolah_asal ?? '-' }}</td></tr>
            <tr><td>11.</td><td>Diterima di sekolah ini</td><td></td><td></td></tr>
            <tr><td></td><td>a. Di Kelas</td><td>:</td><td>{{ $kelas->nama_kelas ?? '-' }}</td></tr>
            <tr><td></td><td>b. Pada Tanggal</td><td>:</td><td>{{ $siswa->tanggal_diterima ?? '-' }}</td></tr>
            <tr><td>12.</td><td>Nama Orang Tua</td><td></td><td></td></tr>
            <tr><td></td><td>a. Ayah</td><td>:</td><td>{{ $siswa->nama_ayah ?? '-' }}</td></tr>
            <tr><td></td><td>b. Ibu</td><td>:</td><td>{{ $siswa->nama_ibu ?? '-' }}</td></tr>
            <tr><td>13.</td><td>Alamat Orang Tua</td><td>:</td><td>{{ $siswa->alamat_orang_tua ?? $siswa->alamat ?? '-' }}</td></tr>
            <tr><td></td><td>Nomor Telepon Rumah</td><td>:</td><td>{{ $siswa->telepon_orang_tua ?? '-' }}</td></tr>
            <tr><td>14.</td><td>Pekerjaan Orang Tua</td><td></td><td></td></tr>
            <tr><td></td><td>a. Ayah</td><td>:</td><td>{{ $siswa->pekerjaan_ayah ?? '-' }}</td></tr>
            <tr><td></td><td>b. Ibu</td><td>:</td><td>{{ $siswa->pekerjaan_ibu ?? '-' }}</td></tr>
            <tr><td>15.</td><td>Nama Wali Murid</td><td>:</td><td>{{ $siswa->nama_wali ?? '-' }}</td></tr>
            <tr><td>16.</td><td>Alamat Wali Murid</td><td>:</td><td>{{ $siswa->alamat_wali ?? '-' }}</td></tr>
            <tr><td>17.</td><td>Pekerjaan Wali Murid</td><td>:</td><td>{{ $siswa->pekerjaan_wali ?? '-' }}</td></tr>
        </table>

        <!-- 🌟 PERBAIKAN: Margin-top area TTD dikompres, jarak spasi (br) dikurangi -->
        <table style="margin-top: 15px; width: 100%;">
            <tr>
                <td width="30%" class="center" style="vertical-align: top; padding-top: 10px;">
                    <!-- Ukuran kotak foto disesuaikan agar tidak mendesak ke bawah -->
                    <div style="width: 2.8cm; height: 3.8cm; border: 1px solid #000; margin: 0 auto; display: flex; align-items: center; justify-content: center;">
                        <span style="color: #666; font-size: 9pt;">Foto Murid<br>3x4</span>
                    </div>
                </td>
                <td width="30%"></td>
                <td width="40%" class="center" style="vertical-align: top;">
                    Cicalengka, {{ date('d F Y') }}<br>
                    Kepala {{ $sekolah->nama_sekolah ?? 'SMPN 1 INDONESIA' }}
                    <br><br><br><br> <!-- Dikurangi 1 br -->
                    <span class="bold" style="text-decoration: underline;">{{ $sekolah->nama_kepsek ?? 'Erik Santoso, S.Pd' }}</span><br>
                    NIP. {{ $sekolah->nip_kepsek ?? '-' }}
                </td>
            </tr>
        </table>
    </div>

</body>
</html>