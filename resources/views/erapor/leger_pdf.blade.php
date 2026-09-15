<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Leger Nilai {{ $kelas->nama_kelas }}</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h2, .header h3 { margin: 2px 0; }
        .info-table { width: 100%; margin-bottom: 15px; font-weight: bold; }
        .info-table td { padding: 3px; }
        .matrix-table { width: 100%; border-collapse: collapse; text-align: center; }
        .matrix-table th, .matrix-table td { border: 1px solid #000; padding: 5px; }
        .matrix-table th { background-color: #e0e0e0; font-weight: bold; }
        .text-left { text-align: left; }
    </style>
</head>
<body>

    <div class="header">
        <h2>LEGER NILAI HASIL BELAJAR SISWA</h2>
        <h3>TAHUN AJARAN {{ \App\Models\TahunAjaran::where('is_active', true)->first()->nama_tahun ?? '-' }}</h3>
    </div>

    <table class="info-table">
        <tr>
            <td width="10%">Kelas</td><td width="40%">: {{ $kelas->nama_kelas }}</td>
            <td width="15%">Wali Kelas</td><td>: {{ $kelas->walikelas->name ?? $kelas->walikelas->nama_guru ?? '-' }}</td>
        </tr>
    </table>

    <table class="matrix-table">
        <thead>
            <tr>
                <th rowspan="2" width="3%">NO</th>
                <th rowspan="2" width="10%">NIS</th>
                <th rowspan="2" class="text-left" width="20%">NAMA SISWA</th>
                <th rowspan="2" width="3%">L/P</th>
                <th colspan="{{ $mapels->count() }}">MATA PELAJARAN</th>
                <th rowspan="2" width="5%">TOTAL</th>
                <th rowspan="2" width="5%">RATA2</th>
                <th rowspan="2" width="5%">RANK</th>
            </tr>
            <tr>
                @foreach($mapels as $mapel)
                    <th>{{ $mapel->singkatan ?? substr($mapel->nama_mapel, 0, 4) }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($siswas as $index => $s)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $s->nis ?? '-' }}</td>
                    <td class="text-left">{{ $s->nama_lengkap ?? $s->nama }}</td>
                    <td>{{ substr($s->jenis_kelamin ?? $s->jk ?? '-', 0, 1) }}</td>
                    
                    @foreach($mapels as $mapel)
                        <td>{{ $s->nilai_mapel[$mapel->id] ?? '-' }}</td>
                    @endforeach
                    
                    <td><strong>{{ $s->total_nilai }}</strong></td>
                    <td><strong>{{ $s->rata_rata }}</strong></td>
                    <td><strong>{{ $s->ranking }}</strong></td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>