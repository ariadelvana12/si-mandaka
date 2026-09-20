@extends('layouts.erapor')

@section('title', 'Deskripsi Capaian Kokurikuler')

@section('content')
<div class="mb-4 flex items-center gap-4">
    <a href="{{ route('erapor.walas.kokurikuler.kegiatan', $kelompok->id) }}" class="p-2 bg-white border border-gray-200 rounded-lg text-gray-500 hover:bg-gray-50 hover:text-blue-600 transition-colors">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
    </a>
    <h1 class="text-2xl font-bold text-gray-900">Deskripsi Capaian Kokurikuler</h1>
</div>

<!-- Alert Biru Persis Video -->
<div class="mb-6 px-4 py-3 bg-blue-50 text-blue-800 border border-blue-200 rounded-xl font-medium text-sm flex justify-between items-center">
    <span>Deskripsi capaian akan terisi otomatis berdasarkan input predikat nilai kokurikuler.</span>
    <button class="text-blue-500 hover:text-blue-800">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
    </button>
</div>

@if(session('success'))
<div class="mb-5 px-4 py-3 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-xl font-bold text-sm flex items-center gap-2">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
    {{ session('success') }}
</div>
@endif

<!-- KARTU HEADER -->
<div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-5 mb-6">
    <div class="grid grid-cols-12 gap-3 mb-2">
        <div class="col-span-3 text-sm font-bold text-gray-700">Nama Kelompok</div>
        <div class="col-span-9 text-sm font-semibold text-gray-900">: {{ $kelompok->nama_kelompok }}</div>
    </div>
    <div class="grid grid-cols-12 gap-3 mb-2">
        <div class="col-span-3 text-sm font-bold text-gray-700">Kelas</div>
        <div class="col-span-9 text-sm font-semibold text-gray-900">: {{ $kelompok->kelas }}</div>
    </div>
    <div class="grid grid-cols-12 gap-3 mb-2">
        <div class="col-span-3 text-sm font-bold text-gray-700">Guru/Koordinator</div>
        <div class="col-span-9 text-sm font-semibold text-gray-900">: {{ $kelompok->koordinator }}</div>
    </div>
    <div class="grid grid-cols-12 gap-3">
        <div class="col-span-3 text-sm font-bold text-gray-700">Nama Kegiatan</div>
        <div class="col-span-9 text-sm font-semibold text-gray-900">: {{ $kegiatan->nama_kegiatan }}</div>
    </div>
</div>

<form action="{{ route('erapor.walas.kokurikuler.deskripsi.simpan', ['kelompok_id' => $kelompok->id, 'kegiatan_id' => $kegiatan->id]) }}" method="POST">
    @csrf
    
    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden mb-6">
        <div class="p-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
            <!-- Tombol Kuning: Input Nilai Kokurikuler (Balik ke halaman Nilai) -->
            <a href="{{ route('erapor.walas.kokurikuler.nilai', ['kelompok_id' => $kelompok->id, 'kegiatan_id' => $kegiatan->id]) }}" class="flex items-center gap-1.5 px-4 py-2 bg-yellow-400 text-yellow-900 rounded-lg text-sm font-extrabold shadow-sm hover:bg-yellow-500 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                Input Nilai Kokurikuler
            </a>
            <input type="text" placeholder="Cari..." class="border border-gray-200 rounded-lg text-sm pl-3 pr-4 py-2 focus:ring-blue-500 outline-none w-48">
        </div>

        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-700 text-xs tracking-wider border-b border-gray-200">
                    <th class="px-4 py-4 font-extrabold w-12 text-center">No.</th>
                    <th class="px-4 py-4 font-extrabold w-32 text-center">NIS</th>
                    <th class="px-4 py-4 font-extrabold w-56">Nama</th>
                    <th class="px-4 py-4 font-extrabold w-16 text-center">L/P</th>
                    <th class="px-4 py-4 font-extrabold flex-1 text-center">Deskripsi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($anggota_list as $index => $siswa)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-4 py-4 text-sm text-gray-500 text-center font-medium">{{ $index + 1 }}</td>
                        <td class="px-4 py-4 text-sm text-gray-600 text-center font-semibold">{{ $siswa->nis ?? $siswa->nisn ?? '-' }}</td>
                        <td class="px-4 py-4 text-sm text-gray-900 font-bold uppercase">{{ $siswa->nama_lengkap ?? $siswa->nama ?? 'Tanpa Nama' }}</td>
                        <td class="px-4 py-4 text-sm text-gray-600 text-center font-bold">{{ strtoupper($siswa->jenis_kelamin ?? 'L') }}</td>
                        <td class="px-4 py-3">
                            <textarea name="deskripsi[{{ $siswa->id }}]" rows="2" class="w-full border {{ empty($siswa->auto_deskripsi) ? 'border-red-300 bg-red-50' : 'border-gray-300' }} rounded-lg p-2 text-sm focus:ring-blue-500 focus:border-blue-500 outline-none resize-none leading-snug" placeholder="{{ empty($siswa->auto_deskripsi) ? 'Siswa ini belum diberi Predikat Nilai.' : 'Tulis deskripsi...' }}">{{ $siswa->auto_deskripsi }}</textarea>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        
      <div class="px-6 py-4 border-t border-gray-100 bg-gray-50 flex justify-end items-center gap-4">
            <!-- 🌟 CHECKBOX WAJIB AGAR LOLOS VALIDASI CONTROLLER -->
            <label class="flex items-center gap-2 text-sm font-bold text-gray-700 cursor-pointer">
                <input type="checkbox" name="yakin" value="1" required class="w-4 h-4 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500">
                Saya yakin data sudah benar
            </label>
            <button type="submit" class="px-6 py-2.5 bg-emerald-600 text-white rounded-lg text-sm font-bold shadow-sm hover:bg-emerald-700 transition-colors">
                Simpan Deskripsi
            </button>
        </div>
    </div>
</form>
@endsection