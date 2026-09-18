@extends('layouts.erapor')

@section('title', 'Data Kelompok Kegiatan')

@section('content')
<div class="mb-6 flex justify-between items-end">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Data Kelompok Kegiatan</h1>
        <p class="text-sm text-gray-500 mt-1">Kelola kelompok, anggota, dan nilai projek kokurikuler kelas Anda.</p>
    </div>
    <button class="flex items-center gap-2 px-4 py-2 bg-maarif-600 text-white rounded-lg text-sm font-bold shadow-sm hover:bg-maarif-700 transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
        Filter Data
    </button>
</div>

<!-- Tabel Data Utama -->
<div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
    <div class="p-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
        <div class="flex items-center gap-2">
            <span class="text-sm text-gray-600 font-medium">Tampilkan</span>
            <select class="border border-gray-200 rounded-lg text-sm px-3 py-1.5 focus:ring-maarif-500 outline-none">
                <option>10</option>
                <option>25</option>
                <option>50</option>
            </select>
            <span class="text-sm text-gray-600 font-medium">data</span>
        </div>
        <div class="relative">
            <input type="text" placeholder="Cari..." class="border border-gray-200 rounded-lg text-sm pl-3 pr-4 py-1.5 focus:ring-maarif-500 outline-none w-64">
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-700 text-sm tracking-wider border-b border-gray-200">
                    <th class="px-6 py-4 font-extrabold w-16 text-center">No.</th>
                    <th class="px-6 py-4 font-extrabold">Nama Kelompok Kegiatan</th>
                    <th class="px-6 py-4 font-extrabold w-48 text-center">Kelas</th>
                    <th class="px-6 py-4 font-extrabold w-56">Koordinator</th>
                    <th class="px-6 py-4 font-extrabold text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($kelompok_list as $index => $kel)
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="px-6 py-4 text-sm text-gray-500 text-center font-medium">{{ $index + 1 }}</td>
                    <td class="px-6 py-4 text-sm text-gray-900 font-bold">{{ $kel->nama_kelompok }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600 text-center font-semibold">{{ $kel->kelas }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600 uppercase">{{ $kel->koordinator }}</td>
                    
                    <td class="px-6 py-4">
                        <div class="flex items-center justify-center gap-2">
                            <!-- Tombol Anggota Kelompok (Biru) -->
                            <a href="{{ route('erapor.walas.kokurikuler.anggota', $kel->id) }}" class="inline-flex items-center justify-center gap-1.5 px-4 py-1.5 bg-blue-50 text-blue-700 border border-blue-200 rounded-full text-xs font-extrabold hover:bg-blue-600 hover:text-white transition-all shadow-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                Anggota Kelompok
                            </a>

                            <!-- Tombol Kelola Kegiatan & Input Nilai (Hijau Si-Mandaka) -->
                            <a href="{{ route('erapor.walas.kokurikuler.kegiatan', $kel->id) }}" class="inline-flex items-center justify-center gap-1.5 px-4 py-1.5 bg-maarif-50 text-maarif-700 border border-maarif-200 rounded-full text-xs font-extrabold hover:bg-maarif-600 hover:text-white transition-all shadow-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                                Kelola Kegiatan & Input Nilai
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-gray-500 font-medium">Belum ada kelompok kegiatan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="p-4 border-t border-gray-100 flex justify-between items-center bg-gray-50/50">
        <span class="text-xs text-gray-500 font-medium">Menampilkan 1 - 1 dari 1 data</span>
        <div class="flex gap-1">
            <button class="px-3 py-1 border border-gray-200 rounded text-gray-400 bg-white cursor-not-allowed text-sm">Prev</button>
            <button class="px-3 py-1 border border-maarif-500 rounded bg-maarif-50 text-maarif-700 font-bold text-sm">1</button>
            <button class="px-3 py-1 border border-gray-200 rounded text-gray-400 bg-white cursor-not-allowed text-sm">Next</button>
        </div>
    </div>
</div>
@endsection