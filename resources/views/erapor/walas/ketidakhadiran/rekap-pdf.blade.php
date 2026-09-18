<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Kehadiran - Kelas {{ $kelas->nama_kelas }}</title>
    <style>
        /* Konfigurasi Kertas A4 Landscape */
        @page {
            margin: 1.5cm 1cm; /* Margin Atas-Bawah 1.5cm, Kiri-Kanan 1cm */
        }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 10px; /* Diperkecil sedikit agar muat 31 kolom */
            color: #333;
            line-height: 1.2;
        }

        /* --- KOP SURAT --- */
        .kop-surat {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        .kop-surat td {
            border: none;
            padding: 0;
        }
        .kop-teks {
            text-align: center;
        }
        .kop-teks h1 { margin: 0; font-size: 18px; text-transform: uppercase; letter-spacing: 1px; }
        .kop-teks h2 { margin: 0; font-size: 14px; font-weight: normal; letter-spacing: 0.5px; }
        .kop-teks h3 { margin: 2px 0 5px 0; font-size: 20px; font-weight: bold; text-transform: uppercase; }
        .kop-teks p { margin: 0; font-size: 11px; font-style: italic; }
        .garis-kop {
            border: 0;
            border-top: 3px solid #000;
            border-bottom: 1px solid #000;
            height: 2px;
            margin-bottom: 15px;
        }

        /* --- JUDUL & INFO --- */
        .judul-laporan {
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 15px;
            text-transform: uppercase;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
            font-size: 11px;
            font-weight: bold;
        }
        .info-table td { border: none; padding: 2px 0; }

        /* --- TABEL UTAMA --- */
        .table-data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .table-data th, .table-data td {
            border: 1px solid #333;
            padding: 4px 2px;
            text-align: center;
            vertical-align: middle;
        }
        .table-data th {
            background-color: #f3f4f6;
            font-weight: bold;
            font-size: 10px;
        }
        .table-data .col-nama {
            text-align: left;
            padding-left: 6px;
            width: 15%; /* Jatah area nama siswa (agak lebar) */
            white-space: nowrap;
        }
        .table-data .col-tgl {
            width: 2.2%; /* Lebar presisi untuk angka tanggal 1-31 */
        }
        .table-data .col-rekap {
            width: 2.5%;
            background-color: #f9fafb;
        }

        /* Pewarnaan Status H/S/I/A */
        .status-h { background-color: #e6f4ea; color: #166534; font-weight: bold; }
        .status-s { background-color: #fef9c3; color: #a16207; font-weight: bold; }
        .status-i { background-color: #e0f2fe; color: #075985; font-weight: bold; }
        .status-a { background-color: #fee2e2; color: #991b1b; font-weight: bold; }
        .status-kosong { background-color: #ffffff; color: #ccc; }

        /* --- AREA TANDA TANGAN --- */
        .table-ttd {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            page-break-inside: avoid;
        }
        .table-ttd td {
            border: none;
            padding: 0;
            text-align: center;
            font-size: 11px;
        }
    </style>
</head>
<body>

    <!-- KOP SURAT RESMI -->
    <table class="kop-surat">
        <tr>
            <!-- Placeholder Logo Kiri (Silakan sesuaikan URL/Path-nya nanti) -->
            <td style="width: 15%; text-align: center;">
                <!-- <img src="logo.png" width="80" alt="Logo"> -->
            </td>
            <td style="width: 70%;" class="kop-teks">
                <h2>PEMERINTAH PROVINSI JAWA BARAT</h2>
                <h2>DINAS PENDIDIKAN</h2>
                <h3>SMK MA'ARIF CICALENGKA</h3>
                <p>Jl. Raya Cicalengka No. 123, Cicalengka, Kab. Bandung 40395</p>
                <p>Website: www.smkmaarif.sch.id | Email: info@smkmaarif.sch.id</p>
            </td>
            <!-- Placeholder Logo Kanan -->
            <td style="width: 15%; text-align: center;"></td>
        </tr>
    </table>
    <hr class="garis-kop">

    <div class="judul-laporan">REKAPITULASI KEHADIRAN SISWA BULANAN</div>

    @php
        $namaBulan = ['01'=>'Januari', '02'=>'Februari', '03'=>'Maret', '04'=>'April', '05'=>'Mei', '06'=>'Juni', '07'=>'Juli', '08'=>'Agustus', '09'=>'September', '10'=>'Oktober', '11'=>'November', '12'=>'Desember'];
        $bulanTerpilih = $namaBulan[sprintf('%02d', $bulan)];
    @endphp

    <!-- INFO KELAS & BULAN -->
    <table class="info-table">
        <tr>
            <td style="width: 10%;">Kelas</td>
            <td style="width: 2%;">:</td>
            <td style="width: 50%;">{{ $kelas->nama_kelas }}</td>
            <td style="width: 10%;">Bulan</td>
            <td style="width: 2%;">:</td>
            <td style="width: 26%;">{{ $bulanTerpilih }} {{ $tahun }}</td>
        </tr>
        <tr>
            <td>Wali Kelas</td>
            <td>:</td>
            <td>.......................................................</td>
            <td>Tahun Ajaran</td>
            <td>:</td>
            <td>{{ $tahun }}/{{ $tahun+1 }}</td>
        </tr>
    </table>

    <!-- TABEL DATA -->
    <table class="table-data">
        <thead>
            <tr>
                <th rowspan="2" style="width: 3%;">No</th>
                <th rowspan="2" class="col-nama">Nama Lengkap Siswa</th>
                <th colspan="{{ $jumlahHari }}">Tanggal Kehadiran</th>
                <th colspan="4">Total</th>
            </tr>
            <tr>
                <!-- Generate angka 1 sampai hari terakhir (28/29/30/31) -->
                @for ($i = 1; $i <= $jumlahHari; $i++)
                    <th class="col-tgl">{{ $i }}</th>
                @endfor
                <!-- Header Rekap -->
                <th class="col-rekap" title="Hadir">H</th>
                <th class="col-rekap" title="Sakit">S</th>
                <th class="col-rekap" title="Izin">I</th>
                <th class="col-rekap" title="Alpa">A</th>
            </tr>
        </thead>
        <tbody>
            @foreach($siswas as $index => $siswa)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="col-nama">{{ strtoupper($siswa->nama_lengkap) }}</td>
                    
                    @for ($i = 1; $i <= $jumlahHari; $i++)
                        @php
                            $tglFormat = sprintf('%02d', $i);
                            $status = $siswa->absen_harian[$tglFormat]->status ?? '-';
                            
                            $colorClass = 'status-kosong';
                            if($status == 'H') $colorClass = 'status-h';
                            elseif($status == 'S') $colorClass = 'status-s';
                            elseif($status == 'I') $colorClass = 'status-i';
                            elseif($status == 'A') $colorClass = 'status-a';
                        @endphp
                        <td class="{{ $colorClass }}">{{ $status == '-' ? '' : $status }}</td>
                    @endfor
                    
                    <td style="font-weight: bold;">{{ $siswa->total_H }}</td>
                    <td style="font-weight: bold;">{{ $siswa->total_S }}</td>
                    <td style="font-weight: bold;">{{ $siswa->total_I }}</td>
                    <td style="font-weight: bold;">{{ $siswa->total_A }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- AREA TANDA TANGAN -->
    <table class="table-ttd">
        <tr>
            <td style="width: 60%;"></td>
            <td style="width: 40%; text-align: left; padding-left: 50px;">
                Cicalengka, ............................ {{ $tahun }}<br>
                Wali Kelas / Guru Pembimbing,<br>
                <br><br><br><br><br>
                <strong>_________________________________</strong><br>
                NIP. 
            </td>
        </tr>
    </table>

</body>
</html>