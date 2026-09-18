@extends('layouts.erapor')
@section('title', 'Leger Nilai')

@section('content')
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Leger Nilai</h1>
            <p class="text-sm text-gray-500 font-medium mt-1">Rekapitulasi seluruh nilai akademik siswa per kelas.</p>
        </div>
        <button onclick="document.getElementById('modalFilter').classList.remove('hidden')" class="bg-white border border-gray-200 text-gray-700 hover:bg-gray-50 px-5 py-2.5 rounded-xl font-bold text-sm transition-colors flex items-center gap-2 shadow-sm shrink-0">
            <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
            Filter Data
        </button>
    </div>

    <!-- Kotak Tabel (Tema Si-Mandaka) -->
    <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">
        <div class="p-5 border-b border-gray-100 bg-gray-50/30 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="text-sm text-gray-600 font-medium">
                Tampilkan <span class="font-bold text-gray-900 px-2 py-1 bg-white border border-gray-200 rounded-lg shadow-sm">10</span> data
            </div>
            <!-- Form Pencarian diarahkan ke Route Walas -->
            <form action="{{ route('erapor.walas.leger') }}" method="GET" class="relative w-full sm:w-72">
                <svg class="w-5 h-5 absolute left-3.5 top-2.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama kelas..." class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-maarif-600 outline-none transition-all bg-white shadow-sm" onchange="this.form.submit()">
            </form>
        </div>

        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse min-w-[700px]">
                <thead>
                    <tr class="bg-white border-b border-gray-100 text-gray-400 text-[11px] uppercase tracking-wider">
                        <th class="px-6 py-4 font-bold w-16 text-center">No</th>
                        <th class="px-6 py-4 font-bold">Nama Kelas</th>
                        <th class="px-6 py-4 font-bold">Wali Kelas</th>
                        <th class="px-6 py-4 font-bold text-center">Tingkat</th>
                        <th class="px-6 py-4 font-bold text-center">Jumlah Siswa</th>
                        <th class="px-6 py-4 font-bold text-center w-28">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <!-- Menggunakan variabel $dataKelas dari Controller Walas -->
                    @forelse($dataKelas as $index => $k)
                        <tr class="hover:bg-gray-50/50 transition-colors bg-white group">
                            <td class="px-6 py-4 text-center font-medium text-gray-500 text-sm">{{ $dataKelas->firstItem() + $index }}</td>
                            <td class="px-6 py-4 font-bold text-gray-900 text-sm">{{ $k->nama_kelas }}</td>
                            <td class="px-6 py-4 font-medium text-gray-700 text-sm">{{ $k->walikelas->nama_lengkap ?? $k->walikelas->name ?? $k->walikelas->nama_guru ?? $k->walikelas->nama ?? '-' }}</td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-maarif-50 text-maarif-700 text-xs font-bold rounded-lg border border-maarif-100">
                                    {{ $k->tingkat ?? '-' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="px-3 py-1 bg-gray-100 text-gray-700 font-extrabold rounded-lg text-xs border border-gray-200">
                                    {{ $k->siswas_count ?? 0 }} Orang
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <!-- Tombol Aksi diarahkan ke Route Detail Leger Walas -->
                                <a href="{{ route('erapor.walas.leger.detail', $k->id) }}" class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 bg-emerald-50 text-emerald-600 hover:bg-emerald-500 hover:text-white border border-emerald-200 hover:border-emerald-500 rounded-lg text-[11px] font-bold uppercase transition-colors shadow-sm" title="Detail Leger">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">
                                <div class="w-16 h-16 bg-gray-50 text-gray-300 rounded-full flex items-center justify-center mx-auto mb-3">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                                </div>
                                <span class="text-gray-500 font-medium text-sm">Tidak ada data kelas yang ditemukan.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <!-- Menggunakan variabel $dataKelas untuk Pagination -->
        @if ($dataKelas->hasPages()) <div class="px-6 py-4 border-t border-gray-100 bg-white">{{ $dataKelas->links() }}</div> @endif
    </div>

    <!-- MODAL FILTER TINGKAT KELAS -->
    <div id="modalFilter" class="fixed inset-0 z-[100] flex items-center justify-center bg-gray-900/40 backdrop-blur-sm hidden transition-all">
        <div class="bg-white w-full max-w-sm rounded-2xl shadow-xl overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <h3 class="font-bold text-gray-900 text-lg flex items-center gap-2">
                    <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                    Filter Kelas
                </h3>
                <button type="button" onclick="document.getElementById('modalFilter').classList.add('hidden')" class="text-gray-400 hover:text-gray-600 transition-colors"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
            </div>
            <!-- Form Filter diarahkan ke Route Walas -->
            <form action="{{ route('erapor.walas.leger') }}" method="GET" class="p-6">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1.5">Tingkat Kelas</label>
                        <select name="tingkat" class="w-full px-4 py-2 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-maarif-600 outline-none bg-gray-50 focus:bg-white transition-colors cursor-pointer">
                            <option value="">-- Semua Tingkat --</option>
                            <option value="X" {{ request('tingkat') == 'X' ? 'selected' : '' }}>Tingkat X</option>
                            <option value="XI" {{ request('tingkat') == 'XI' ? 'selected' : '' }}>Tingkat XI</option>
                            <option value="XII" {{ request('tingkat') == 'XII' ? 'selected' : '' }}>Tingkat XII</option>
                        </select>
                    </div>
                </div>
                <div class="mt-8 flex justify-end gap-3">
                    <button type="button" onclick="document.getElementById('modalFilter').classList.add('hidden')" class="px-5 py-2.5 text-gray-600 font-bold text-sm hover:bg-gray-100 rounded-xl transition-colors">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-maarif-700 hover:bg-maarif-800 text-white font-bold text-sm rounded-xl shadow-sm transition-colors">Terapkan Filter</button>
                </div>
            </form>
        </div>
    </div>
@endsection