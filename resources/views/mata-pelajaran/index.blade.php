@extends('layouts.app')

@section('title', 'Data Mata Pelajaran')

@section('content')
    <!-- HEADER SECTION -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Manajemen Mata Pelajaran</h1>
            <p class="text-sm text-gray-500 font-medium mt-1">Kelola daftar mata pelajaran beserta kode uniknya.</p>
        </div>
        <!-- Tombol Responsive: Full width di HP, Auto di Desktop -->
        <div class="flex flex-col sm:flex-row items-center gap-2 w-full sm:w-auto mt-2 sm:mt-0">
            <button onclick="openModal('modal-import')" class="w-full sm:w-auto justify-center bg-green-600 hover:bg-green-700 text-white font-bold py-2.5 px-5 rounded-xl shadow-sm transition flex items-center gap-2 text-sm">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                <span>Import Excel</span>
            </button>
            <button onclick="openModal('modal-tambah')" class="w-full sm:w-auto justify-center bg-maarif-600 hover:bg-maarif-700 text-white font-bold py-2.5 px-5 rounded-xl shadow-sm transition flex items-center gap-2 text-sm">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                <span>Tambah Mapel</span>
            </button>
        </div>
    </div>

    <!-- MAIN CARD -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden w-full">
        
        <!-- Toolbar (Search Form) -->
        <div class="p-4 sm:px-6 border-b border-gray-100 flex flex-col sm:flex-row gap-3 justify-between items-center bg-white">
            <form action="/mata-pelajaran" method="GET" class="relative w-full sm:w-80">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode atau nama mapel..." class="w-full pl-10 pr-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:bg-white focus:border-maarif-600 focus:ring-2 focus:ring-maarif-100 outline-none transition" onchange="this.form.submit()">
            </form>
        </div>

        <!-- Area Tabel (Bisa digeser/swipe di HP) -->
        <div class="overflow-x-auto custom-scrollbar w-full">
            <table class="w-full text-left border-collapse whitespace-nowrap min-w-max">
                <thead>
                    <tr class="bg-gray-50/80 border-b border-gray-200 text-[13px] text-gray-500 uppercase tracking-wider">
                        <th class="py-4 px-4 sm:px-6 font-bold w-16 text-center">No</th>
                        <th class="py-4 px-4 sm:px-6 font-bold w-40">Kode Mapel</th>
                        <th class="py-4 px-4 sm:px-6 font-bold">Nama Mata Pelajaran</th>
                        <th class="py-4 px-4 sm:px-6 font-bold w-32 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-gray-100">
                    @forelse($mataPelajarans as $index => $mapel)
                        <tr class="hover:bg-gray-50/50 transition group">
                            <td class="py-3.5 px-4 sm:px-6 text-center font-medium text-gray-500">{{ $mataPelajarans->firstItem() + $index }}</td>
                            <td class="py-3.5 px-4 sm:px-6 font-bold text-gray-900"><span class="bg-gray-100 px-2.5 py-1 rounded-md border border-gray-200">{{ $mapel->kode_mapel }}</span></td>
                            <td class="py-3.5 px-4 sm:px-6 font-semibold text-gray-700">{{ $mapel->nama_mapel }}</td>
                            <td class="py-3.5 px-4 sm:px-6">
                                <div class="flex items-center justify-center gap-2">
                                    <button onclick="openModal('modal-edit-{{ $mapel->id }}')" class="p-2 sm:p-1.5 text-blue-600 bg-blue-50 hover:bg-blue-100 rounded-lg sm:rounded-md transition" title="Edit"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg></button>
                                    <button onclick="openModal('modal-hapus-{{ $mapel->id }}')" class="p-2 sm:p-1.5 text-red-600 bg-red-50 hover:bg-red-100 rounded-lg sm:rounded-md transition" title="Hapus"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg></button>
                                </div>
                            </td>
                        </tr>

                        <!-- ==================== MODAL EDIT (Responsive) ==================== -->
                        <div id="modal-edit-{{ $mapel->id }}" class="fixed inset-0 z-50 hidden opacity-0 transition-opacity duration-300">
                            <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" onclick="closeModal('modal-edit-{{ $mapel->id }}')"></div>
                            <div class="flex items-center justify-center min-h-screen px-4 py-10 text-center sm:p-0">
                                <!-- max-h-[90vh] dan flex-col agar form bisa di scroll di HP -->
                                <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:max-w-lg w-full scale-95 scale-transition flex flex-col max-h-[90vh]">
                                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 border-b border-gray-100 shrink-0">
                                        <h3 class="text-lg leading-6 font-bold text-gray-900">Edit Mata Pelajaran</h3>
                                    </div>
                                    <form action="/mata-pelajaran/{{ $mapel->id }}" method="POST" class="flex flex-col overflow-hidden">
                                        @csrf
                                        @method('PUT')
                                        <!-- overflow-y-auto agar isi form bisa discroll -->
                                        <div class="px-4 py-5 sm:p-6 space-y-4 overflow-y-auto custom-scrollbar">
                                            <div>
                                                <label class="block text-sm font-semibold text-gray-700 mb-1">Kode Mapel <span class="text-red-500">*</span></label>
                                                <input type="text" name="kode_mapel" value="{{ $mapel->kode_mapel }}" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:bg-white focus:border-maarif-600 focus:ring-2 focus:ring-maarif-100 outline-none transition" required>
                                            </div>
                                            <div>
                                                <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Mata Pelajaran <span class="text-red-500">*</span></label>
                                                <input type="text" name="nama_mapel" value="{{ $mapel->nama_mapel }}" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:bg-white focus:border-maarif-600 focus:ring-2 focus:ring-maarif-100 outline-none transition" required>
                                            </div>
                                        </div>
                                        <!-- Tombol flex-col (atas bawah di HP) & sm:flex-row-reverse (Kanan Kiri di Desktop) -->
                                        <div class="bg-gray-50 px-4 py-4 sm:px-6 flex flex-col sm:flex-row-reverse gap-2 sm:gap-3 border-t border-gray-100 shrink-0">
                                            <button type="submit" class="w-full inline-flex justify-center rounded-xl px-4 py-2.5 sm:py-2 bg-blue-600 text-base font-bold text-white hover:bg-blue-700 transition sm:w-auto sm:text-sm">Perbarui Data</button>
                                            <button type="button" onclick="closeModal('modal-edit-{{ $mapel->id }}')" class="w-full inline-flex justify-center rounded-xl border border-gray-300 px-4 py-2.5 sm:py-2 bg-white text-base font-bold text-gray-700 hover:bg-gray-50 transition sm:w-auto sm:text-sm">Batal</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- ==================== MODAL HAPUS (Responsive) ==================== -->
                        <div id="modal-hapus-{{ $mapel->id }}" class="fixed inset-0 z-50 hidden opacity-0 transition-opacity duration-300">
                            <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" onclick="closeModal('modal-hapus-{{ $mapel->id }}')"></div>
                            <div class="flex items-center justify-center min-h-screen px-4 py-10 text-center sm:p-0">
                                <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:max-w-md w-full scale-95 scale-transition">
                                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                        <div class="sm:flex sm:items-start flex-col sm:flex-row items-center sm:items-start text-center sm:text-left">
                                            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10 mb-4 sm:mb-0">
                                                <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                                            </div>
                                            <div class="sm:ml-4">
                                                <h3 class="text-lg leading-6 font-bold text-gray-900">Hapus Mata Pelajaran</h3>
                                                <div class="mt-2">
                                                    <p class="text-sm text-gray-500">Yakin ingin menghapus <strong>{{ $mapel->nama_mapel }} ({{ $mapel->kode_mapel }})</strong>?</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <form action="/mata-pelajaran/{{ $mapel->id }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <div class="bg-gray-50 px-4 py-4 sm:px-6 flex flex-col sm:flex-row-reverse gap-2 sm:gap-3 border-t border-gray-100">
                                            <button type="submit" class="w-full inline-flex justify-center rounded-xl px-4 py-2.5 sm:py-2 bg-red-600 text-base font-bold text-white hover:bg-red-700 transition sm:w-auto sm:text-sm">Ya, Hapus Data</button>
                                            <button type="button" onclick="closeModal('modal-hapus-{{ $mapel->id }}')" class="w-full inline-flex justify-center rounded-xl border border-gray-300 px-4 py-2.5 sm:py-2 bg-white text-base font-bold text-gray-700 hover:bg-gray-50 transition sm:w-auto sm:text-sm">Batal</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                    @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center text-gray-500 font-medium text-sm">
                                Data mata pelajaran tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="p-4 sm:px-6 border-t border-gray-100 bg-gray-50 overflow-x-auto w-full">
            {{ $mataPelajarans->links() }}
        </div>
    </div>

    <!-- ==================== MODAL TAMBAH DATA ==================== -->
    <div id="modal-tambah" class="fixed inset-0 z-50 hidden opacity-0 transition-opacity duration-300">
        <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" onclick="closeModal('modal-tambah')"></div>
        <div class="flex items-center justify-center min-h-screen px-4 py-10 text-center sm:p-0">
            <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:max-w-lg w-full scale-95 scale-transition flex flex-col max-h-[90vh]">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 border-b border-gray-100 shrink-0">
                    <h3 class="text-lg leading-6 font-bold text-gray-900">Tambah Mata Pelajaran</h3>
                </div>
                <form action="/mata-pelajaran" method="POST" class="flex flex-col overflow-hidden">
                    @csrf
                    <div class="px-4 py-5 sm:p-6 space-y-4 overflow-y-auto custom-scrollbar">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Kode Mapel <span class="text-red-500">*</span></label>
                            <input type="text" name="kode_mapel" placeholder="Contoh: MP-015" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:bg-white focus:border-maarif-600 focus:ring-2 focus:ring-maarif-100 outline-none transition" required>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Mata Pelajaran <span class="text-red-500">*</span></label>
                            <input type="text" name="nama_mapel" placeholder="Contoh: Pemrograman Dasar" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:bg-white focus:border-maarif-600 focus:ring-2 focus:ring-maarif-100 outline-none transition" required>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-4 sm:px-6 flex flex-col sm:flex-row-reverse gap-2 sm:gap-3 border-t border-gray-100 shrink-0">
                        <button type="submit" class="w-full inline-flex justify-center rounded-xl px-4 py-2.5 sm:py-2 bg-maarif-600 text-base font-bold text-white hover:bg-maarif-700 transition sm:w-auto sm:text-sm">Simpan Data</button>
                        <button type="button" onclick="closeModal('modal-tambah')" class="w-full inline-flex justify-center rounded-xl border border-gray-300 px-4 py-2.5 sm:py-2 bg-white text-base font-bold text-gray-700 hover:bg-gray-50 transition sm:w-auto sm:text-sm">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ==================== MODAL IMPORT EXCEL ==================== -->
    <div id="modal-import" class="fixed inset-0 z-50 hidden opacity-0 transition-opacity duration-300">
        <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" onclick="closeModal('modal-import')"></div>
        <div class="flex items-center justify-center min-h-screen px-4 py-10 text-center sm:p-0">
            <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:max-w-lg w-full scale-95 scale-transition flex flex-col max-h-[90vh]">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 border-b border-gray-100 shrink-0">
                    <h3 class="text-lg leading-6 font-bold text-gray-900">Import Data via Excel</h3>
                    <p class="text-sm text-gray-500 mt-1">Unggah file .xlsx atau .csv untuk menambahkan banyak data sekaligus.</p>
                </div>
                
                <form action="/mata-pelajaran/import" method="POST" enctype="multipart/form-data" onsubmit="startLoading(this)" class="flex flex-col overflow-hidden">
                    @csrf
                    <div class="px-4 py-5 sm:p-6 space-y-4 overflow-y-auto custom-scrollbar">
                        <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 sm:p-8 text-center bg-gray-50 hover:bg-gray-100 transition cursor-pointer relative overflow-hidden group">
                            <svg class="mx-auto h-10 w-10 sm:h-12 sm:w-12 text-green-500 mb-2 sm:mb-3 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                            <p class="text-[13px] sm:text-sm font-semibold text-gray-700">Klik untuk mengunggah file</p>
                            <p id="file-name" class="text-[11px] sm:text-xs text-gray-500 mt-2">Format: XLSX, CSV (Max: 2MB)</p>
                            <input type="file" name="file" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" accept=".xlsx, .csv" required onchange="updateFileName(this)">
                        </div>

                        <div class="text-[13px] sm:text-sm text-blue-700 bg-blue-50 p-3 rounded-lg flex items-center gap-2 border border-blue-100 mt-4">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                            <a href="/mata-pelajaran/template" class="font-bold hover:underline">Unduh Template Excel (.xlsx)</a>
                        </div>
                    </div>
                    
                    <div class="bg-gray-50 px-4 py-4 sm:px-6 flex flex-col sm:flex-row-reverse gap-2 sm:gap-3 border-t border-gray-100 shrink-0">
                        <button type="submit" id="btn-import" class="w-full inline-flex justify-center items-center gap-2 rounded-xl px-4 py-2.5 sm:py-2 bg-green-600 text-base font-bold text-white hover:bg-green-700 transition sm:w-auto sm:text-sm">
                            <svg id="spinner-import" class="hidden animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            <span id="text-import">Proses Import</span>
                        </button>
                        <button type="button" onclick="closeModal('modal-import')" class="w-full inline-flex justify-center rounded-xl border border-gray-300 px-4 py-2.5 sm:py-2 bg-white text-base font-bold text-gray-700 hover:bg-gray-50 transition sm:w-auto sm:text-sm">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ==================== TOAST NOTIFICATION (MODERN & RESPONSIVE) ==================== -->
    @if(session('success'))
        <div id="toast-success" class="fixed top-4 left-4 right-4 sm:left-auto sm:top-6 sm:right-6 z-[100] flex items-center w-auto sm:w-full max-w-sm p-4 bg-white rounded-2xl shadow-xl border border-gray-100 transform transition-all duration-500 translate-x-[150%] opacity-0" role="alert">
            <div class="inline-flex items-center justify-center flex-shrink-0 w-10 h-10 sm:w-12 sm:h-12 text-maarif-700 bg-maarif-100 rounded-xl">
                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
            </div>
            <div class="ml-3 sm:ml-4 mr-2 flex-1">
                <h4 class="text-[13px] sm:text-sm font-extrabold text-gray-900">Berhasil!</h4>
                <p class="text-[12px] sm:text-[13px] font-medium text-gray-500 mt-0.5 leading-snug">{{ session('success') }}</p>
            </div>
            <button type="button" onclick="closeToast('toast-success')" class="ml-auto bg-white text-gray-400 hover:text-gray-900 rounded-lg p-1.5 hover:bg-gray-50 transition border border-transparent hover:border-gray-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
    @endif

    @if($errors->any())
        <div id="toast-error" class="fixed top-4 left-4 right-4 sm:left-auto sm:top-6 sm:right-6 z-[100] flex items-center w-auto sm:w-full max-w-sm p-4 bg-white rounded-2xl shadow-xl border border-gray-100 transform transition-all duration-500 translate-x-[150%] opacity-0" role="alert">
            <div class="inline-flex items-center justify-center flex-shrink-0 w-10 h-10 sm:w-12 sm:h-12 text-red-600 bg-red-100 rounded-xl">
                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div class="ml-3 sm:ml-4 mr-2 flex-1">
                <h4 class="text-[13px] sm:text-sm font-extrabold text-gray-900">Oops, Gagal!</h4>
                <p class="text-[12px] sm:text-[13px] font-medium text-gray-500 mt-0.5 leading-snug">{{ $errors->first() }}</p>
            </div>
            <button type="button" onclick="closeToast('toast-error')" class="ml-auto bg-white text-gray-400 hover:text-gray-900 rounded-lg p-1.5 hover:bg-gray-50 transition border border-transparent hover:border-gray-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
    @endif

    <!-- Script Logika UI -->
    <script>
        function updateFileName(input) {
            const fileNameDisplay = document.getElementById('file-name');
            if (input.files && input.files.length > 0) {
                fileNameDisplay.innerHTML = `<span class="text-green-600 font-bold bg-green-50 px-2 py-1 rounded-md">📄 ${input.files[0].name}</span>`;
            } else {
                fileNameDisplay.textContent = "Format: XLSX, CSV (Max: 2MB)";
            }
        }

        function startLoading(form) {
            const btn = document.getElementById('btn-import');
            const spinner = document.getElementById('spinner-import');
            const text = document.getElementById('text-import');
            btn.disabled = true;
            btn.classList.add('opacity-75', 'cursor-not-allowed');
            spinner.classList.remove('hidden');
            text.textContent = 'Mengimpor...';
        }

        function openModal(id) {
            const modal = document.getElementById(id);
            const content = modal.querySelector('.scale-transition');
            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                content.classList.remove('scale-95');
                content.classList.add('scale-100');
            }, 10);
        }

        function closeModal(id) {
            const modal = document.getElementById(id);
            const content = modal.querySelector('.scale-transition');
            modal.classList.add('opacity-0');
            content.classList.remove('scale-100');
            content.classList.add('scale-95');
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }

        document.addEventListener('DOMContentLoaded', function() {
            const toastSuccess = document.getElementById('toast-success');
            const toastError = document.getElementById('toast-error');

            if (toastSuccess) {
                setTimeout(() => { toastSuccess.classList.remove('translate-x-[150%]', 'opacity-0'); }, 100);
                setTimeout(() => { closeToast('toast-success'); }, 4000); 
            }
            if (toastError) {
                setTimeout(() => { toastError.classList.remove('translate-x-[150%]', 'opacity-0'); }, 100);
                setTimeout(() => { closeToast('toast-error'); }, 5000);
            }
        });

        function closeToast(id) {
            const toast = document.getElementById(id);
            if (toast) {
                toast.classList.add('translate-x-[150%]', 'opacity-0'); 
                setTimeout(() => { toast.remove(); }, 500);
            }
        }
    </script>
@endsection