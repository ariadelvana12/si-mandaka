<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Export PDF - Data US-1</title>
    <style>
        /* Setting Kertas A4 Landscape & Font Standar Dinas */
        @page { size: A4 landscape; margin: 10mm; }
        body { font-family: 'Times New Roman', Times, serif; font-size: 11px; color: #000; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h2 { margin: 0; font-size: 16px; font-weight: bold; text-transform: uppercase; }
        .header p { margin: 3px 0 0 0; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; vertical-align: top; }
        th { background-color: #e5e7eb; text-align: center; font-weight: bold; font-size: 11px; }
        .text-center { text-align: center; }
        
        /* Hilangkan elemen yang tidak perlu saat di-print */
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<!-- Otomatis buka jendela Print saat halaman diakses -->
<body onload="window.print()">
    
    <div class="no-print" style="margin-bottom: 15px; padding: 10px; background: #fee2e2; border: 1px solid #ef4444; border-radius: 5px; color: #b91c1c; font-family: sans-serif;">
        <strong>Informasi:</strong> Jendela cetak (Print) akan terbuka otomatis. Pastikan pengaturan kertas diubah menjadi <b>A4</b> dan orientasi <b>Landscape</b>, lalu klik Save as PDF.
    </div>

    <div class="header">
        <h2>DATA PESERTA UJIAN SEKOLAH (US-1) KELAS XII</h2>
        <p>TAHUN PELAJARAN {{ strtoupper($ta_aktif->nama_tahun_ajaran) }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="3%">No</th>
                <th width="15%">Nama Siswa</th>
                <th width="3%">L/P</th>
                <th width="7%">Nomor Induk</th>
                <th width="8%">NISN</th>
                <th width="15%">Tempat dan Tanggal Lahir</th>
                <th width="7%">Agama</th>
                <th width="12%">Nama Orang Tua (Ayah)</th>
                <th width="15%">Alamat Siswa</th>
                <th width="10%">Nomor Seri / No Peserta UN SMP/MTs</th>
                <th width="5%">Ket. Ijazah/SKHUN Tahun</th>
            </tr>
        </thead>
        <tbody>
            @forelse($siswas as $index => $siswa)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ strtoupper($siswa->nama_lengkap) }}</td>
                <td class="text-center">{{ $siswa->jenis_kelamin }}</td>
                <td class="text-center">{{ $siswa->nis }}</td>
                <td class="text-center">{{ $siswa->nisn }}</td>
                <td>{{ $siswa->tempat_lahir }}, {{ $siswa->tanggal_lahir ? \Carbon\Carbon::parse($siswa->tanggal_lahir)->isoFormat('D MMMM Y') : '-' }}</td>
                <td>{{ $siswa->agama }}</td>
                <td>{{ $siswa->nama_ayah }}</td>
                <td>{{ $siswa->alamat }}</td>
                <td class="text-center">{{ $siswa->ijazah_sebelumnya ?? '-' }}</td>
                <td></td>
            </tr>
            @empty
            <tr>
                <td colspan="11" class="text-center" style="padding: 20px;">Belum ada data siswa Kelas XII.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>