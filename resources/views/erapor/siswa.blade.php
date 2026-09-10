@extends('layouts.erapor')

@section('title', 'Data Siswa')

@section('content')
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Data Peserta Didik (Siswa)</h1>
        <p class="text-sm text-gray-500 font-medium mt-1">Daftar seluruh siswa yang tersinkronisasi otomatis (Read-Only) dari manajemen utama Si-Mandaka.</p>
    </div>

    <!-- Kotak Tabel -->
    <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">
        
        <!-- Header Tabel (Search & Filter) -->
        <div class="p-5 border-b border-gray-100 bg-gray-50/30">
            <form action="{{ route('erapor.siswa') }}" method="GET" class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                
                <div class="flex flex-col sm:flex-row w-full lg:w-auto gap-3">
                    <!-- Kotak Pencarian -->
                    <div class="relative w-full sm:w-64">
                        <svg class="w-5 h-5 absolute left-3.5 top-2.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, NIS, NISN..." class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-maarif-600 focus:border-transparent transition-all bg-white shadow-sm" onchange="this.form.submit()">
                    </div>
                    
                    <!-- Dropdown Filter Kelas -->
                    <div class="relative w-full sm:w-48">
                        <select name="kelas_id" onchange="this.form.submit()" class="w-full pl-4 pr-10 py-2 border border-gray-200 text-gray-700 text-sm font-medium rounded-xl focus:outline-none focus:ring-2 focus:ring-maarif-600 appearance-none bg-white cursor-pointer shadow-sm hover:border-gray-300 transition-colors">
                            <option value="">-- Semua Kelas --</option>
                            @foreach($listKelas as $k)
                                <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>
                </div>
                
                <!-- Badge Status -->
                <div class="flex items-center gap-2 shrink-0 self-start lg:self-center mt-2 lg:mt-0">
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-wider hidden sm:block mr-2">Status Sinkronisasi</span>
                    <div class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-50 text-blue-600 border border-blue-200 rounded-lg text-xs font-extrabold uppercase shadow-sm">
                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500 animate-pulse"></span>
                        Otomatis
                    </div>
                </div>
            </form>
        </div>

        <!-- Tabel Responsif -->
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse min-w-[800px]">
                <thead>
                    <tr class="bg-white border-b border-gray-100 text-gray-400 text-[11px] uppercase tracking-wider">
                        <th class="px-6 py-4 font-bold w-16 text-center">No</th>
                        <th class="px-6 py-4 font-bold">Informasi Siswa</th>
                        <th class="px-6 py-4 font-bold">Kelas</th>
                        <th class="px-6 py-4 font-bold">Jenis Kelamin</th>
                        <th class="px-6 py-4 font-bold">NIS / NISN</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($siswa as $index => $s)
                        @php
                            // 🌟 JURUS PAMUNGKAS MENDETEKSI NAMA KOLOM 🌟
                            $namaSiswa = $s->nama_lengkap ?? $s->nama ?? 'Tanpa Nama';
                            $jk = $s->jenis_kelamin ?? $s->jk ?? '-';
                            $inisial = strtoupper(substr($namaSiswa, 0, 2));
                        @endphp
                        <tr class="hover:bg-gray-50/50 transition-colors bg-white group">
                            
                            <td class="px-6 py-4 text-center font-medium text-gray-500 text-sm">
                                {{ $siswa->firstItem() + $index }}
                            </td>
                            
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-full bg-maarif-50 border border-maarif-100 text-maarif-700 flex items-center justify-center font-extrabold text-sm shrink-0 shadow-sm">
                                        {{ $inisial }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-gray-900 group-hover:text-maarif-700 transition-colors">{{ $namaSiswa }}</div>
                                        <div class="text-[11px] text-gray-500 font-medium mt-0.5">Terdaftar: {{ $s->created_at ? $s->created_at->format('d M Y') : '-' }}</div>
                                    </div>
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <span class="px-3 py-1 bg-gray-100 text-gray-700 font-extrabold rounded-lg text-xs border border-gray-200">
                                    {{ $s->kelas->nama_kelas ?? 'Tanpa Kelas' }}
                                </span>
                            </td>
                            
                            <td class="px-6 py-4">
                                @if($jk == 'L' || $jk == 'Laki-laki' || $jk == 'Laki-Laki')
                                    <span class="inline-flex items-center gap-1.5 text-blue-600 text-xs font-bold bg-blue-50 px-2.5 py-1 rounded-md border border-blue-100">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                        Laki-Laki
                                    </span>
                                @elseif($jk == 'P' || $jk == 'Perempuan')
                                    <span class="inline-flex items-center gap-1.5 text-pink-600 text-xs font-bold bg-pink-50 px-2.5 py-1 rounded-md border border-pink-100">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                        Perempuan
                                    </span>
                                @else
                                    <span class="text-gray-400 font-medium text-sm">{{ $jk }}</span>
                                @endif
                            </td>
                            
                            <td class="px-6 py-4">
                                <div class="text-sm font-semibold text-gray-700">{{ $s->nis ?? '-' }}</div>
                                <div class="text-[11px] text-gray-400 font-medium mt-0.5">NISN: {{ $s->nisn ?? '-' }}</div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center">
                                <div class="w-16 h-16 bg-gray-50 text-gray-300 rounded-full flex items-center justify-center mx-auto mb-3">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                </div>
                                <span class="text-gray-500 font-medium text-sm">Tidak ada data siswa yang ditemukan.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- 🌟 Area Pagination -->
        @if ($siswa->hasPages())
            <div class="px-6 py-4 border-t border-gray-100 bg-white">
                {{ $siswa->links() }}
            </div>
        @endif

    </div>
@endsection