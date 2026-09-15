@extends('layouts.erapor')

@section('title', 'Data Mata Pelajaran')

@section('content')
    <div class="mb-8 flex flex-col sm:flex-row sm:items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Mata Pelajaran (Mapel)</h1>
            <p class="text-sm text-gray-500 font-medium mt-1">Daftar muatan pelajaran yang tersinkronisasi dengan sistem kurikulum Si-Mandaka.</p>
        </div>
        <div>
            <span class="px-4 py-2 bg-gray-100 text-gray-600 font-bold rounded-xl text-sm border border-gray-200 shadow-sm">
                Mode Read-Only
            </span>
        </div>
    </div>

    <!-- Kotak Tabel -->
    <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">
        
        <!-- Header Tabel (Search & Filter) -->
        <div class="p-5 border-b border-gray-100 bg-gray-50/30">
            <form action="{{ route('erapor.mata_pelajaran') }}" method="GET" class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                
                <div class="relative w-full sm:max-w-md flex items-center">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau kode mapel..." class="w-full px-4 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-maarif-600 focus:border-transparent transition-all bg-white shadow-sm" onchange="this.form.submit()">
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
            <table class="w-full text-left border-collapse min-w-[1000px]">
                <thead>
                    <tr class="bg-white border-b border-gray-100 text-gray-400 text-[11px] uppercase tracking-wider">
                        <th class="px-6 py-4 font-bold w-16 text-center">No</th>
                        <th class="px-6 py-4 font-bold w-32">Kode Mapel</th>
                        <th class="px-6 py-4 font-bold">Nama Mata Pelajaran</th>
                        <th class="px-6 py-4 font-bold w-32 text-center">Kelompok</th>
                        <th class="px-6 py-4 font-bold w-48 text-center">Urutan (X | XI | XII)</th>
                        <th class="px-6 py-4 font-bold w-64">Distribusi Kelas & Pengampu</th>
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
                                    {{ $m->kode_mapel ?? $m->kode_pelajaran ?? $m->kode ?? '-' }}
                                </span>
                            </td>
                            
                            <td class="px-6 py-4">
                                <div class="font-bold text-gray-900 text-sm">
                                    {{ $m->nama_mapel ?? $m->nama_pelajaran ?? 'Nama Mapel' }}
                                </div>
                            </td>
                            
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-slate-50 text-slate-600 border border-slate-200 rounded-md text-[11px] font-bold">
                                    {{ $m->kelompok ?? $m->kelompok_mapel ?? 'Umum' }}
                                </span>
                            </td>

                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-1.5 text-[10px] font-bold">
                                    <span class="px-2 py-0.5 bg-blue-50 text-blue-700 border border-blue-200 rounded shadow-sm">X: {{ $m->urutan_x ?? '-' }}</span>
                                    <span class="px-2 py-0.5 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded shadow-sm">XI: {{ $m->urutan_xi ?? '-' }}</span>
                                    <span class="px-2 py-0.5 bg-purple-50 text-purple-700 border border-purple-200 rounded shadow-sm">XII: {{ $m->urutan_xii ?? '-' }}</span>
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex flex-wrap gap-1.5 max-w-[300px] max-h-16 overflow-y-auto custom-scrollbar pr-2">
                                    @forelse($m->kelas as $k)
                                        <span class="px-2 py-1 bg-indigo-50 text-indigo-700 text-[10px] font-bold rounded shadow-sm border border-indigo-100">
                                            {{ $k->nama_kelas }} : <span class="font-normal">{{ isset($guruDict) && $k->pivot->guru_id ? ($guruDict[$k->pivot->guru_id] ?? 'Guru Terdaftar') : 'Belum Diatur' }}</span>
                                        </span>
                                    @empty
                                        <span class="text-xs text-gray-400 italic">Belum ada mapping kelas</span>
                                    @endforelse
                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">
                                <span class="inline-block px-4 py-2 bg-gray-100 text-gray-500 rounded-lg text-sm font-semibold mb-2 border border-gray-200">Data Kosong</span>
                                <p class="text-gray-400 font-medium text-sm mt-2">Tidak ada data mata pelajaran yang ditemukan.</p>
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