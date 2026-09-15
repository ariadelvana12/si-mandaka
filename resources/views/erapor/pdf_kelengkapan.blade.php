<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelengkapan Rapor - {{ $siswa->nama_lengkap ?? $siswa->nama }}</title>
    <style>
        body { font-family: 'Times New Roman', Times, serif; color: #000; line-height: 1.5; font-size: 14px; margin: 0 1cm; }
        .page-break { page-break-after: always; }
        .text-center { text-align: center; }
        .text-uppercase { text-transform: uppercase; }
        .font-bold { font-weight: bold; }
        .mb-2 { margin-bottom: 0.5rem; }
        .mb-4 { margin-bottom: 1rem; }
        .mt-8 { margin-top: 2rem; }
        .mt-20 { margin-top: 6rem; }
        
        /* Box Data Siswa Cover */
        .box-nama { border: 2px solid #000; padding: 15px; width: 60%; margin: 0 auto; margin-top: 4rem; }
        
        /* Tabel Standard */
        .table-data { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .table-data td { padding: 8px 5px; vertical-align: top; }
        .td-label { width: 35%; font-weight: bold; }
        .td-colon { width: 2%; }
        .td-value { width: 63%; border-bottom: 1px dotted #999; }
    </style>
</head>
<body>

    <!-- HALAMAN 1: COVER -->
    <div class="text-center page-break">
        <!-- Jika ada logo betulan, ganti src gambarnya. Ini pakai teks fallback sementara -->
        <h1 class="mt-8 font-bold" style="font-size: 24px; margin-bottom: 4rem;">TUT WURI HANDAYANI</h1>
        
        <h1 class="font-bold mt-8" style="font-size: 28px; letter-spacing: 2px;">RAPOR</h1>
        <h2 class="font-bold mb-4" style="font-size: 18px;">KEMENTERIAN PENDIDIKAN DASAR DAN MENENGAH<br>REPUBLIK INDONESIA</h2>

        <div class="box-nama text-center">
            <p class="font-bold mb-2">Nama Murid :</p>
            <h2 class="text-uppercase mb-4">{{ $siswa->nama_lengkap ?? $siswa->nama }}</h2>
            <p class="font-bold mb-2">NISN / NIS :</p>
            <h3 class="mb-2">{{ $siswa->nisn ?? '-' }} / {{ $siswa->nis ?? '-' }}</h3>
        </div>

        <div class="mt-20 text-center text-uppercase font-bold" style="font-size: 20px;">
            <p>NAMA SEKOLAH</p>
            <p>{{ $sekolah['nama'] }}</p>
        </div>
    </div>

    <!-- HALAMAN 2: DATA SEKOLAH -->
    <div class="page-break">
        <h2 class="text-center font-bold mb-4 text-uppercase">Keterangan Tentang Diri Sekolah</h2>
        <table class="table-data">
            <tr><td class="td-label">1. Nama Sekolah</td><td class="td-colon">:</td><td class="td-value">{{ $sekolah['nama'] }}</td></tr>
            <tr><td class="td-label">2. NPSN</td><td class="td-colon">:</td><td class="td-value">{{ $sekolah['npsn'] }}</td></tr>
            <tr><td class="td-label">3. NIS/NSS/NDS</td><td class="td-colon">:</td><td class="td-value">{{ $sekolah['nss'] }}</td></tr>
            <tr><td class="td-label">4. Alamat Sekolah</td><td class="td-colon">:</td><td class="td-value">{{ $sekolah['alamat'] }}</td></tr>
            <tr><td class="td-label">5. Kode Pos</td><td class="td-colon">:</td><td class="td-value">{{ $sekolah['kodepos'] }}</td></tr>
            <tr><td class="td-label">6. Telepon</td><td class="td-colon">:</td><td class="td-value">{{ $sekolah['telepon'] }}</td></tr>
            <tr><td class="td-label">7. Desa/Kelurahan</td><td class="td-colon">:</td><td class="td-value">{{ $sekolah['desa'] }}</td></tr>
            <tr><td class="td-label">8. Kecamatan</td><td class="td-colon">:</td><td class="td-value">{{ $sekolah['kecamatan'] }}</td></tr>
            <tr><td class="td-label">9. Kabupaten/Kota</td><td class="td-colon">:</td><td class="td-value">{{ $sekolah['kabupaten'] }}</td></tr>
            <tr><td class="td-label">10. Provinsi</td><td class="td-colon">:</td><td class="td-value">{{ $sekolah['provinsi'] }}</td></tr>
            <tr><td class="td-label">11. Website</td><td class="td-colon">:</td><td class="td-value">{{ $sekolah['website'] }}</td></tr>
            <tr><td class="td-label">12. Email</td><td class="td-colon">:</td><td class="td-value">{{ $sekolah['email'] }}</td></tr>
        </table>
    </div>

    <!-- HALAMAN 3: DATA SISWA -->
    <div>
        <h2 class="text-center font-bold mb-4 text-uppercase">Keterangan Tentang Diri Murid</h2>
        <table class="table-data">
            <tr><td class="td-label">1. Nama Lengkap Murid</td><td class="td-colon">:</td><td class="td-value font-bold text-uppercase">{{ $siswa->nama_lengkap ?? $siswa->nama }}</td></tr>
            <tr><td class="td-label">2. Nomor Induk / NISN</td><td class="td-colon">:</td><td class="td-value">{{ $siswa->nis ?? '-' }} / {{ $siswa->nisn ?? '-' }}</td></tr>
            <tr><td class="td-label">3. Tempat, Tanggal Lahir</td><td class="td-colon">:</td><td class="td-value">{{ $siswa->tempat_lahir ?? '-' }}, {{ $siswa->tanggal_lahir ? date('d-m-Y', strtotime($siswa->tanggal_lahir)) : '-' }}</td></tr>
            <tr><td class="td-label">4. Jenis Kelamin</td><td class="td-colon">:</td><td class="td-value">{{ ($siswa->jenis_kelamin == 'L' || $siswa->jk == 'L') ? 'Laki-Laki' : 'Perempuan' }}</td></tr>
            <tr><td class="td-label">5. Agama</td><td class="td-colon">:</td><td class="td-value">{{ $siswa->agama ?? 'Islam' }}</td></tr>
            <tr><td class="td-label">6. Alamat Murid</td><td class="td-colon">:</td><td class="td-value">{{ $siswa->alamat ?? '-' }}</td></tr>
        </table>
        
        <table style="width: 100%; margin-top: 4rem;">
            <tr>
                <td style="width: 30%; text-align: center;">
                    <div style="border: 1px solid #000; width: 3cm; height: 4cm; margin: 0 auto; line-height: 4cm; color: #999;">Pas Foto 3x4</div>
                </td>
                <td style="width: 30%;"></td>
                <td style="width: 40%; text-align: center;">
                    <p>Bandung, {{ date('d F Y') }}</p>
                    <p>Kepala Sekolah,</p>
                    <br><br><br><br>
                    <p class="font-bold" style="text-decoration: underline;">NAMA KEPALA SEKOLAH</p>
                    <p>NIP. 1980xxxx xxxx x</p>
                </td>
            </tr>
        </table>
    </div>

</body>
</html>