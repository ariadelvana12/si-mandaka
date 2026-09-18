<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Leger Nilai Kelas {{ $kelas->nama_kelas }}</title>
    <style>
        /* Konfigurasi Kertas A4 Landscape & Margin */
        @page { size: A4 landscape; margin: 1cm 1.5cm; }
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 10px; color: #111; }
        
        /* Header */
        .header { text-align: center; margin-bottom: 15px; }
        .header h2 { margin: 0 0 3px 0; font-size: 15px; font-weight: bold; text-transform: uppercase; }
        .header h3 { margin: 0; font-size: 12px; font-weight: normal; }
        
        /* Info Kelas */
        .info-table { width: 100%; margin-bottom: 8px; font-size: 10px; font-weight: bold; }
        .info-table td { padding: 2px 0; }
        
        /* Tabel Matriks Nilai */
        .matrix-table { width: 100%; border-collapse: collapse; text-align: center; margin-bottom: 15px; }
        .matrix-table th, .matrix-table td { border: 1px solid #333; padding: 4px 2px; }
        .matrix-table th { background-color: #f3f4f6; font-weight: bold; font-size: 9px; }
        .text-left { text-align: left; padding-left: 5px !important; }

        /* Legenda Keterangan Mapel */
        .legend-box { border: 1px solid #333; padding: 8px; margin-bottom: 15px; background-color: #fafafa; page-break-inside: avoid; }
        .legend-title { font-weight: bold; font-size: 10px; margin-bottom: 5px; text-decoration: underline; }
        .legend-table { width: 100%; border-collapse: collapse; font-size: 9px; }
        .legend-table td { border: none; padding: 2px; vertical-align: top; }

        /* Area Tanda Tangan */
        .ttd-table { width: 100%; border-collapse: collapse; margin-top: 10px; page-break-inside: avoid; }
        .ttd-table td { width: 33.33%; text-align: center; vertical-align: top; font-size: 10px; border: none; }
    </style>
</head>
<body>

    <div class="header">
        <h2>LEGER NILAI HASIL BELAJAR SISWA</h2>
        <h3>TAHUN AJARAN {{ \App\Models\TahunAjaran::where('is_active', true)->first()->nama_tahun ?? (date('Y') . '/' . (date('Y')+1)) }}</h3>
    </div>

    <table class="info-table">
        <tr>
            <td width="8%">Kelas</td><td width="52%">: {{ $kelas->nama_kelas }}</td>
            <td width="12%">Wali Kelas</td><td width="28%">: {{ $kelas->walikelas->nama_lengkap ?? $kelas->walikelas->name ?? '-' }}</td>
        </tr>
    </table>

    <!-- TABEL UTAMA -->
    <table class="matrix-table">
        <thead>
            <tr>
                <th rowspan="2" width="3%">NO</th>
                <th rowspan="2" width="8%">NIS</th>
                <th rowspan="2" class="text-left" width="18%">NAMA SISWA</th>
                <th rowspan="2" width="3%">L/P</th>
                <th colspan="{{ $mapels->count() }}">MATA PELAJARAN</th>
                <th rowspan="2" width="4%">JML</th>
                <th rowspan="2" width="4%">RATA</th>
                <th rowspan="2" width="4%">RANK</th>
            </tr>
            <tr>
                <!-- Header Mapel memakai Singkatan / Kode Mapel -->
                @foreach($mapels as $mapel)
                    @php 
                        // Mengambil data dari kolom singkatan, kode_mapel, atau kode (sesuaikan jika nama kolom di DB beda)
                        $kodeMapel = $mapel->singkatan ?? $mapel->kode_mapel ?? $mapel->kode ?? substr($mapel->nama_mapel, 0, 3); 
                    @endphp
                    <th width="4%" title="{{ $mapel->nama_mapel }}">{{ strtoupper($kodeMapel) }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse($siswas as $index => $s)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $s->nis ?? '-' }}</td>
                    <td class="text-left">{{ strtoupper($s->nama_lengkap ?? $s->nama) }}</td>
                    <td>{{ strtoupper(substr($s->jenis_kelamin ?? $s->jk ?? '-', 0, 1)) }}</td>
                    
                    @foreach($mapels as $mapel)
                        <td>{{ $s->nilai_mapel[$mapel->id] ?? '-' }}</td>
                    @endforeach
                    
                    <td><strong>{{ $s->total_nilai }}</strong></td>
                    <td><strong>{{ $s->rata_rata }}</strong></td>
                    <td><strong>{{ $s->ranking }}</strong></td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ 7 + $mapels->count() }}" style="padding: 15px;">Belum ada data siswa.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- LEGENDA KETERANGAN MAPEL -->
    <div class="legend-box">
        <div class="legend-title">Keterangan Singkatan Mata Pelajaran:</div>
        <table class="legend-table">
            <tr>
            @foreach($mapels as $index => $mapel)
                @php 
                    $kodeMapel = $mapel->singkatan ?? $mapel->kode_mapel ?? $mapel->kode ?? substr($mapel->nama_mapel, 0, 3); 
                @endphp
                <td width="33%">
                    <strong>{{ strtoupper($kodeMapel) }}</strong> = {{ $mapel->nama_mapel }}
                </td>
                @if(($index + 1) % 3 == 0) 
                    </tr><tr> 
                @endif
            @endforeach
            </tr>
        </table>
    </div>

    <!-- TANDA TANGAN -->
    <table class="ttd-table">
        <tr>
            <td>
                Mengetahui,<br>
                Kepala Sekolah
                <br><br><br><br>
                <strong>_________________________</strong><br>
                NIP. 
            </td>
            <td></td>
            <td>
                Cicalengka, {{ date('d F Y') }}<br>
                Wali Kelas {{ $kelas->nama_kelas }}
                <br><br><br><br>
                <strong><u>{{ $kelas->walikelas->nama_lengkap ?? $kelas->walikelas->name ?? '.........................' }}</u></strong><br>
                NIP. {{ $kelas->walikelas->nip ?? '-' }}
            </td>
        </tr>
    </table>

</body>
</html>