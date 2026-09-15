<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rapor Semester - {{ $siswa->nama_lengkap ?? $siswa->nama }}</title>
    <style>
        body { font-family: 'Times New Roman', Times, serif; color: #000; font-size: 13px; margin: 0 1cm; }
        .text-center { text-align: center; }
        .text-left { text-align: left; }
        .font-bold { font-weight: bold; }
        .mb-2 { margin-bottom: 0.5rem; }
        .mb-4 { margin-bottom: 1rem; }
        
        /* Header Info */
        .header-info { width: 100%; margin-bottom: 15px; font-weight: bold; }
        .header-info td { padding: 3px; vertical-align: top; }
        
        /* Tabel Nilai */
        .table-nilai { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .table-nilai th, .table-nilai td { border: 1px solid #000; padding: 6px; vertical-align: middle; }
        .table-nilai th { background-color: #f0f0f0; text-align: center; }
        .desc-text { font-size: 11px; text-align: justify; line-height: 1.3; }
        
        /* TTD Area */
        .ttd-area { width: 100%; margin-top: 30px; }
        .ttd-area td { text-align: center; vertical-align: bottom; height: 100px; }
    </style>
</head>
<body>

    <!-- KOP INFO SISWA & SEKOLAH -->
    <table class="header-info">
        <tr>
            <td width="15%">Nama Sekolah</td><td width="2%">:</td><td width="35%">{{ $sekolah['nama'] }}</td>
            <td width="15%">Kelas</td><td width="2%">:</td><td width="31%">{{ $siswa->kelas->nama_kelas ?? '-' }}</td>
        </tr>
        <tr>
            <td>Alamat</td><td>:</td><td>{{ $sekolah['alamat'] }}</td>
            <td>Fase</td><td>:</td><td>E / F</td>
        </tr>
        <tr>
            <td>Nama Siswa</td><td>:</td><td>{{ $siswa->nama_lengkap ?? $siswa->nama }}</td>
            <td>Semester</td><td>:</td><td>{{ $ta_aktif->semester ?? '-' }}</td>
        </tr>
        <tr>
            <td>NIS / NISN</td><td>:</td><td>{{ $siswa->nis ?? '-' }} / {{ $siswa->nisn ?? '-' }}</td>
            <td>Tahun Ajaran</td><td>:</td><td>{{ $ta_aktif->nama_tahun ?? '-' }}</td>
        </tr>
    </table>

    <hr style="border-top: 2px solid #000; margin-bottom: 15px;">
    
    <h3 class="text-center font-bold text-uppercase mb-4">LAPORAN HASIL BELAJAR</h3>

    <!-- TABEL 1: NILAI AKADEMIK -->
    <table class="table-nilai">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="30%">Mata Pelajaran</th>
                <th width="10%">Nilai Akhir</th>
                <th width="55%">Capaian Kompetensi</th>
            </tr>
        </thead>
        <tbody>
            <tr><td colspan="4" class="font-bold bg-gray-100">Kelompok Mata Pelajaran Umum / Kejuruan</td></tr>
            @forelse($mapels as $index => $mapel)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="font-bold">{{ $mapel->nama_mapel }}</td>
                    <td class="text-center font-bold" style="font-size: 15px;">{{ $siswa->nilai_mapel[$mapel->id] ?? 0 }}</td>
                    <td class="desc-text">
                        Mencapai Kompetensi dengan sangat baik dalam hal memahami konsep materi. Menunjukkan penguasaan yang kuat dalam aplikasi praktik maupun teori.
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center">Belum ada mata pelajaran.</td></tr>
            @endforelse
        </tbody>
    </table>

    <!-- TABEL 2: KOKURIKULER P5 -->
    <h3 class="font-bold mt-4 mb-2">Projek Penguatan Profil Pelajar Pancasila (P5)</h3>
    <table class="table-nilai">
        <thead>
            <tr>
                <th width="35%">Tema & Nama Kegiatan</th>
                <th width="65%">Deskripsi Ketercapaian</th>
            </tr>
        </thead>
        <tbody>
            @if($kelompok && $kelompok->kegiatans->count() > 0)
                @foreach($kelompok->kegiatans as $kegiatan)
                <tr>
                    <td>
                        <span class="font-bold">{{ $kegiatan->tema }}</span><br>
                        <span style="font-size: 11px;">{{ $kegiatan->nama_kegiatan }}</span>
                    </td>
                    <td class="desc-text">
                        Dalam kegiatan ini, Ananda {{ $siswa->nama_lengkap ?? $siswa->nama }} sangat baik dalam melaksanakan seluruh tugas yang diberikan, menumbuhkan sikap kemandirian dan kerja sama yang solid dengan rekan kelompoknya.
                    </td>
                </tr>
                @endforeach
            @else
                <tr><td colspan="2" class="text-center">Belum ada data kegiatan P5.</td></tr>
            @endif
        </tbody>
    </table>

    <!-- TABEL 3: EKSKUL & KEHADIRAN -->
    <table style="width: 100%; margin-top: 15px;" border="0">
        <tr>
            <!-- Kolom Kiri: Ekstrakurikuler -->
            <td style="width: 50%; vertical-align: top; padding-right: 10px;">
                <table class="table-nilai">
                    <thead><tr><th width="50%">Ekstrakurikuler</th><th width="50%">Keterangan</th></tr></thead>
                    <tbody>
                        <tr><td>1. Pramuka</td><td class="text-center">Baik</td></tr>
                        <tr><td>2. ....................</td><td class="text-center">-</td></tr>
                    </tbody>
                </table>
            </td>
            <!-- Kolom Kanan: Kehadiran -->
            <td style="width: 50%; vertical-align: top; padding-left: 10px;">
                <table class="table-nilai">
                    <thead><tr><th colspan="2">Ketidakhadiran</th></tr></thead>
                    <tbody>
                        <tr><td width="50%">Sakit</td><td width="50%" class="text-center">0 Hari</td></tr>
                        <tr><td>Izin</td><td class="text-center">0 Hari</td></tr>
                        <tr><td>Tanpa Keterangan</td><td class="text-center">0 Hari</td></tr>
                    </tbody>
                </table>
            </td>
        </tr>
    </table>

    <!-- CATATAN WALI KELAS -->
    <table class="table-nilai" style="margin-top: 10px;">
        <thead><tr><th class="text-left" style="padding: 8px;">Catatan Wali Kelas</th></tr></thead>
        <tbody>
            <tr><td style="padding: 15px; font-style: italic;">"Tingkatkan terus belajarnya. Perilaku dan partisipasimu di kelas sudah sangat baik, pertahankan!"</td></tr>
        </tbody>
    </table>

    <!-- TANDA TANGAN -->
    <table class="ttd-area">
        <tr>
            <td style="width: 33%;">
                <p>Mengetahui,</p>
                <p>Orang Tua/Wali</p>
                <br><br><br>
                <p>.......................................</p>
            </td>
            <td style="width: 33%;">
                <p>Mengetahui,</p>
                <p>Kepala SMK Maarif Cicalengka,</p>
                <br><br><br>
                <p class="font-bold" style="text-decoration: underline;">(NAMA KEPSEK)</p>
                <p>NIP. -</p>
            </td>
            <td style="width: 34%;">
                <p>Cicalengka, {{ date('d F Y') }}</p>
                <p>Wali Kelas,</p>
                <br><br><br>
                <p class="font-bold" style="text-decoration: underline;">{{ $siswa->kelas->walikelas->nama_lengkap ?? $siswa->kelas->walikelas->name ?? '.......................' }}</p>
                <p>NIP. ............................</p>
            </td>
        </tr>
    </table>

</body>
</html>