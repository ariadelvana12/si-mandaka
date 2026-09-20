@extends('layouts.erapor')
@section('title', 'Cetak Rapor Wali Kelas')

@section('content')
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Cetak Rapor</h1>
            <p class="text-sm text-gray-500 font-medium mt-1">Pilih kelas perwalian Anda untuk mencetak dokumen kelengkapan dan rapor semester siswa.</p>
        </div>
    </div>

    <!-- Kotak Tabel (Tema Si-Mandaka) -->
    <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">
        <div class="p-5 border-b border-gray-100 bg-gray-50/30 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="text-sm text-gray-600 font-medium">
                Tampilkan <span class="font-bold text-gray-900 px-2 py-1 bg-white border border-gray-200 rounded-lg shadow-sm">10</span> data
            </div>
            <!-- DIUBAH: Route Form Pencarian ke Walas -->
            <form action="{{ route('erapor.walas.cetakrapor') }}" method="GET" class="relative w-full sm:w-72">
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
                        <th class="px-6 py-4 font-bold text-center">Jumlah Siswa</th>
                        <th class="px-6 py-4 font-bold text-center w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <!-- DIUBAH: Menggunakan $dataKelas dari controller -->
                    @forelse($dataKelas as $index => $k)
                        <tr class="hover:bg-gray-50/50 transition-colors bg-white group">
                            <td class="px-6 py-4 text-center font-medium text-gray-500 text-sm">{{ $dataKelas->firstItem() + $index }}</td>
                            <td class="px-6 py-4 font-bold text-gray-900 text-sm">{{ $k->nama_kelas }}</td>
                            <td class="px-6 py-4 font-medium text-gray-700 text-sm">{{ $k->walikelas->nama_lengkap ?? $k->walikelas->name ?? $k->walikelas->nama_guru ?? '-' }}</td>
                            <td class="px-6 py-4 text-center">
                                <span class="px-3 py-1 bg-gray-100 text-gray-700 font-extrabold rounded-lg text-xs border border-gray-200">
                                    {{ $k->siswas_count ?? 0 }} Orang
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <!-- DIUBAH: Route Tombol Detail ke Walas -->
                                <a href="{{ route('erapor.walas.cetakrapor.detail', $k->id) }}" class="inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-emerald-50 text-emerald-600 hover:bg-emerald-500 hover:text-white border border-emerald-200 hover:border-emerald-500 rounded-xl text-[11px] font-bold uppercase transition-colors shadow-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4h10z"></path></svg>
                                    Cetak
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center text-gray-500 font-medium text-sm">Tidak ada data kelas yang ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <!-- DIUBAH: Pagination menggunakan $dataKelas -->
        @if ($dataKelas->hasPages()) <div class="px-6 py-4 border-t border-gray-100 bg-white">{{ $dataKelas->links() }}</div> @endif
    </div>
@endsection