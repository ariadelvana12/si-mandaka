@extends('layouts.erapor')

@section('title', 'Kelompok Kokurikuler')

@section('content')
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Data Kelompok Kegiatan</h1>
            <p class="text-sm text-gray-500 font-medium mt-1">Kelola pembagian kelompok siswa dan koordinator Projek (P5).</p>
        </div>
        <div class="flex items-center gap-2">
            <!-- Tombol Filter (Seperti di Video) -->
            <button onclick="document.getElementById('modalFilter').classList.remove('hidden')" class="bg-gray-100 hover:bg-gray-200 text-gray-700 border border-gray-300 px-4 py-2.5 rounded-xl font-bold text-sm transition-colors flex items-center gap-2 shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                Filter Data
            </button>
            <button onclick="document.getElementById('modalTambah').classList.remove('hidden')" class="bg-maarif-700 hover:bg-maarif-800 text-white px-5 py-2.5 rounded-xl font-bold text-sm transition-colors flex items-center gap-2 shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Tambah Kelompok Kegiatan
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 px-5 py-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-sm font-bold flex items-center gap-3 shadow-sm">
            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">
        <div class="p-5 border-b border-gray-100 bg-gray-50/30 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="text-sm text-gray-600 font-medium">
                Tampilkan <span class="font-bold text-gray-900 px-2 py-1 bg-white border border-gray-200 rounded-lg">10</span> data
            </div>
            <form action="{{ route('erapor.kelompok') }}" method="GET" class="relative w-full sm:w-72">
                <svg class="w-5 h-5 absolute left-3.5 top-2.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kelompok..." class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-maarif-600 outline-none transition-all shadow-sm" onchange="this.form.submit()">
            </form>
        </div>

        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse min-w-[900px]">
                <thead>
                    <tr class="bg-white border-b border-gray-100 text-gray-400 text-[11px] uppercase tracking-wider">
                        <th class="px-6 py-4 font-bold w-12 text-center">No</th>
                        <th class="px-6 py-4 font-bold">Nama Kelompok Kegiatan</th>
                        <th class="px-6 py-4 font-bold">Kelas</th>
                        <th class="px-6 py-4 font-bold">Koordinator</th>
                        <th class="px-6 py-4 font-bold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($kelompok as $index => $k)
                        <tr class="hover:bg-gray-50/50 transition-colors bg-white">
                            <td class="px-6 py-4 text-center font-medium text-gray-500 text-sm">{{ $kelompok->firstItem() + $index }}</td>
                            <td class="px-6 py-4 font-bold text-gray-900 text-sm">{{ $k->nama_kelompok }}</td>
                            <td class="px-6 py-4 font-semibold text-gray-700 text-sm">{{ $k->kelas->nama_kelas ?? '-' }}</td>
                            <td class="px-6 py-4 text-sm font-medium text-gray-600">
                                @php
                                    // Deteksi nama relasi guru/koordinator (sesuaikan jika berbeda di database)
                                    $namaGuru = $k->koordinator->name ?? $k->koordinator->nama_guru ?? $k->koordinator->nama_lengkap ?? '-';
                                @endphp
                                {{ $namaGuru }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <!-- Tombol Anggota Kelompok (Biru) -->
                                  <a href="{{ route('erapor.kelompok.anggota', $k->id) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white border border-blue-200 hover:border-blue-600 rounded-lg text-[11px] font-bold uppercase transition-colors shadow-sm">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                        Anggota
                                    </a>
                                    
                                    <!-- Tombol Kelola Kegiatan (Hijau) -->
                                    <a href="{{ route('erapor.kelompok.kegiatan', $k->id) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white border border-emerald-200 hover:border-emerald-600 rounded-lg text-[11px] font-bold uppercase transition-colors shadow-sm">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                                        Kegiatan & Nilai
                                    </a>

                                    <!-- Tombol Edit (Kuning) -->
                                    <button onclick="openEditModal({{ $k->id }}, '{{ $k->nama_kelompok }}', '{{ $k->kelas_id }}', '{{ $k->guru_id }}')" class="p-1.5 bg-amber-50 text-amber-600 hover:bg-amber-500 hover:text-white border border-amber-200 rounded-lg transition-colors shadow-sm" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>

                                    <!-- Tombol Hapus (Merah) -->
                                    <form action="{{ route('erapor.kelompok.destroy', $k->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus Kelompok ini?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-1.5 bg-red-50 text-red-600 hover:bg-red-600 hover:text-white border border-red-200 rounded-lg transition-colors shadow-sm" title="Hapus">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-16 text-center text-gray-500 font-medium text-sm">Tidak ada data kelompok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($kelompok->hasPages()) <div class="px-6 py-4 border-t border-gray-100 bg-white">{{ $kelompok->links() }}</div> @endif
    </div>

    <!-- MODAL TAMBAH -->
    <div id="modalTambah" class="fixed inset-0 z-[100] flex items-center justify-center bg-gray-900/40 backdrop-blur-sm hidden transition-all">
        <div class="bg-white w-full max-w-lg rounded-2xl shadow-xl overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <h3 class="font-bold text-gray-900 text-lg">Tambah Data Kelompok</h3>
                <button type="button" onclick="document.getElementById('modalTambah').classList.add('hidden')" class="text-gray-400 hover:text-gray-600"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
            </div>
            <form action="{{ route('erapor.kelompok.store') }}" method="POST" class="p-6">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1.5">Nama Kelompok Kegiatan <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_kelompok" required placeholder="Ketik Nama Kelompok Kegiatan" class="w-full px-4 py-2 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-maarif-600 outline-none bg-gray-50 focus:bg-white transition-colors">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1.5">Kelas <span class="text-red-500">*</span></label>
                        <select name="kelas_id" required class="w-full px-4 py-2 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-maarif-600 outline-none bg-gray-50 focus:bg-white cursor-pointer">
                            <option value="">-- Pilih --</option>
                            @foreach($listKelas as $kls) <option value="{{ $kls->id }}">{{ $kls->nama_kelas }}</option> @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1.5">Guru/Koordinator <span class="text-red-500">*</span></label>
                        <select name="guru_id" required class="w-full px-4 py-2 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-maarif-600 outline-none bg-gray-50 focus:bg-white cursor-pointer">
                            <option value="">-- Pilih --</option>
                            @foreach($listGuru as $gr) <option value="{{ $gr->id }}">{{ $gr->name }}</option> @endforeach
                        </select>
                    </div>
                    <div class="pt-4 flex items-center gap-2 border-t border-gray-100">
                        <input type="checkbox" id="checkTambah" required class="w-4 h-4 text-maarif-600 rounded border-gray-300 cursor-pointer">
                        <label for="checkTambah" class="text-sm font-medium text-gray-700 cursor-pointer">Saya yakin sudah mengisi dengan benar</label>
                    </div>
                </div>
                <div class="mt-8 flex justify-end gap-3">
                    <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm rounded-xl shadow-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT -->
    <div id="modalEdit" class="fixed inset-0 z-[100] flex items-center justify-center bg-gray-900/40 backdrop-blur-sm hidden transition-all">
        <!-- Struktur sama dengan modal tambah, tapi pakai id dinamis via JS -->
        <div class="bg-white w-full max-w-lg rounded-2xl shadow-xl overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <h3 class="font-bold text-gray-900 text-lg">Edit Kelompok</h3>
                <button type="button" onclick="document.getElementById('modalEdit').classList.add('hidden')" class="text-gray-400"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
            </div>
            <form id="formEdit" method="POST" class="p-6">
                @csrf @method('PUT')
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1.5">Nama Kelompok</label>
                        <input type="text" id="edit_nama" name="nama_kelompok" required class="w-full px-4 py-2 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-amber-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1.5">Kelas</label>
                        <select id="edit_kelas" name="kelas_id" required class="w-full px-4 py-2 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-amber-500 outline-none">
                            @foreach($listKelas as $kls) <option value="{{ $kls->id }}">{{ $kls->nama_kelas }}</option> @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1.5">Koordinator</label>
                        <select id="edit_guru" name="guru_id" required class="w-full px-4 py-2 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-amber-500 outline-none">
                            @foreach($listGuru as $gr) <option value="{{ $gr->id }}">{{ $gr->name }}</option> @endforeach
                        </select>
                    </div>
                </div>
                <div class="mt-8 flex justify-end gap-3">
                    <button type="submit" class="px-5 py-2.5 bg-amber-500 hover:bg-amber-600 text-white font-bold text-sm rounded-xl shadow-sm">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL FILTER (Sesuai Video) -->
    <div id="modalFilter" class="fixed inset-0 z-[100] flex items-center justify-center bg-gray-900/40 backdrop-blur-sm hidden transition-all">
        <div class="bg-white w-full max-w-sm rounded-2xl shadow-xl overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <h3 class="font-bold text-gray-900 text-lg flex items-center gap-2">
                    <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                    Filter Data
                </h3>
                <button type="button" onclick="document.getElementById('modalFilter').classList.add('hidden')" class="text-gray-400"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
            </div>
            <form action="{{ route('erapor.kelompok') }}" method="GET" class="p-6">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1.5">Kelas</label>
                        <select name="kelas_id" class="w-full px-4 py-2 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-maarif-600 outline-none">
                            <option value="">-- Semua Kelas --</option>
                            @foreach($listKelas as $kls) <option value="{{ $kls->id }}" {{ request('kelas_id') == $kls->id ? 'selected' : '' }}>{{ $kls->nama_kelas }}</option> @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1.5">Guru/Koordinator</label>
                        <select name="guru_id" class="w-full px-4 py-2 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-maarif-600 outline-none">
                            <option value="">-- Semua Guru --</option>
                            @foreach($listGuru as $gr) <option value="{{ $gr->id }}" {{ request('guru_id') == $gr->id ? 'selected' : '' }}>{{ $gr->name }}</option> @endforeach
                        </select>
                    </div>
                </div>
                <div class="mt-8 flex justify-end">
                    <button type="submit" class="w-full px-5 py-2.5 bg-maarif-700 hover:bg-maarif-800 text-white font-bold text-sm rounded-xl shadow-sm">Terapkan Filter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- SCRIPT JS -->
    <script>
        function openEditModal(id, nama, kelas_id, guru_id) {
            document.getElementById('edit_nama').value = nama;
            document.getElementById('edit_kelas').value = kelas_id;
            document.getElementById('edit_guru').value = guru_id;
            document.getElementById('formEdit').action = '/e-rapor/kelompok/' + id;
            document.getElementById('modalEdit').classList.remove('hidden');
        }
    </script>
@endsection