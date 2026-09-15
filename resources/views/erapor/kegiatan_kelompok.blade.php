@extends('layouts.erapor')
@section('title', 'Kegiatan P5 Kelompok')

@section('content')
    <div class="mb-6">
        <a href="{{ route('erapor.kelompok') }}" class="inline-flex items-center gap-1 text-sm font-bold text-gray-500 hover:text-maarif-700 mb-4 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg> Kembali ke Data Kelompok
        </a>
        <h1 class="text-2xl font-bold text-gray-900">Kegiatan Pilihan Kelompok</h1>
    </div>

    @if(session('success'))
        <div class="mb-6 px-5 py-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-sm font-bold flex items-center gap-3 shadow-sm">
            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            {{ session('success') }}
        </div>
    @endif

    <!-- Kotak Info Kelompok -->
    <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-6 mb-6 flex flex-col md:flex-row justify-between md:items-center gap-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-12 gap-y-3 text-sm">
            <div class="flex items-center gap-4"><span class="font-bold text-gray-500 w-32">Nama Kelompok</span> <span class="font-bold text-gray-900">: {{ $kelompok->nama_kelompok }}</span></div>
            <div class="flex items-center gap-4"><span class="font-bold text-gray-500 w-32">Kelas</span> <span class="font-bold text-gray-900">: {{ $kelompok->kelas->nama_kelas ?? '-' }}</span></div>
            <div class="flex items-center gap-4"><span class="font-bold text-gray-500 w-32">Koordinator</span> <span class="font-bold text-gray-900">: {{ $kelompok->koordinator->name ?? $kelompok->koordinator->nama_guru ?? '-' }}</span></div>
        </div>
        <a href="{{ route('erapor.kelompok.anggota', $kelompok->id) }}" class="bg-blue-50 text-blue-700 hover:bg-blue-100 border border-blue-200 px-4 py-2 rounded-xl font-bold text-xs uppercase flex items-center gap-2 transition-colors shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            Buka Anggota Kelompok
        </a>
    </div>

    <!-- Tabel Kegiatan yang Dipilih -->
    <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden mb-6">
        <div class="p-5 border-b border-gray-100 bg-gray-50/30 flex justify-between items-center">
            <h3 class="font-bold text-gray-900">Daftar Kegiatan P5 ({{ $kelompok->kegiatans->count() }})</h3>
            <button onclick="document.getElementById('modalTambah').classList.remove('hidden')" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-xl font-bold text-sm transition-colors flex items-center gap-2 shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Tambah Kegiatan
            </button>
        </div>
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse min-w-[700px]">
                <thead>
                    <tr class="bg-white border-b border-gray-100 text-gray-400 text-[11px] uppercase tracking-wider">
                        <th class="px-6 py-4 font-bold w-12 text-center">No</th>
                        <th class="px-6 py-4 font-bold">Tema</th>
                        <th class="px-6 py-4 font-bold">Nama Kegiatan</th>
                        <th class="px-6 py-4 font-bold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($kelompok->kegiatans as $index => $keg)
                        <tr class="hover:bg-gray-50/50 bg-white">
                            <td class="px-6 py-4 text-center text-sm font-medium text-gray-500">{{ $index + 1 }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex px-2 py-1 bg-maarif-50 text-maarif-700 font-bold text-[11px] rounded-lg border border-maarif-100">{{ $keg->tema }}</span>
                            </td>
                            <td class="px-6 py-4 font-bold text-gray-900 text-sm">{{ $keg->nama_kegiatan }}</td>
                            <td class="px-6 py-4 text-center">
                                <form action="{{ route('erapor.kelompok.kegiatan.destroy', ['id' => $kelompok->id, 'kegiatan_id' => $keg->id]) }}" method="POST" onsubmit="return confirm('Hapus kegiatan ini dari kelompok?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-red-50 text-red-600 hover:bg-red-600 hover:text-white border border-red-200 rounded-lg text-[11px] font-bold uppercase transition-colors">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-6 py-12 text-center text-gray-500 text-sm font-medium">Belum ada kegiatan yang dipilih untuk kelompok ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL TAMBAH KEGIATAN (Bulk Checkbox) -->
    <div id="modalTambah" class="fixed inset-0 z-[100] flex items-center justify-center bg-gray-900/40 backdrop-blur-sm hidden transition-all">
        <div class="bg-white w-full max-w-3xl rounded-2xl shadow-xl overflow-hidden flex flex-col max-h-[90vh]">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <h3 class="font-bold text-gray-900 text-lg">Pilih Kegiatan P5</h3>
                <button onclick="document.getElementById('modalTambah').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
            </div>
            
            <form action="{{ route('erapor.kelompok.kegiatan.store', $kelompok->id) }}" method="POST" class="flex flex-col overflow-hidden">
                @csrf
                <div class="overflow-y-auto p-4 bg-gray-50 custom-scrollbar flex-1 space-y-3">
                    @if($kegiatanTersedia->count() > 0)
                        @foreach($kegiatanTersedia as $kt)
                            <label class="flex items-start gap-4 p-4 bg-white border border-gray-200 rounded-xl cursor-pointer hover:bg-emerald-50 transition-colors shadow-sm">
                                <input type="checkbox" name="kegiatan_ids[]" value="{{ $kt->id }}" class="mt-1 w-5 h-5 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500 cursor-pointer">
                                <div>
                                    <div class="text-[11px] font-bold text-emerald-600 uppercase tracking-wider mb-1">{{ $kt->tema }}</div>
                                    <div class="font-bold text-gray-900 mb-1 text-base">{{ $kt->nama_kegiatan }}</div>
                                    <div class="text-sm text-gray-500 leading-relaxed">{{ $kt->deskripsi }}</div>
                                </div>
                            </label>
                        @endforeach
                    @else
                        <div class="p-8 text-center text-gray-500 text-sm">Semua kegiatan P5 yang ada di master data sudah ditambahkan ke kelompok ini.</div>
                    @endif
                </div>
                <div class="px-6 py-4 border-t border-gray-100 bg-white flex justify-between items-center">
                    <span class="text-xs font-bold text-gray-500">Ceklis kegiatan yang ingin diterapkan pada kelompok ini</span>
                    <button type="submit" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm rounded-xl shadow-sm">Tambahkan Terpilih</button>
                </div>
            </form>
        </div>
    </div>
@endsection