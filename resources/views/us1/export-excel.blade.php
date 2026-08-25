<?php
// Trik Rahasia mengubah HTML menjadi file Excel (.xls)
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Data_US1_Kelas_XII_" . date('Y') . ".xls");
header("Pragma: no-cache");
header("Expires: 0");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Export Excel US-1</title>
</head>
<body>
    <table border="1">
        <thead>
            <tr>
                <th colspan="11" style="font-size: 16px; font-weight: bold; text-align: center; background-color: #d1d5db;">
                    DATA PESERTA UJIAN SEKOLAH (US-1) KELAS XII - TAHUN AJARAN {{ strtoupper($ta_aktif->nama_tahun_ajaran) }}
                </th>
            </tr>
            <tr style="background-color: #f3f4f6;">
                <th>No</th>
                <th>Nama Siswa</th>
                <th>L/P</th>
                <th>Nomor Induk</th>
                <th>NISN</th>
                <th>Tempat dan Tanggal Lahir</th>
                <th>Agama</th>
                <th>Nama Orang Tua (Ayah)</th>
                <th>Alamat Siswa</th>
                <th>Nomor Seri / Nomor Peserta UN SMP/MTs</th>
                <th>Ket. Ijazah/SKHUN Tahun</th>
            </tr>
        </thead>
        <tbody>
            @foreach($siswas as $index => $siswa)
            <tr>
                <td style="text-align: center;">{{ $index + 1 }}</td>
                <td>{{ $siswa->nama_lengkap }}</td>
                <td style="text-align: center;">{{ $siswa->jenis_kelamin }}</td>
                <td style="text-align: center; mso-number-format:'\@';">{{ $siswa->nis }}</td>
                <td style="text-align: center; mso-number-format:'\@';">{{ $siswa->nisn }}</td>
                <td>{{ $siswa->tempat_lahir }}, {{ $siswa->tanggal_lahir ? \Carbon\Carbon::parse($siswa->tanggal_lahir)->isoFormat('D MMMM Y') : '-' }}</td>
                <td>{{ $siswa->agama }}</td>
                <td>{{ $siswa->nama_ayah }}</td>
                <td>{{ $siswa->alamat }}</td>
                <td style="text-align: center; mso-number-format:'\@';">{{ $siswa->ijazah_sebelumnya ?? '-' }}</td>
                <td></td> <!-- Dikosongkan agar bisa diisi manual sesuai format dinas -->
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>