<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rapor Semester - {{ $siswa->nama_lengkap ?? $siswa->nama }}</title>
    <style>
        /* ======================================================== */
        /* 1. SETUP KERTAS & MARGIN (SOLUSI A4 LUBER) */
        /* ======================================================== */
        @page {
            /* Memperkecil margin agar A4 punya ruang lebih luas mirip F4 */
            margin: 1.5cm 1.5cm 1.5cm 1.5cm; 
        }

        /* ======================================================== */
        /* 2. SETUP FONT TIMES NEW ROMAN */
        /* ======================================================== */
        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 11pt; /* Ukuran pas, tidak terlalu besar/kecil */
            color: #000;
            line-height: 1.3;
        }
        
        .page-break { page-break-after: always; }
        .center { text-align: center; }
        .bold { font-weight: bold; }
        
        /* Layout Header Kanan-Kiri menggunakan Tabel */
        .header-table { width: 100%; margin-bottom: 20px; font-size: 11pt; border-collapse: collapse; }
        .header-table td { padding: 3px 0; vertical-align: top; border: none; }
        
        /* Judul Rapor bisa di-Enter */
        .judul-rapor { font-size: 14pt; font-weight: bold; text-align: center; margin: 20px 0 15px 0; text-transform: uppercase; line-height: 1.2; }
        
        /* ======================================================== */
        /* 3. ANTI-TERPOTONG UNTUK TABEL (Mencegah Tabel Terbelah Dua) */
        /* ======================================================== */
        table {
            width: 100%;
            border-collapse: collapse;
            page-break-inside: auto;
        }
        tr {
            /* Perintah wajib agar baris tabel turun utuh, tidak terpotong di tengah huruf */
            page-break-inside: avoid !important;
            page-break-after: auto;
        }
        thead {
            /* Mengulang Header/Judul Tabel otomatis jika turun ke halaman 2 */
            display: table-header-group;
        }

        /* Tabel Utama (Nilai & Capaian) Terkunci (Fixed) */
        .tabel-nilai { width: 100%; border-collapse: collapse; margin-bottom: 10px; table-layout: fixed; }
        .tabel-nilai th, .tabel-nilai td { border: 1px solid #000; padding: 6px; vertical-align: middle; word-wrap: break-word; }
        .tabel-nilai th { text-align: center; font-weight: bold; background-color: #f3f4f6; }
        
        /* Pengaturan Lebar Kolom yang Presisi */
        .tabel-nilai th:nth-child(1), .tabel-nilai td:nth-child(1) { width: 5%; text-align: center; }
        .tabel-nilai th:nth-child(2), .tabel-nilai td:nth-child(2) { width: 30%; }
        .tabel-nilai th:nth-child(3), .tabel-nilai td:nth-child(3) { width: 12%; text-align: center; font-weight: bold; }
        .tabel-nilai th:nth-child(4) { width: 53%; text-align: center; font-size: 11pt; }
        .tabel-nilai td:nth-child(4) { width: 53%; text-align: justify; font-size: 10pt; }

        /* Tabel Kokurikuler Spesial */
        .tabel-kokurikuler { width: 100%; border-collapse: collapse; margin-top: 15px; margin-bottom: 15px; }
        .tabel-kokurikuler th { border: 1px solid #000; background-color: #eeeeee; text-align: center; font-weight: bold; padding: 6px; font-size: 11pt; }
        .tabel-kokurikuler td { border: 1px solid #000; text-align: justify; padding: 8px 10px; font-size: 11pt; line-height: 1.5; }

        /* Tabel Ekskul & Absensi */
        .tabel-ekskul { width: 100%; border-collapse: collapse; margin-bottom: 15px; table-layout: fixed; }
        .tabel-ekskul th, .tabel-ekskul td { border: 1px solid #000; padding: 5px; word-wrap: break-word; vertical-align: top; }
        .tabel-ekskul th { font-weight: bold; background-color: #f3f4f6; text-align: center; }
        
        .box-title { font-weight: bold; margin-bottom: 5px; margin-top: 15px; }
        .box-catatan { border: 1px solid #000; padding: 10px; min-height: 60px; font-style: italic; text-align: justify; }

        /* ======================================================== */
        /* 4. ANTI-TERPOTONG UNTUK TANDA TANGAN */
        /* ======================================================== */
        .tanda-tangan-box {
            /* Memastikan blok tanda tangan turun utuh ke halaman 2 jika di halaman 1 tidak muat */
            page-break-inside: avoid !important; 
        }

        /* Footer Halaman Bawah */
        .footer-table { width: 100%; position: fixed; bottom: -20px; border-top: 1px solid #000; padding-top: 5px; font-size: 9pt; font-style: italic; }
        .footer-table td { border: none; }
    </style>
</head>
<body>

    <!-- FOOTER HALAMAN -->
    <table class="footer-table">
        <tr>
            <td width="70%">{{ $kelas->nama_kelas }} | {{ $siswa->nama_lengkap ?? $siswa->nama }} | {{ $siswa->nisn ?? '-' }}</td>
            <td width="30%" style="text-align: right; font-weight: bold;">Dokumen Rapor Semester</td>
        </tr>
    </table>

    <!-- ========================================== -->
    <!-- HALAMAN 1: NILAI DAN CAPAIAN KOMPETENSI -->
    <!-- ========================================== -->
    
    <!-- HEADER HALAMAN 1 -->
    <table class="header-table">
        <tr>
            <td width="15%">Nama</td><td width="2%">:</td><td width="43%" class="bold">{{ $siswa->nama_lengkap ?? $siswa->nama ?? '-' }}</td>
            <td width="15%">Kelas</td><td width="2%">:</td><td width="23%">{{ $kelas->nama_kelas }}</td>
        </tr>
        <tr>
            <td>NIS/NISN</td><td>:</td><td>{{ $siswa->nis ?? '-' }} / {{ $siswa->nisn ?? '-' }}</td>
            <td>Fase</td><td>:</td><td>{{ (strpos(strtoupper($kelas->nama_kelas), 'X ') !== false || strpos(strtoupper($kelas->nama_kelas), '10') !== false || $kelas->tingkat == 'X') ? 'E' : 'F' }}</td>
        </tr>
        <tr>
            <td>Nama Sekolah</td><td>:</td><td>{{ $sekolah->nama_sekolah ?? $sekolah->nama ?? 'SMK MAARIF CICALENGKA' }}</td>
            <td>Semester</td><td>:</td><td>{{ $ta_aktif->semester ?? 'Ganjil' }}</td>
        </tr>
        <tr>
            <td>Alamat</td><td>:</td><td>{{ $sekolah->alamat ?? 'Jl. Raya Cicalengka No. 17' }}</td>
            <td>Tahun Pelajaran</td><td>:</td><td>{{ $ta_aktif->nama_tahun ?? $ta_aktif->tahun_ajaran ?? '2026/2027' }}</td>
        </tr>
    </table>

    <!-- JUDUL RAPOR BISA DI ENTER -->
    <div class="judul-rapor">{!! nl2br(e(strtoupper($sekolah->teks_judul_rapor ?? 'LAPORAN HASIL BELAJAR'))) !!}</div>

    <!-- LOGIKA FILTER & PENGURUTAN MAPEL BERDASARKAN TINGKAT KELAS -->
    @php
        $tingkatKelas = explode(' ', trim($kelas->nama_kelas))[0];
        
        $mapelsFiltered = collect($mapels)->filter(function($m) use ($tingkatKelas) {
            if (strtoupper($tingkatKelas) == 'X') return !empty($m->urutan_x);
            if (strtoupper($tingkatKelas) == 'XI') return !empty($m->urutan_xi);
            if (strtoupper($tingkatKelas) == 'XII') return !empty($m->urutan_xii);
            return true;
        })->sortBy(function($m) use ($tingkatKelas) {
            if (strtoupper($tingkatKelas) == 'X') return $m->urutan_x;
            if (strtoupper($tingkatKelas) == 'XI') return $m->urutan_xi;
            if (strtoupper($tingkatKelas) == 'XII') return $m->urutan_xii;
            return 999;
        })->values();
    @endphp

    <table class="tabel-nilai">
        <thead>
            <tr>
                <th>No</th>
                <th>Mata Pelajaran</th>
                <th>Nilai<br>Akhir</th>
                <th>Capaian Kompetensi</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp
            @forelse($mapelsFiltered as $mapel)
                @php 
                    $nilai = $nilais[$mapel->id] ?? null;
                    $nilaiAkhir = $nilai->nilai_akhir ?? '-'; 
                    
                    // Capaian Pembelajaran mengambil data dari database
                    $capaian = !empty($nilai->deskripsi_tercapai) ? $nilai->deskripsi_tercapai : '-';
                @endphp
                <tr>
                    <td>{{ $no++ }}</td>
                    <td>{{ $mapel->nama_mapel }}</td>
                    <td>{{ $nilaiAkhir }}</td>
                    <td>{{ $capaian }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="center">Belum ada data mata pelajaran yang diatur untuk kelas ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <!-- ========================================== -->
    <!-- HALAMAN 2: EKSKUL, ABSENSI, & TANDA TANGAN -->
    <!-- ========================================== -->
    
    <!-- 🌟 PEMISAH HALAMAN (MASUK KE HALAMAN 2) -->
    <div class="page-break"></div>

    <!-- 🌟 HEADER HALAMAN 2 (Seragam dengan Halaman 1) -->
    <table class="header-table">
        <tr>
            <td width="15%">Nama</td><td width="2%">:</td><td width="43%" class="bold">{{ $siswa->nama_lengkap ?? $siswa->nama ?? '-' }}</td>
            <td width="15%">Kelas</td><td width="2%">:</td><td width="23%">{{ $kelas->nama_kelas }}</td>
        </tr>
        <tr>
            <td>NIS/NISN</td><td>:</td><td>{{ $siswa->nis ?? '-' }} / {{ $siswa->nisn ?? '-' }}</td>
            <td>Fase</td><td>:</td><td>{{ (strpos(strtoupper($kelas->nama_kelas), 'X ') !== false || strpos(strtoupper($kelas->nama_kelas), '10') !== false || $kelas->tingkat == 'X') ? 'E' : 'F' }}</td>
        </tr>
        <tr>
            <td>Nama Sekolah</td><td>:</td><td>{{ $sekolah->nama_sekolah ?? $sekolah->nama ?? 'SMK MAARIF CICALENGKA' }}</td>
            <td>Semester</td><td>:</td><td>{{ $ta_aktif->semester ?? 'Ganjil' }}</td>
        </tr>
        <tr>
            <td>Alamat</td><td>:</td><td>{{ $sekolah->alamat ?? 'Jl. Raya Cicalengka No. 17' }}</td>
            <td>Tahun Pelajaran</td><td>:</td><td>{{ $ta_aktif->nama_tahun ?? $ta_aktif->tahun_ajaran ?? '2026/2027' }}</td>
        </tr>
    </table>

    <!-- TABEL KOKURIKULER -->
    <table class="tabel-kokurikuler">
        <thead>
            <tr>
                <th>Kokurikuler</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    @if(isset($kokurikulers) && count($kokurikulers) > 0)
                        @foreach($kokurikulers as $koku)
                            <div style="margin-bottom: 8px;">
                                {{ $koku->deskripsi }}
                            </div>
                        @endforeach
                    @else
                        Belum ada data kegiatan kokurikuler.
                    @endif
                </td>
            </tr>
        </tbody>
    </table>
    
    <!-- TABEL EKSTRAKURIKULER -->
    <table class="tabel-ekskul">
        <thead>
            <tr>
                <th width="5%">NO</th>
                <th width="30%">Ekstrakurikuler</th>
                <th width="15%">Predikat</th>
                <th width="50%">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($ekskuls as $index => $eks)
                <tr>
                    <td class="center">{{ $index + 1 }}</td>
                    <td>{{ $eks->nama_ekskul }}</td>
                    <td class="center">{{ $eks->predikat }}</td>
                    <td>{{ $eks->keterangan }}</td>
                </tr>
            @empty
                <tr>
                    <td class="center">1</td>
                    <td>Pramuka</td>
                    <td class="center">Baik</td>
                    <td>Konsisten hadir, namun perlu lebih percaya diri saat unjuk bakat.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Grid Layout Absensi dan Catatan Walas Menggunakan Tabel -->
    <table style="width: 100%; margin-bottom: 15px; border: none; border-collapse: collapse;">
        <tr>
            <td width="35%" style="vertical-align: top; padding-right: 15px; border: none;">
                <div class="box-title" style="margin-top: 0;">Ketidakhadiran</div>
                <table class="tabel-ekskul" style="margin-bottom: 0;">
                    <tr><td width="60%">Sakit</td><td class="center" width="40%">{{ $kehadiran->sakit ?? 0 }} hari</td></tr>
                    <tr><td>Izin</td><td class="center">{{ $kehadiran->izin ?? 0 }} hari</td></tr>
                    <tr><td>Tanpa Keterangan</td><td class="center">{{ $kehadiran->tanpa_keterangan ?? 0 }} hari</td></tr>
                </table>
            </td>
            <td width="65%" style="vertical-align: top; border: none;">
                <div class="box-title" style="margin-top: 0;">Catatan Wali Kelas</div>
                <div class="box-catatan">
                    <!-- 🌟 BACA LANGSUNG DARI DATABASE SISWA -->
                    {{ $siswa->catatan_walas ?? '' }}
                </div>
            </td>
        </tr>
    </table>

    <div class="box-title">Tanggapan Orang Tua/Wali Murid</div>
    <div class="box-catatan" style="margin-bottom: 30px;"></div>

    <!-- ============================================================== -->
    <!-- 🌟 BUNGKUS TANDA TANGAN AGAR TIDAK TERBELAH DI KERTAS A4 -->
    <!-- ============================================================== -->
    <div class="tanda-tangan-box">
        <!-- Tanda Tangan Sesuai Standar Layout Rapor -->
        <table style="width: 100%; border-collapse: collapse; text-align: center; font-size: 11pt; border: none;">
            <tr>
                <td width="35%" style="border: none; vertical-align: top;">
                    <br> <!-- Spasi agar sejajar dengan tanggal Cicalengka di kanan -->
                    Mengetahui,<br>
                    Orang Tua/Wali
                    <br><br><br><br><br>
                    <strong>.......................................</strong>
                </td>
                <td width="30%" style="border: none; vertical-align: top;">
                    <!-- Ruang Kosong di Tengah Atas -->
                </td>
                <td width="35%" style="border: none; vertical-align: top;">
                    {{ $sekolah->tempat_cetak ?? 'Cicalengka' }}, 
                    {{ $sekolah->tanggal_cetak ? \Carbon\Carbon::parse($sekolah->tanggal_cetak)->translatedFormat('d F Y') : date('d F Y') }}<br>
                    Wali Kelas
                    <br><br><br><br><br>
                    <strong><u>{{ $kelas->walikelas->nama_lengkap ?? $kelas->walikelas->name ?? '.......................................' }}</u></strong><br>
                    NIP. {{ $kelas->walikelas->nip ?? '-' }}
                </td>
            </tr>
            <tr>
                <td colspan="3" style="border: none; padding-top: 25px; vertical-align: top;">
                    Mengetahui,<br>
                    Kepala Sekolah
                    <br><br><br><br><br>
                    <strong><u>{{ $sekolah->nama_kepsek ?? 'Angga Sofyan Pranatha, S.E., M.M.' }}</u></strong><br>
                    NIP. {{ $sekolah->nip_kepsek ?? '-' }}
                </td>
            </tr>
        </table>
    </div>

</body>
</html>z