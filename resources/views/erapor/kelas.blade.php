@extends('layouts.erapor')

@section('title', 'Data Kelas')

@section('content')
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Rombongan Belajar (Kelas)</h1>
        <p class="text-sm text-gray-500 font-medium mt-1">Daftar kelas yang tersinkronisasi otomatis (Read-Only) dari manajemen Si-Mandaka.</p>
    </div>

    <!-- Kotak Tabel -->
    <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">
        
        <!-- Header Tabel (Search) -->
        <div class="p-5 border-b border-gray-100 bg-gray-50/30">
            <form action="{{ route('erapor.kelas') }}" method="GET" class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                
                <div class="relative w-full sm:max-w-md flex items-center">
                    <svg class="w-5 h-5 absolute left-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama kelas (misal: X RPL 1)..." class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-maarif-600 focus:border-transparent transition-all bg-white shadow-sm" onchange="this.form.submit()">
                </div>
                
                <div class="flex items-center gap-2 shrink-0">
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
            <table class="w-full text-left border-collapse min-w-[500px]">
                <thead>
                    <tr class="bg-white border-b border-gray-100 text-gray-400 text-[11px] uppercase tracking-wider">
                        <th class="px-6 py-4 font-bold w-16 text-center">No</th>
                        <th class="px-6 py-4 font-bold">Nama Kelas</th>
                        <th class="px-6 py-4 font-bold">Wali Kelas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($kelas as $index => $k)
                        <tr class="hover:bg-gray-50/50 transition-colors bg-white">
                            
                            <td class="px-6 py-4 text-center font-medium text-gray-500 text-sm">
                                {{ $kelas->firstItem() + $index }}
                            </td>
                            
                            <td class="px-6 py-4">
                                <div class="font-bold text-gray-900 text-sm">{{ $k->nama_kelas ?? 'Nama Kelas' }}</div>
                            </td>
                            
                            <td class="px-6 py-4">
                                @php
                                    // 🌟 JURUS PAMUNGKAS PENCARIAN NAMA WALI KELAS 🌟
                                    $namaWali = $k->walikelas->name 
                                             ?? $k->walikelas->nama_lengkap 
                                             ?? $k->guru->nama_guru 
                                             ?? $k->guru->nama_lengkap 
                                             ?? $k->guru->name 
                                             ?? $k->user->name 
                                             ?? $k->user->nama_lengkap 
                                             ?? $k->nama_wali_kelas 
                                             ?? $k->wali_kelas 
                                             ?? 'Belum Ditentukan';
                                             
                                    $inisialWali = $namaWali != 'Belum Ditentukan' ? strtoupper(substr($namaWali, 0, 1)) : '-';
                                @endphp
                                
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-full bg-maarif-50 text-maarif-700 border border-maarif-100 flex items-center justify-center font-extrabold text-[10px] shrink-0">
                                        {{ $inisialWali }}
                                    </div>
                                    <span class="font-medium text-gray-700 text-sm">
                                        {{ $namaWali }}
                                    </span>
                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-16 text-center">
                                <div class="w-16 h-16 bg-gray-50 text-gray-300 rounded-full flex items-center justify-center mx-auto mb-3">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                </div>
                                <span class="text-gray-500 font-medium text-sm">Tidak ada data kelas yang terdaftar di sistem.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($kelas->hasPages())
            <div class="px-6 py-4 border-t border-gray-100 bg-white">
                {{ $kelas->links() }}
            </div>
        @endif

    </div>
@endsection