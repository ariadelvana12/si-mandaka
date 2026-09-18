@extends('layouts.erapor')

@section('title', 'Anggota Kelompok P5')

@section('content')
<!-- Tombol Kembali & Judul (Persis Video) -->
<div class="mb-6 flex items-center gap-4">
    <a href="{{ route('erapor.walas.kokurikuler') }}" class="p-2 bg-white border border-gray-200 rounded-lg text-gray-500 hover:bg-gray-50 hover:text-maarif-600 transition-colors">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
    </a>
    <h1 class="text-2xl font-bold text-gray-900">Anggota Kelompok</h1>
</div>

<!-- Kartu Info Kelompok -->
<div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-5 mb-6 flex flex-col gap-2">
    <div class="grid grid-cols-12 gap-4">
        <div class="col-span-3 text-sm font-bold text-gray-500">Nama Kelompok</div>
        <div class="col-span-9 text-sm font-extrabold text-gray-900">: {{ $kelompok->nama_kelompok }}</div>
    </div>
    <div class="grid grid-cols-12 gap-4">
        <div class="col-span-3 text-sm font-bold text-gray-500">Kelas</div>
        <div class="col-span-9 text-sm font-bold text-gray-800">: {{ $kelompok->kelas }}</div>
    </div>
    <div class="grid grid-cols-12 gap-4">
        <div class="col-span-3 text-sm font-bold text-gray-500">Guru/Koordinator</div>
        <div class="col-span-9 text-sm font-bold text-gray-800">: {{ $kelompok->koordinator }}</div>
    </div>
</div>

<!-- Tombol Tambah & Tabel Siswa -->
<div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
    <div class="p-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
        <button class="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-bold shadow-sm hover:bg-blue-700 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Tambah Anggota Kelompok
        </button>
        <div class="relative">
            <input type="text" placeholder="Cari Siswa..." class="border border-gray-200 rounded-lg text-sm pl-3 pr-4 py-1.5 focus:ring-blue-500 outline-none w-64">
        </div>
    </div>

    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-gray-50 text-gray-700 text-sm tracking-wider border-b border-gray-200">
                <th class="px-6 py-4 font-extrabold w-16 text-center">No.</th>
                <th class="px-6 py-4 font-extrabold w-48 text-center">NIS</th>
                <th class="px-6 py-4 font-extrabold flex-1">Nama Siswa</th>
                <th class="px-6 py-4 font-extrabold w-24 text-center">L/P</th>
                <th class="px-6 py-4 font-extrabold w-24 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($anggota_list as $index => $siswa)
            <tr class="hover:bg-gray-50/50 transition-colors">
                <td class="px-6 py-3 text-sm text-gray-500 text-center font-medium">{{ $index + 1 }}</td>
                <td class="px-6 py-3 text-sm text-gray-600 text-center font-semibold">{{ $siswa->nis ?? $siswa->nisn ?? '-' }}</td>
                <td class="px-6 py-3 text-sm text-gray-900 font-bold uppercase">{{ $siswa->nama_lengkap ?? $siswa->nama ?? 'Tanpa Nama' }}</td>
                <td class="px-6 py-3 text-sm text-gray-600 text-center font-bold">{{ strtoupper($siswa->jenis_kelamin ?? 'L') }}</td>
                <td class="px-6 py-3 text-center">
                    <button class="px-3 py-1.5 bg-red-50 text-red-600 border border-red-200 rounded-md text-xs font-bold hover:bg-red-600 hover:text-white transition-colors">
                        Hapus
                    </button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-6 py-6 text-center text-gray-500 font-medium">Belum ada anggota.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection