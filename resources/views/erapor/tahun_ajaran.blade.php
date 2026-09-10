@extends('layouts.erapor')

@section('title', 'Data Tahun Ajaran')

@section('content')
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Data Tahun Ajaran</h1>
        <p class="text-sm text-gray-500 font-medium mt-1">Sistem E-Rapor akan menggunakan Tahun Ajaran aktif untuk memfilter cetak rapor.</p>
    </div>

    <!-- 🌟 HIGHLIGHT TAHUN AJARAN AKTIF -->
    @if($ta_aktif)
    <div class="bg-gradient-to-r from-maarif-800 to-maarif-600 rounded-3xl p-8 text-white shadow-lg mb-8 flex flex-col md:flex-row md:items-center justify-between gap-6 relative overflow-hidden">
        <!-- Dekorasi Background -->
        <div class="absolute -right-10 -top-10 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
        
        <div class="relative z-10">
            <div class="flex items-center gap-2 mb-2">
                <span class="flex items-center gap-1.5 px-2.5 py-1 bg-green-400 text-green-950 text-[10px] font-extrabold uppercase tracking-widest rounded-lg shadow-sm">
                    <span class="w-1.5 h-1.5 rounded-full bg-green-950 animate-pulse"></span>
                    Aktif Digunakan
                </span>
            </div>
            <h2 class="text-4xl font-extrabold tracking-tight">{{ $ta_aktif->tahun }}</h2>
            <p class="text-maarif-100 font-medium text-lg mt-1">Semester {{ $ta_aktif->semester }}</p>
        </div>
        
        <div class="relative z-10 bg-white/10 backdrop-blur-sm border border-white/20 p-5 rounded-2xl md:w-1/3 shrink-0">
            <div class="flex items-start gap-3">
                <div class="p-2 bg-white/20 rounded-lg text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <h4 class="font-bold text-white mb-1">Informasi</h4>
                    <p class="text-xs text-maarif-50 leading-relaxed">
                        Data ini terhubung langsung dengan Si-Mandaka. Jika ingin mengganti tahun ajaran, silakan ubah dari menu Pengaturan di Dashboard Utama.
                    </p>
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="bg-red-50 border border-red-200 rounded-2xl p-6 mb-8 flex items-start gap-4">
        <div class="text-red-500 bg-red-100 p-2 rounded-xl">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
        </div>
        <div>
            <h3 class="font-bold text-red-800 text-lg">Peringatan! Tidak ada Tahun Ajaran Aktif.</h3>
            <p class="text-sm text-red-600 font-medium mt-1">Sistem E-Rapor tidak dapat digunakan secara maksimal. Segera hubungi Administrator Si-Mandaka untuk mengaktifkan salah satu Tahun Ajaran.</p>
        </div>
    </div>
    @endif

    <!-- 🌟 TABEL RIWAYAT TAHUN AJARAN -->
    <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">
        
        <div class="p-5 border-b border-gray-100 bg-gray-50/30 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <h3 class="font-bold text-gray-800">Riwayat Tahun Ajaran</h3>
            <form action="{{ route('erapor.tahun_ajaran') }}" method="GET" class="relative w-full sm:max-w-xs flex items-center">
                <svg class="w-5 h-5 absolute left-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari tahun atau semester..." class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-maarif-600 transition-all bg-white shadow-sm" onchange="this.form.submit()">
            </form>
        </div>

        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse min-w-[500px]">
                <thead>
                    <tr class="bg-white border-b border-gray-100 text-gray-400 text-[11px] uppercase tracking-wider">
                        <th class="px-6 py-4 font-bold">Periode / Tahun Ajaran</th>
                        <th class="px-6 py-4 font-bold">Semester</th>
                        <th class="px-6 py-4 font-bold text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($semua_ta as $ta)
                        @php
                            // Mengecek apakah statusnya aktif menggunakan is_active atau tulisan 'Aktif'
                            $isAktif = $ta->is_active == 1;
                        @endphp
                        <tr class="hover:bg-gray-50/50 transition-colors bg-white">
                            
                            <td class="px-6 py-4">
                                <div class="font-bold text-gray-900">{{ $ta->tahun }}</div>
                                <div class="text-[11px] text-gray-400 font-medium mt-0.5">Dibuat: {{ $ta->created_at ? $ta->created_at->format('d M Y') : '-' }}</div>
                            </td>
                            
                            <td class="px-6 py-4">
                                <span class="font-semibold text-gray-600">{{ $ta->semester }}</span>
                            </td>
                            
                            <td class="px-6 py-4 text-right">
                                @if($isAktif)
                                    <span class="inline-flex items-center gap-1 px-3 py-1.5 bg-green-50 text-green-600 border border-green-200 rounded-lg text-[11px] font-extrabold uppercase">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-3 py-1.5 bg-gray-50 text-gray-500 border border-gray-200 rounded-lg text-[11px] font-extrabold uppercase">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-12 text-center text-gray-500 text-sm font-medium">
                                Belum ada data Tahun Ajaran yang terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($semua_ta->hasPages())
            <div class="px-6 py-4 border-t border-gray-100 bg-white">
                {{ $semua_ta->links() }}
            </div>
        @endif

    </div>
@endsection