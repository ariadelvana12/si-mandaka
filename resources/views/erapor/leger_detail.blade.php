@extends('layouts.erapor')
@section('title', 'Detail Leger Nilai')

@section('content')
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ route('erapor.leger') }}" class="inline-flex items-center gap-1 text-sm font-bold text-gray-500 hover:text-maarif-700 mb-2 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg> Kembali ke Leger
            </a>
            <h1 class="text-2xl font-bold text-gray-900">Leger Nilai Kelas {{ $kelas->nama_kelas }}</h1>
        </div>
        
        <div class="flex items-center gap-2 shrink-0">
            <!-- Tombol Excel -->
            <a href="{{ route('erapor.leger.excel', $kelas->id) }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-50 text-emerald-600 hover:bg-emerald-500 hover:text-white border border-emerald-200 hover:border-emerald-500 rounded-xl text-sm font-bold transition-colors shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg> 
                Export Excel
            </a>
            <!-- Tombol PDF -->
            <a href="{{ route('erapor.leger.pdf', $kelas->id) }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2.5 bg-red-50 text-red-600 hover:bg-red-500 hover:text-white border border-red-200 hover:border-red-500 rounded-xl text-sm font-bold transition-colors shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg> 
                Cetak PDF
            </a>
        </div>
    </div>

    <!-- Kotak Info Kelas (Tema Si-Mandaka) -->
    <div class="bg-white border border-gray-100 rounded-2xl shadow-sm mb-6 overflow-hidden">
        <div class="p-5 flex flex-col md:flex-row gap-x-12 gap-y-4 text-sm bg-gray-50/50">
            <div class="flex items-center gap-4">
                <span class="font-bold text-gray-500 w-24 uppercase tracking-wider text-[11px]">Nama Kelas</span> 
                <span class="font-bold text-gray-900 text-base">{{ $kelas->nama_kelas }}</span>
            </div>
            <div class="flex items-center gap-4">
                <div class="flex items-center gap-4"><span class="font-bold text-gray-500 w-24 uppercase tracking-wider text-[11px]">Wali Kelas</span> <span class="font-bold text-gray-900 text-base">{{ $kelas->walikelas->nama_lengkap ?? $kelas->walikelas->name ?? $kelas->walikelas->nama_guru ?? $kelas->walikelas->nama ?? '-' }}</span></div>
            <div class="flex items-center gap-4">
                <span class="font-bold text-gray-500 w-24 uppercase tracking-wider text-[11px]">Jumlah Siswa</span> 
                <span class="font-bold text-maarif-600 bg-maarif-50 px-3 py-1.5 rounded-lg border border-maarif-100">{{ $siswas->count() }} Orang</span>
            </div>
        </div>
    </div>

    <!-- Tabel Matriks Leger Nilai (Tema Si-Mandaka) -->
    <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden text-sm">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-center border-collapse whitespace-nowrap min-w-[1200px]">
                <thead>
                    <!-- Header Grouping -->
                    <tr>
                        <th colspan="4" class="px-4 py-3 bg-white border-b border-gray-100"></th>
                        <th colspan="{{ $mapels->count() }}" class="px-4 py-3 bg-maarif-50 text-maarif-700 border-b border-gray-100 font-extrabold uppercase tracking-widest text-[11px] rounded-tl-xl rounded-tr-xl">
                            Nilai Mata Pelajaran
                        </th>
                        <th colspan="3" class="px-4 py-3 bg-emerald-50 text-emerald-700 border-b border-gray-100 font-extrabold uppercase tracking-widest text-[11px] rounded-tl-xl rounded-tr-xl">
                            Rekapitulasi
                        </th>
                    </tr>
                    <!-- Header Kolom -->
                    <tr class="bg-gray-50 text-gray-500 text-[11px] uppercase tracking-wider border-b border-gray-100">
                        <th class="px-4 py-4 font-bold border-r border-gray-100 w-12 text-center">No</th>
                        <th class="px-4 py-4 font-bold border-r border-gray-100 text-left">NIS</th>
                        <th class="px-4 py-4 font-bold border-r border-gray-100 text-left">Nama Siswa</th>
                        <th class="px-4 py-4 font-bold border-r border-gray-100 text-center">L/P</th>
                        
                        @foreach($mapels as $mapel)
                            <th class="px-3 py-4 font-bold border-r border-gray-100 text-gray-700 bg-white" title="{{ $mapel->nama_mapel }}">
                                {{ $mapel->singkatan ?? substr($mapel->nama_mapel, 0, 4) }}
                            </th>
                        @endforeach
                        
                        <th class="px-4 py-4 font-extrabold border-r border-gray-100 bg-emerald-50 text-emerald-700">Total</th>
                        <th class="px-4 py-4 font-extrabold border-r border-gray-100 bg-emerald-50 text-emerald-700">Rata-Rata</th>
                        <th class="px-4 py-4 font-extrabold bg-emerald-50 text-emerald-700">Rank</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($siswas as $index => $s)
                        <tr class="hover:bg-blue-50/50 transition-colors bg-white group">
                            <td class="px-4 py-3 border-r border-gray-100 text-gray-500 font-medium text-center">{{ $index + 1 }}</td>
                            <td class="px-4 py-3 border-r border-gray-100 text-left font-mono text-gray-500 text-xs">{{ $s->nis ?? '-' }}</td>
                            <td class="px-4 py-3 border-r border-gray-100 text-left font-bold text-gray-900">{{ $s->nama_lengkap ?? $s->nama }}</td>
                            <td class="px-4 py-3 border-r border-gray-100 font-bold text-gray-500 text-center">{{ substr($s->jenis_kelamin ?? $s->jk ?? '-', 0, 1) }}</td>
                            
                            <!-- Nilai per Mata Pelajaran -->
                            @foreach($mapels as $mapel)
                                <td class="px-3 py-3 border-r border-gray-100 font-medium text-gray-700">
                                    {{ $s->nilai_mapel[$mapel->id] ?? '-' }}
                                </td>
                            @endforeach
                            
                            <!-- Rekap -->
                            <td class="px-4 py-3 border-r border-gray-100 font-bold text-gray-900 bg-gray-50/30 group-hover:bg-transparent">{{ $s->total_nilai }}</td>
                            <td class="px-4 py-3 border-r border-gray-100 font-bold text-gray-900 bg-gray-50/30 group-hover:bg-transparent">{{ $s->rata_rata }}</td>
                            <td class="px-4 py-3 font-extrabold text-maarif-700 bg-maarif-50/50 group-hover:bg-maarif-100/50 text-base">{{ $s->ranking }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ 7 + $mapels->count() }}" class="px-6 py-16 text-center">
                                <div class="w-16 h-16 bg-gray-50 text-gray-300 rounded-full flex items-center justify-center mx-auto mb-3">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                                </div>
                                <span class="text-gray-500 font-medium text-sm">Belum ada data siswa di kelas ini.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection