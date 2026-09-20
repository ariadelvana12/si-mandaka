@extends('layouts.app')

@section('title', 'Data Mata Pelajaran')

@section('content')

    <!-- ALERT NOTIFIKASI -->
    @if(session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl flex items-center gap-3 shadow-sm">
            <span class="font-bold text-lg">✓</span>
            <span class="text-sm font-bold">{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl flex flex-col gap-1 shadow-sm">
            <div class="flex items-center gap-3">
                <span class="font-bold text-lg">⚠</span>
                <span class="text-sm font-bold">Terjadi Kesalahan!</span>
            </div>
            <ul class="text-xs ml-8 list-disc font-medium mt-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- HEADER SECTION -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Manajemen Mata Pelajaran</h1>
            <p class="text-sm text-gray-500 font-medium mt-1">Kelola daftar mata pelajaran, urutan cetak rapor, dan pengampu kelas.</p>
        </div>
        <div class="flex flex-col sm:flex-row items-center gap-2 w-full sm:w-auto mt-2 sm:mt-0">
            <button onclick="openModal('modal-urutan')" class="w-full sm:w-auto justify-center bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-5 rounded-xl shadow-sm transition text-sm">
                Atur Urutan Rapor
            </button>
            <button onclick="openModal('modal-import')" class="w-full sm:w-auto justify-center bg-green-600 hover:bg-green-700 text-white font-bold py-2.5 px-5 rounded-xl shadow-sm transition text-sm">
                Import Excel
            </button>
            <button onclick="openModal('modal-tambah')" class="w-full sm:w-auto justify-center bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-5 rounded-xl shadow-sm transition text-sm">
                Tambah Mapel
            </button>
        </div>
    </div>

    <!-- MAIN CARD -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden w-full">
        <div class="p-4 sm:px-6 border-b border-gray-100 flex flex-col sm:flex-row gap-3 justify-between items-center bg-white">
            <form action="{{ url('/mata-pelajaran') }}" method="GET" class="relative w-full sm:w-80">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode atau nama mapel..." class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:bg-white focus:border-indigo-600 focus:ring-2 focus:ring-indigo-100 outline-none transition" onchange="this.form.submit()">
            </form>
        </div>

        <div class="overflow-x-auto custom-scrollbar w-full">
            <table class="w-full text-left border-collapse whitespace-nowrap min-w-[1000px]">
                <thead>
                    <tr class="bg-gray-50/80 border-b border-gray-200 text-[13px] text-gray-500 uppercase tracking-wider">
                        <th class="py-4 px-4 sm:px-6 font-bold w-16 text-center">No</th>
                        <th class="py-4 px-4 sm:px-6 font-bold w-32">Kode Mapel</th>
                        <th class="py-4 px-4 sm:px-6 font-bold">Mata Pelajaran</th>
                        <th class="py-4 px-4 sm:px-6 font-bold w-48 text-center">Urutan (X|XI|XII)</th>
                        <th class="py-4 px-4 sm:px-6 font-bold w-64">Distribusi Kelas & Pengampu</th>
                        <th class="py-4 px-4 sm:px-6 font-bold w-48 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-gray-100">
                    @forelse($mataPelajarans as $index => $mapel)
                        <tr class="hover:bg-gray-50/50 transition group">
                            <td class="py-3.5 px-4 sm:px-6 text-center font-medium text-gray-500">{{ $mataPelajarans->firstItem() + $index }}</td>
                            <td class="py-3.5 px-4 sm:px-6 font-bold text-gray-900"><span class="bg-gray-100 px-2.5 py-1 rounded-md border border-gray-200">{{ $mapel->kode_mapel }}</span></td>
                            <td class="py-3.5 px-4 sm:px-6 font-semibold text-gray-800">{{ $mapel->nama_mapel }}</td>
                            
                            <td class="py-3.5 px-4 sm:px-6 text-center">
                                <div class="flex items-center justify-center gap-1.5 text-[10px] font-bold">
                                    <span class="px-2 py-0.5 bg-blue-50 text-blue-700 border border-blue-200 rounded shadow-sm">X: {{ $mapel->urutan_x ?? '-' }}</span>
                                    <span class="px-2 py-0.5 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded shadow-sm">XI: {{ $mapel->urutan_xi ?? '-' }}</span>
                                    <span class="px-2 py-0.5 bg-purple-50 text-purple-700 border border-purple-200 rounded shadow-sm">XII: {{ $mapel->urutan_xii ?? '-' }}</span>
                                </div>
                            </td>

                            <td class="py-3.5 px-4 sm:px-6">
                                <div class="flex flex-wrap gap-1.5 max-w-[300px] max-h-16 overflow-y-auto custom-scrollbar pr-2">
                                    @forelse($mapel->kelas as $k)
                                        <span class="px-2 py-1 bg-indigo-50 text-indigo-700 text-[10px] font-bold rounded shadow-sm border border-indigo-100">
                                            {{ $k->nama_kelas }} : <span class="font-normal">{{ $k->pivot->guru_id ? ($guruDict[$k->pivot->guru_id] ?? 'Guru Tidak Ditemukan') : 'Belum Diatur' }}</span>
                                        </span>
                                    @empty
                                        <span class="text-xs text-gray-400 italic">Belum ada mapping kelas</span>
                                    @endforelse
                                </div>
                            </td>

                            <td class="py-3.5 px-4 sm:px-6 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <button onclick="openModal('modal-mapping-{{ $mapel->id }}')" class="px-3 py-1.5 text-xs font-bold text-indigo-600 bg-indigo-50 hover:bg-indigo-100 rounded-lg transition">Mapping</button>
                                    <button onclick="openModal('modal-edit-{{ $mapel->id }}')" class="px-3 py-1.5 text-xs font-bold text-amber-600 bg-amber-50 hover:bg-amber-100 rounded-lg transition">Edit</button>
                                    <button onclick="openModal('modal-hapus-{{ $mapel->id }}')" class="px-3 py-1.5 text-xs font-bold text-red-600 bg-red-50 hover:bg-red-100 rounded-lg transition">Hapus</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-8 text-center text-gray-500 font-medium text-sm">Data mata pelajaran kosong.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="p-4 sm:px-6 border-t border-gray-100 bg-gray-50 overflow-x-auto w-full">
            {{ $mataPelajarans->links() }}
        </div>
    </div>

    <!-- ==================== KUMPULAN MODAL (AMAN DARI BOCOR) ==================== -->

    @foreach($mataPelajarans as $mapel)
        <!-- MODAL MAPPING GURU & KELAS -->
        <div id="modal-mapping-{{ $mapel->id }}" class="fixed inset-0 z-50 hidden opacity-0 transition-opacity duration-300">
            <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" onclick="closeModal('modal-mapping-{{ $mapel->id }}')"></div>
            <div class="flex items-center justify-center min-h-screen px-4 py-10 text-center sm:p-0">
                <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:max-w-2xl w-full scale-95 scale-transition flex flex-col max-h-[90vh]">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 border-b border-gray-100 shrink-0">
                        <h3 class="text-lg leading-6 font-bold text-indigo-900">Mapping Pengampu: {{ $mapel->nama_mapel }}</h3>
                        <p class="text-xs text-gray-500 mt-1">Pilih guru pengampu untuk mapel ini di masing-masing kelas. Kosongkan jika mapel tidak diajarkan di kelas tersebut.</p>
                    </div>
                    <form action="{{ url('/mata-pelajaran/' . $mapel->id . '/mapping') }}" method="POST" class="flex flex-col overflow-hidden">
                        @csrf
                        <div class="px-4 py-3 sm:p-6 overflow-y-auto custom-scrollbar bg-gray-50/50">
                            <div class="space-y-3">
                                @foreach($listKelas as $kls)
                                    @php
                                        // Cari apakah mapel ini sudah di-mapping ke kelas ini sebelumnya
                                        $pivotData = $mapel->kelas->where('id', $kls->id)->first();
                                        $guruIdTerpilih = $pivotData ? $pivotData->pivot->guru_id : '';
                                    @endphp
                                    <div class="flex items-center justify-between bg-white p-3 rounded-xl border border-gray-200 shadow-sm">
                                        <div class="w-1/3">
                                            <h4 class="font-bold text-gray-800 text-sm">Kelas {{ $kls->nama_kelas }}</h4>
                                        </div>
                                        <div class="w-2/3">
                                            <select name="mapping_guru[{{ $kls->id }}]" class="w-full px-3 py-2 bg-gray-50 border {{ $guruIdTerpilih ? 'border-indigo-400 bg-indigo-50' : 'border-gray-300' }} rounded-lg text-sm font-medium focus:bg-white focus:border-indigo-600 outline-none transition cursor-pointer">
                                                <option value="">-- Tidak Diajarkan di Kelas Ini --</option>
                                                @foreach($listGuru as $guru)
                                                    <option value="{{ $guru->id }}" {{ $guruIdTerpilih == $guru->id ? 'selected' : '' }}>
                                                        {{ $guru->nama_lengkap ?? $guru->name ?? $guru->nama_guru }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="bg-white px-4 py-4 sm:px-6 flex flex-col sm:flex-row-reverse gap-2 sm:gap-3 border-t border-gray-100 shrink-0">
                            <button type="submit" class="w-full inline-flex justify-center rounded-xl px-6 py-2.5 sm:py-2 bg-indigo-600 text-base font-bold text-white hover:bg-indigo-700 transition sm:w-auto sm:text-sm">Simpan Mapping</button>
                            <button type="button" onclick="closeModal('modal-mapping-{{ $mapel->id }}')" class="w-full inline-flex justify-center rounded-xl border border-gray-300 px-4 py-2.5 sm:py-2 bg-white text-base font-bold text-gray-700 hover:bg-gray-50 transition sm:w-auto sm:text-sm">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- MODAL EDIT -->
        <div id="modal-edit-{{ $mapel->id }}" class="fixed inset-0 z-50 hidden opacity-0 transition-opacity duration-300">
            <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" onclick="closeModal('modal-edit-{{ $mapel->id }}')"></div>
            <div class="flex items-center justify-center min-h-screen px-4 py-10 text-center sm:p-0">
                <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:max-w-lg w-full scale-95 scale-transition flex flex-col max-h-[90vh]">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 border-b border-gray-100 shrink-0">
                        <h3 class="text-lg leading-6 font-bold text-gray-900">Edit Mata Pelajaran</h3>
                    </div>
                    <form action="{{ url('/mata-pelajaran/' . $mapel->id) }}" method="POST" class="flex flex-col overflow-hidden">
                        @csrf
                        @method('PUT')
                        <div class="px-4 py-5 sm:p-6 space-y-4 overflow-y-auto custom-scrollbar">
                            <div class="col-span-1 sm:col-span-2">
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Mata Pelajaran <span class="text-red-500">*</span></label>
                                <input type="text" name="nama_mapel" value="{{ $mapel->nama_mapel }}" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:bg-white focus:border-indigo-600 outline-none" required>
                            </div>
                            <div class="col-span-1 sm:col-span-2">
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Kode Mapel <span class="text-red-500">*</span></label>
                                <input type="text" name="kode_mapel" value="{{ $mapel->kode_mapel }}" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:bg-white focus:border-indigo-600 outline-none" required>
                            </div>
                            
                            <div class="col-span-1 sm:col-span-2 bg-gray-50 p-3 border border-gray-200 rounded-xl">
                                <label class="block text-sm font-semibold text-gray-800 mb-2">Urutan Cetak Rapor per Kelas</label>
                                <div class="grid grid-cols-3 gap-3">
                                    <div>
                                        <label class="block text-[11px] font-bold text-gray-500 mb-1">Kelas X</label>
                                        <input type="number" name="urutan_x" value="{{ $mapel->urutan_x }}" placeholder="Urutan X" class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm font-bold focus:border-indigo-600 outline-none">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-gray-500 mb-1">Kelas XI</label>
                                        <input type="number" name="urutan_xi" value="{{ $mapel->urutan_xi }}" placeholder="Urutan XI" class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm font-bold focus:border-indigo-600 outline-none">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-gray-500 mb-1">Kelas XII</label>
                                        <input type="number" name="urutan_xii" value="{{ $mapel->urutan_xii }}" placeholder="Urutan XII" class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm font-bold focus:border-indigo-600 outline-none">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-50 px-4 py-4 sm:px-6 flex flex-col sm:flex-row-reverse gap-2 sm:gap-3 border-t border-gray-100 shrink-0">
                            <button type="submit" class="w-full inline-flex justify-center rounded-xl px-4 py-2.5 sm:py-2 bg-blue-600 text-base font-bold text-white hover:bg-blue-700 transition sm:w-auto sm:text-sm">Perbarui Data</button>
                            <button type="button" onclick="closeModal('modal-edit-{{ $mapel->id }}')" class="w-full inline-flex justify-center rounded-xl border border-gray-300 px-4 py-2.5 sm:py-2 bg-white text-base font-bold text-gray-700 hover:bg-gray-50 transition sm:w-auto sm:text-sm">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- MODAL HAPUS -->
        <div id="modal-hapus-{{ $mapel->id }}" class="fixed inset-0 z-50 hidden opacity-0 transition-opacity duration-300">
            <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" onclick="closeModal('modal-hapus-{{ $mapel->id }}')"></div>
            <div class="flex items-center justify-center min-h-screen px-4 py-10 text-center sm:p-0">
                <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:max-w-md w-full scale-95 scale-transition">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="text-center sm:text-left">
                            <h3 class="text-lg leading-6 font-bold text-gray-900">Hapus Mata Pelajaran</h3>
                            <div class="mt-2">
                                <p class="text-sm text-gray-500">Yakin ingin menghapus <strong>{{ $mapel->nama_mapel }} ({{ $mapel->kode_mapel }})</strong>?</p>
                            </div>
                        </div>
                    </div>
                    <form action="{{ url('/mata-pelajaran/' . $mapel->id) }}" method="POST">
                        @csrf @method('DELETE')
                        <div class="bg-gray-50 px-4 py-4 sm:px-6 flex flex-col sm:flex-row-reverse gap-2 sm:gap-3 border-t border-gray-100">
                            <button type="submit" class="w-full inline-flex justify-center rounded-xl px-4 py-2.5 sm:py-2 bg-red-600 text-base font-bold text-white hover:bg-red-700 transition sm:w-auto sm:text-sm">Ya, Hapus</button>
                            <button type="button" onclick="closeModal('modal-hapus-{{ $mapel->id }}')" class="w-full inline-flex justify-center rounded-xl border border-gray-300 px-4 py-2.5 sm:py-2 bg-white text-base font-bold text-gray-700 hover:bg-gray-50 transition sm:w-auto sm:text-sm">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach

    <!-- MODAL TAMBAH DATA -->
    <div id="modal-tambah" class="fixed inset-0 z-50 hidden opacity-0 transition-opacity duration-300">
        <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" onclick="closeModal('modal-tambah')"></div>
        <div class="flex items-center justify-center min-h-screen px-4 py-10 text-center sm:p-0">
            <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:max-w-lg w-full scale-95 scale-transition flex flex-col max-h-[90vh]">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 border-b border-gray-100 shrink-0">
                    <h3 class="text-lg leading-6 font-bold text-gray-900">Tambah Master Mapel</h3>
                </div>
                <form action="{{ url('/mata-pelajaran') }}" method="POST" class="flex flex-col overflow-hidden">
                    @csrf
                    <div class="px-4 py-5 sm:p-6 space-y-4 overflow-y-auto custom-scrollbar">
                        <div class="col-span-1 sm:col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Mata Pelajaran <span class="text-red-500">*</span></label>
                            <input type="text" name="nama_mapel" placeholder="Contoh: Pemrograman Dasar" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:bg-white focus:border-indigo-600 outline-none" required>
                        </div>
                        <div class="col-span-1 sm:col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Kode Mapel <span class="text-red-500">*</span></label>
                            <input type="text" name="kode_mapel" placeholder="MP-015" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:bg-white focus:border-indigo-600 outline-none" required>
                        </div>
                        
                        <div class="col-span-1 sm:col-span-2 bg-gray-50 p-3 border border-gray-200 rounded-xl">
                            <label class="block text-sm font-semibold text-gray-800 mb-2">Urutan Cetak Rapor per Kelas</label>
                            <div class="grid grid-cols-3 gap-3">
                                <div>
                                    <label class="block text-[11px] font-bold text-gray-500 mb-1">Kelas X</label>
                                    <input type="number" name="urutan_x" placeholder="Urutan X" class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm font-bold focus:border-indigo-600 outline-none">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-gray-500 mb-1">Kelas XI</label>
                                    <input type="number" name="urutan_xi" placeholder="Urutan XI" class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm font-bold focus:border-indigo-600 outline-none">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-gray-500 mb-1">Kelas XII</label>
                                    <input type="number" name="urutan_xii" placeholder="Urutan XII" class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm font-bold focus:border-indigo-600 outline-none">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-4 sm:px-6 flex flex-col sm:flex-row-reverse gap-2 sm:gap-3 border-t border-gray-100 shrink-0">
                        <button type="submit" class="w-full inline-flex justify-center rounded-xl px-4 py-2.5 sm:py-2 bg-indigo-600 text-base font-bold text-white hover:bg-indigo-700 transition sm:w-auto sm:text-sm">Simpan Data</button>
                        <button type="button" onclick="closeModal('modal-tambah')" class="w-full inline-flex justify-center rounded-xl border border-gray-300 px-4 py-2.5 sm:py-2 bg-white text-base font-bold text-gray-700 hover:bg-gray-50 transition sm:w-auto sm:text-sm">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

   <!-- MODAL TABS URUTAN MASSAL -->
    <div id="modal-urutan" class="fixed inset-0 z-50 hidden opacity-0 transition-opacity duration-300">
        <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" onclick="closeModal('modal-urutan')"></div>
        <div class="flex items-center justify-center min-h-screen px-4 py-10 text-center sm:p-0">
            <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:max-w-2xl w-full scale-95 scale-transition flex flex-col max-h-[90vh]">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 border-b border-gray-100 shrink-0">
                    <h3 class="text-lg leading-6 font-bold text-gray-900">Atur Urutan Cetak Rapor</h3>
                    <p class="text-sm text-gray-500 mt-1">Sesuaikan posisi mata pelajaran untuk masing-masing tingkatan kelas.</p>
                </div>
                
                <form action="{{ url('/mata-pelajaran/update-urutan') }}" method="POST" class="flex flex-col overflow-hidden">
                    @csrf
                    <div class="px-4 py-3 sm:px-6 bg-gray-50 border-b border-gray-200 shrink-0">
                        <div class="flex space-x-2 overflow-x-auto custom-scrollbar">
                            <button type="button" onclick="switchTab('tab-content-x', this)" class="tab-btn px-4 py-2 text-sm font-bold text-blue-600 border-b-2 border-blue-600 transition-colors whitespace-nowrap">Kelas X</button>
                            <button type="button" onclick="switchTab('tab-content-xi', this)" class="tab-btn px-4 py-2 text-sm font-bold text-gray-500 border-b-2 border-transparent hover:text-gray-700 transition-colors whitespace-nowrap">Kelas XI</button>
                            <button type="button" onclick="switchTab('tab-content-xii', this)" class="tab-btn px-4 py-2 text-sm font-bold text-gray-500 border-b-2 border-transparent hover:text-gray-700 transition-colors whitespace-nowrap">Kelas XII</button>
                        </div>
                    </div>

                    <div class="px-4 py-5 sm:p-6 space-y-4 overflow-y-auto custom-scrollbar bg-gray-50/50">
                        
                        <!-- TAB KELAS X -->
                        <div id="tab-content-x" class="tab-pane block">
                            <div class="space-y-2">
                                <!-- 🌟 PERBAIKAN: Gunakan $mapelUrutan agar semua data yang di-mapping keluar -->
                                @forelse($mapelUrutan as $mapel)
                                <div class="flex items-center justify-between bg-white p-3 rounded-xl border border-gray-200 shadow-sm">
                                    <div><h4 class="font-bold text-gray-800 text-sm">{{ $mapel->nama_mapel }}</h4></div>
                                    <div class="flex items-center gap-2">
                                        <label class="text-[10px] font-bold text-gray-400 uppercase">Urutan X:</label>
                                        <input type="number" name="urutan_x[{{ $mapel->id }}]" value="{{ $mapel->urutan_x }}" class="w-16 px-2 py-1.5 bg-gray-50 border border-gray-300 rounded-md text-center font-bold text-blue-700 focus:bg-white focus:border-blue-500 outline-none">
                                    </div>
                                </div>
                                @empty
                                <div class="text-center py-4 text-sm font-bold text-gray-400">Belum ada mapel yang di-mapping ke kelas.</div>
                                @endforelse
                            </div>
                        </div>
                        
                        <!-- TAB KELAS XI -->
                        <div id="tab-content-xi" class="tab-pane hidden">
                            <div class="space-y-2">
                                <!-- 🌟 PERBAIKAN: Gunakan $mapelUrutan -->
                                @forelse($mapelUrutan as $mapel)
                                <div class="flex items-center justify-between bg-white p-3 rounded-xl border border-gray-200 shadow-sm">
                                    <div><h4 class="font-bold text-gray-800 text-sm">{{ $mapel->nama_mapel }}</h4></div>
                                    <div class="flex items-center gap-2">
                                        <label class="text-[10px] font-bold text-gray-400 uppercase">Urutan XI:</label>
                                        <input type="number" name="urutan_xi[{{ $mapel->id }}]" value="{{ $mapel->urutan_xi }}" class="w-16 px-2 py-1.5 bg-gray-50 border border-gray-300 rounded-md text-center font-bold text-emerald-700 focus:bg-white focus:border-emerald-500 outline-none">
                                    </div>
                                </div>
                                @empty
                                <div class="text-center py-4 text-sm font-bold text-gray-400">Belum ada mapel yang di-mapping ke kelas.</div>
                                @endforelse
                            </div>
                        </div>

                        <!-- TAB KELAS XII -->
                        <div id="tab-content-xii" class="tab-pane hidden">
                            <div class="space-y-2">
                                <!-- 🌟 PERBAIKAN: Gunakan $mapelUrutan -->
                                @forelse($mapelUrutan as $mapel)
                                <div class="flex items-center justify-between bg-white p-3 rounded-xl border border-gray-200 shadow-sm">
                                    <div><h4 class="font-bold text-gray-800 text-sm">{{ $mapel->nama_mapel }}</h4></div>
                                    <div class="flex items-center gap-2">
                                        <label class="text-[10px] font-bold text-gray-400 uppercase">Urutan XII:</label>
                                        <input type="number" name="urutan_xii[{{ $mapel->id }}]" value="{{ $mapel->urutan_xii }}" class="w-16 px-2 py-1.5 bg-gray-50 border border-gray-300 rounded-md text-center font-bold text-purple-700 focus:bg-white focus:border-purple-500 outline-none">
                                    </div>
                                </div>
                                @empty
                                <div class="text-center py-4 text-sm font-bold text-gray-400">Belum ada mapel yang di-mapping ke kelas.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <div class="bg-white px-4 py-4 sm:px-6 flex flex-col sm:flex-row-reverse gap-2 sm:gap-3 border-t border-gray-100 shrink-0">
                        <button type="submit" class="w-full inline-flex justify-center rounded-xl px-4 py-2.5 sm:py-2 bg-blue-600 text-base font-bold text-white hover:bg-blue-700 transition sm:w-auto sm:text-sm">Simpan Urutan</button>
                        <button type="button" onclick="closeModal('modal-urutan')" class="w-full inline-flex justify-center rounded-xl border border-gray-300 px-4 py-2.5 sm:py-2 bg-white text-base font-bold text-gray-700 hover:bg-gray-50 transition sm:w-auto sm:text-sm">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL IMPORT EXCEL -->
    <div id="modal-import" class="fixed inset-0 z-50 hidden opacity-0 transition-opacity duration-300">
        <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" onclick="closeModal('modal-import')"></div>
        <div class="flex items-center justify-center min-h-screen px-4 py-10 text-center sm:p-0">
            <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:max-w-lg w-full scale-95 scale-transition flex flex-col max-h-[90vh]">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 border-b border-gray-100 shrink-0">
                    <h3 class="text-lg leading-6 font-bold text-gray-900">Import Data via Excel</h3>
                </div>
                <form action="{{ url('/mata-pelajaran/import') }}" method="POST" enctype="multipart/form-data" onsubmit="startLoading(this)" class="flex flex-col overflow-hidden">
                    @csrf
                    <div class="px-4 py-5 sm:p-6 space-y-4 overflow-y-auto custom-scrollbar">
                        <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center bg-gray-50 hover:bg-gray-100 transition cursor-pointer relative overflow-hidden group">
                            <p class="text-[13px] font-semibold text-gray-700">Klik untuk mengunggah file</p>
                            <p id="file-name" class="text-[11px] text-gray-500 mt-2">Format: XLSX, CSV (Max: 2MB)</p>
                            <input type="file" name="file" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" accept=".xlsx, .csv" required onchange="updateFileName(this)">
                        </div>
                    </div>
                    <div class="bg-white px-4 py-4 sm:px-6 flex flex-col sm:flex-row-reverse gap-2 sm:gap-3 border-t border-gray-100 shrink-0">
                        <button type="submit" id="btn-import" class="w-full inline-flex justify-center items-center gap-2 rounded-xl px-4 py-2.5 sm:py-2 bg-green-600 text-base font-bold text-white hover:bg-green-700 transition sm:w-auto sm:text-sm">Proses Import</button>
                        <button type="button" onclick="closeModal('modal-import')" class="w-full inline-flex justify-center rounded-xl border border-gray-300 px-4 py-2.5 sm:py-2 bg-white text-base font-bold text-gray-700 hover:bg-gray-50 transition sm:w-auto sm:text-sm">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Script Logika UI -->
    <script>
        function openModal(id) { const modal = document.getElementById(id); const content = modal.querySelector('.scale-transition'); modal.classList.remove('hidden'); setTimeout(() => { modal.classList.remove('opacity-0'); content.classList.remove('scale-95'); content.classList.add('scale-100'); }, 10); }
        function closeModal(id) { const modal = document.getElementById(id); const content = modal.querySelector('.scale-transition'); modal.classList.add('opacity-0'); content.classList.remove('scale-100'); content.classList.add('scale-95'); setTimeout(() => { modal.classList.add('hidden'); }, 300); }
        function updateFileName(input) { document.getElementById('file-name').innerHTML = input.files && input.files.length > 0 ? `<span class="text-green-600 font-bold bg-green-50 px-2 py-1 rounded-md">📄 ${input.files[0].name}</span>` : "Format: XLSX, CSV (Max: 2MB)"; }
        function startLoading(form) { document.getElementById('btn-import').innerText = 'Mengimpor...'; }
        
        function switchTab(tabId, btn) {
            document.querySelectorAll('.tab-pane').forEach(el => { el.classList.add('hidden'); el.classList.remove('block'); });
            document.getElementById(tabId).classList.remove('hidden'); document.getElementById(tabId).classList.add('block');
            document.querySelectorAll('.tab-btn').forEach(b => { b.classList.remove('text-blue-600', 'border-blue-600'); b.classList.add('text-gray-500', 'border-transparent'); });
            btn.classList.remove('text-gray-500', 'border-transparent'); btn.classList.add('text-blue-600', 'border-blue-600');
        }
    </script>
@endsection