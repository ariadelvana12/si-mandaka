<table>
    <thead>
        <tr>
            <th colspan="{{ 8 + $mapels->count() }}" style="text-align: center; font-weight: bold; font-size: 14px;">
                LEGER NILAI HASIL BELAJAR SISWA KELAS {{ strtoupper($kelas->nama_kelas) }}
            </th>
        </tr>
        <tr>
            <th colspan="{{ 8 + $mapels->count() }}" style="text-align: center; font-weight: bold;">
                WALI KELAS: {{ strtoupper($kelas->walikelas->name ?? $kelas->walikelas->nama_guru ?? '-') }}
            </th>
        </tr>
        <tr></tr> <!-- Empty row for spacing -->
        <tr>
            <th style="font-weight: bold; text-align: center; border: 1px solid #000;">NO</th>
            <th style="font-weight: bold; text-align: center; border: 1px solid #000;">NIS</th>
            <th style="font-weight: bold; text-align: center; border: 1px solid #000;">NAMA SISWA</th>
            <th style="font-weight: bold; text-align: center; border: 1px solid #000;">L/P</th>
            
            @foreach($mapels as $mapel)
                <th style="font-weight: bold; text-align: center; border: 1px solid #000;">{{ $mapel->nama_mapel }}</th>
            @endforeach
            
            <th style="font-weight: bold; text-align: center; border: 1px solid #000; background-color: #ffff00;">TOTAL</th>
            <th style="font-weight: bold; text-align: center; border: 1px solid #000; background-color: #ffff00;">RATA-RATA</th>
            <th style="font-weight: bold; text-align: center; border: 1px solid #000; background-color: #00b0f0;">RANKING</th>
        </tr>
    </thead>
    <tbody>
        @foreach($siswas as $index => $s)
            <tr>
                <td style="border: 1px solid #000; text-align: center;">{{ $index + 1 }}</td>
                <td style="border: 1px solid #000;">{{ $s->nis ?? '-' }}</td>
                <td style="border: 1px solid #000;">{{ $s->nama_lengkap ?? $s->nama }}</td>
                <td style="border: 1px solid #000; text-align: center;">{{ substr($s->jenis_kelamin ?? $s->jk ?? '-', 0, 1) }}</td>
                
                @foreach($mapels as $mapel)
                    <td style="border: 1px solid #000; text-align: center;">{{ $s->nilai_mapel[$mapel->id] ?? '-' }}</td>
                @endforeach
                
                <td style="border: 1px solid #000; text-align: center; font-weight: bold;">{{ $s->total_nilai }}</td>
                <td style="border: 1px solid #000; text-align: center; font-weight: bold;">{{ $s->rata_rata }}</td>
                <td style="border: 1px solid #000; text-align: center; font-weight: bold;">{{ $s->ranking }}</td>
            </tr>
        @endforeach
    </tbody>
</table>