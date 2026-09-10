@extends('layouts.erapor')

@section('title', 'Data Mata Pelajaran')

@section('content')
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Mata Pelajaran (Mapel)</h1>
        <p class="text-sm text-gray-500 font-medium mt-1">Daftar muatan pelajaran yang tersinkronisasi dengan sistem kurikulum Si-Mandaka.</p>
    </div>

    <!-- Kotak Tabel -->
    <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">
        
        <!-- Header Tabel (Search & Filter) -->
        <div class="p-5 border-b border-gray-100 bg-gray-50/30">
            <form action="{{ route('erapor.mata_pelajaran') }}" method="GET" class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                
                <div class="relative w-full sm:max-w-md flex items-center">
                    <svg class="w-5 h-5 absolute left-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau kode mapel..." class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-maarif-600 focus:border-transparent transition-all bg-white shadow-sm" onchange="this.form.submit()">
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
            <table class="w-full text-left border-collapse min-w-[600px]">
                <thead>
                    <tr class="bg-white border-b border-gray-100 text-gray-400 text-[11px] uppercase tracking-wider">
                        <th class="px-6 py-4 font-bold w-16 text-center">No</th>
                        <th class="px-6 py-4 font-bold">Kode Mapel</th>
                        <th class="px-6 py-4 font-bold">Nama Mata Pelajaran</th>
                        <th class="px-6 py-4 font-bold">Kelompok</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($mapel as $index => $m)
                        <tr class="hover:bg-gray-50/50 transition-colors bg-white">
                            
                            <td class="px-6 py-4 text-center font-medium text-gray-500 text-sm">
                                {{ $mapel->firstItem() + $index }}
                            </td>
                            
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 bg-gray-100 text-gray-600 font-bold rounded-md text-xs font-mono border border-gray-200">
                                    <!-- Logika pintar mengecek nama kolom -->
                                    {{ $m->kode_mapel ?? $m->kode_pelajaran ?? $m->kode ?? '-' }}
                                </span>
                            </td>
                            
                            <td class="px-6 py-4">
                                <!-- Logika pintar mengecek nama kolom -->
                                <div class="font-bold text-gray-900 text-sm">
                                    {{ $m->nama_mapel ?? $m->nama_pelajaran ?? 'Nama Mapel' }}
                                </div>
                            </td>
                            
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center gap-1 text-[11px] font-bold text-gray-500">
                                    <svg class="w-3.5 h-3.5 text-maarif-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                                    <!-- Logika pintar mengecek nama kolom -->
                                    {{ $m->kelompok ?? $m->kelompok_mapel ?? 'Umum' }}
                                </span>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-16 text-center">
                                <div class="w-16 h-16 bg-gray-50 text-gray-300 rounded-full flex items-center justify-center mx-auto mb-3">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477-4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                </div>
                                <span class="text-gray-500 font-medium text-sm">Tidak ada data mata pelajaran yang ditemukan.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($mapel->hasPages())
            <div class="px-6 py-4 border-t border-gray-100 bg-white">
                {{ $mapel->links() }}
            </div>
        @endif

    </div>
@endsection