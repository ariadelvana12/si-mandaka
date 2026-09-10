@extends('layouts.erapor')

@section('title', 'Data Guru')

@section('content')
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Tenaga Pendidik (Guru)</h1>
        <p class="text-sm text-gray-500 font-medium mt-1">Daftar tenaga pendidik yang tersinkronisasi otomatis (Read-Only) dari manajemen utama Si-Mandaka.</p>
    </div>

    <!-- Kotak Tabel -->
    <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">
        
        <!-- Header Tabel (Search & Filter) -->
        <div class="p-5 border-b border-gray-100 bg-gray-50/30">
            <form action="{{ route('erapor.guru') }}" method="GET" class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                
                <div class="relative w-full sm:max-w-md flex items-center">
                    <svg class="w-5 h-5 absolute left-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama guru atau NIP..." class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-maarif-600 focus:border-transparent transition-all bg-white shadow-sm" onchange="this.form.submit()">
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
            <table class="w-full text-left border-collapse min-w-[700px]">
                <thead>
                    <tr class="bg-white border-b border-gray-100 text-gray-400 text-[11px] uppercase tracking-wider">
                        <th class="px-6 py-4 font-bold w-16 text-center">No</th>
                        <th class="px-6 py-4 font-bold">Informasi Guru</th>
                        <th class="px-6 py-4 font-bold">Jenis Kelamin</th>
                        <th class="px-6 py-4 font-bold">Kontak / Email</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($guru as $index => $g)
                        @php
                            // 🌟 JURUS PAMUNGKAS MENDETEKSI NAMA KOLOM 🌟
                            $namaGuru = $g->nama_guru ?? $g->nama ?? $g->nama_lengkap ?? 'Tanpa Nama';
                            $nipGuru = $g->nip ?? $g->nuptk ?? '-';
                            $jk = $g->jenis_kelamin ?? $g->jk ?? '-';
                            $kontak = $g->no_hp ?? $g->no_telp ?? $g->email ?? '-';
                            $inisial = strtoupper(substr($namaGuru, 0, 2));
                        @endphp
                        <tr class="hover:bg-gray-50/50 transition-colors bg-white group">
                            
                            <td class="px-6 py-4 text-center font-medium text-gray-500 text-sm">
                                {{ $guru->firstItem() + $index }}
                            </td>
                            
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-full bg-maarif-50 border border-maarif-100 text-maarif-700 flex items-center justify-center font-extrabold text-sm shrink-0 shadow-sm">
                                        {{ $inisial }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-gray-900 group-hover:text-maarif-700 transition-colors">{{ $namaGuru }}</div>
                                        <div class="text-[11px] text-gray-500 font-medium mt-0.5">NIP: <span class="font-mono text-gray-600">{{ $nipGuru }}</span></div>
                                    </div>
                                </div>
                            </td>
                            
                            <td class="px-6 py-4">
                                @if($jk == 'L' || $jk == 'Laki-laki')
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
                                <span class="text-sm font-semibold text-gray-600">{{ $kontak }}</span>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-16 text-center">
                                <div class="w-16 h-16 bg-gray-50 text-gray-300 rounded-full flex items-center justify-center mx-auto mb-3">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path></svg>
                                </div>
                                <span class="text-gray-500 font-medium text-sm">Tidak ada data guru yang ditemukan.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- 🌟 Area Pagination -->
        @if ($guru->hasPages())
            <div class="px-6 py-4 border-t border-gray-100 bg-white">
                {{ $guru->links() }}
            </div>
        @endif

    </div>
@endsection