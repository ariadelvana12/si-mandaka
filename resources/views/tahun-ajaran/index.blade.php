@extends('layouts.app')

@section('title', 'Data Tahun Ajaran')

@section('content')
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Data Tahun Ajaran</h1>
            <p class="text-sm text-gray-500 font-medium mt-1">Kelola periode akademik. Hanya ada satu tahun ajaran aktif pada satu waktu.</p>
        </div>
        <button onclick="openModal('modal-tambah')" class="bg-maarif-600 hover:bg-maarif-700 text-white font-bold py-2.5 px-5 rounded-xl shadow-sm transition flex items-center gap-2 text-sm w-fit">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
            Tambah Tahun Ajaran
        </button>
    </div>

    <!-- Alert Success / Error (Dari Controller) -->
    @if(session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl flex items-center gap-3">
            <svg class="w-5 h-5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span class="text-sm font-bold">{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl flex items-center gap-3">
            <svg class="w-5 h-5 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span class="text-sm font-bold">{{ session('error') }}</span>
        </div>
    @endif

    <div class="mb-6 bg-blue-50 border border-blue-100 rounded-xl p-4 flex items-start gap-3">
        <svg class="w-5 h-5 text-blue-600 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        <div class="text-sm text-blue-800 font-medium">
            <span class="font-bold">Informasi Sistem:</span> Ketika Anda mengaktifkan Tahun Ajaran baru, seluruh data operasional (Kehadiran, Nilai, Pembagian Kelas) akan dimulai dari kosong. Data pada tahun ajaran sebelumnya tetap tersimpan aman di dalam arsip database.
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="bg-gray-50/80 border-b border-gray-200 text-[13px] text-gray-500 uppercase tracking-wider">
                        <th class="py-4 px-6 font-bold w-16 text-center">No</th>
                        <th class="py-4 px-6 font-bold">Tahun Ajaran</th>
                        <th class="py-4 px-6 font-bold">Semester</th>
                        <th class="py-4 px-6 font-bold text-center w-32">Status</th>
                        <th class="py-4 px-6 font-bold w-32 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-gray-100">
                    
                    @forelse($tahunAjarans as $index => $ta)
                        <!-- Highlight background jika aktif -->
                        <tr class="hover:bg-gray-50/50 transition group {{ $ta->is_active ? 'bg-maarif-50/30' : '' }}">
                            <td class="py-3.5 px-6 text-center font-medium text-gray-500">{{ $index + 1 }}</td>
                            <td class="py-3.5 px-6 font-bold text-gray-900">{{ $ta->nama }}</td>
                            <td class="py-3.5 px-6 font-semibold text-gray-700">{{ $ta->semester }}</td>
                            <td class="py-3.5 px-6 text-center">
                                @if($ta->is_active)
                                    <div class="inline-flex items-center justify-center bg-maarif-100 text-maarif-700 border border-maarif-200 px-3 py-1 rounded-full gap-1.5">
                                        <span class="w-2 h-2 rounded-full bg-maarif-600 animate-pulse"></span>
                                        <span class="text-xs font-bold">AKTIF</span>
                                    </div>
                                @else
                                    <form action="/tahun-ajaran/{{ $ta->id }}/set-aktif" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="text-xs font-bold text-gray-500 bg-gray-100 hover:bg-gray-200 hover:text-gray-700 px-3 py-1 rounded-full transition border border-gray-200">
                                            Set Aktif
                                        </button>
                                    </form>
                                @endif
                            </td>
                            <td class="py-3.5 px-6">
                                <div class="flex items-center justify-center gap-2">
                                    <button onclick="openModal('modal-edit-{{ $ta->id }}')" class="p-1.5 text-blue-600 bg-blue-50 hover:bg-blue-100 rounded-md transition" title="Edit Data">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>
                                    
                                    @if($ta->is_active)
                                        <!-- Tombol Hapus Mati kalau Aktif -->
                                        <button class="p-1.5 text-gray-400 bg-gray-100 rounded-md cursor-not-allowed" title="Data aktif tidak dapat dihapus">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    @else
                                        <!-- Tombol Hapus Hidup -->
                                        <button onclick="openModal('modal-hapus-{{ $ta->id }}')" class="p-1.5 text-red-600 bg-red-50 hover:bg-red-100 rounded-md transition" title="Hapus Data">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>

                        <!-- ==================== MODAL EDIT DATA (Spesifik per ID) ==================== -->
                        <div id="modal-edit-{{ $ta->id }}" class="fixed inset-0 z-50 hidden opacity-0 transition-opacity duration-300">
                            <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" onclick="closeModal('modal-edit-{{ $ta->id }}')"></div>
                            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
                                <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:max-w-lg w-full scale-95 scale-transition">
                                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 border-b border-gray-100">
                                        <h3 class="text-lg leading-6 font-bold text-gray-900">Edit Tahun Ajaran</h3>
                                    </div>
                                    <form action="/tahun-ajaran/{{ $ta->id }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="px-4 py-5 sm:p-6 space-y-4">
                                            <div>
                                                <label class="block text-sm font-semibold text-gray-700 mb-1">Tahun Ajaran <span class="text-red-500">*</span></label>
                                                <input type="text" name="nama" value="{{ $ta->nama }}" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:bg-white focus:border-maarif-600 focus:ring-2 focus:ring-maarif-100 outline-none transition" required>
                                            </div>
                                            <div>
                                                <label class="block text-sm font-semibold text-gray-700 mb-1">Semester <span class="text-red-500">*</span></label>
                                                <select name="semester" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:bg-white focus:border-maarif-600 focus:ring-2 focus:ring-maarif-100 outline-none transition" required>
                                                    <option value="Ganjil" {{ $ta->semester == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                                                    <option value="Genap" {{ $ta->semester == 'Genap' ? 'selected' : '' }}>Genap</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="bg-gray-50 px-4 py-3 sm:px-6 flex flex-row-reverse gap-2 border-t border-gray-100">
                                            <button type="submit" class="w-full inline-flex justify-center rounded-xl px-4 py-2 bg-blue-600 text-base font-bold text-white hover:bg-blue-700 transition sm:w-auto sm:text-sm">Perbarui Data</button>
                                            <button type="button" onclick="closeModal('modal-edit-{{ $ta->id }}')" class="mt-3 w-full inline-flex justify-center rounded-xl border border-gray-300 px-4 py-2 bg-white text-base font-bold text-gray-700 hover:bg-gray-50 transition sm:mt-0 sm:w-auto sm:text-sm">Batal</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- ==================== MODAL KONFIRMASI HAPUS (Spesifik per ID) ==================== -->
                        <div id="modal-hapus-{{ $ta->id }}" class="fixed inset-0 z-50 hidden opacity-0 transition-opacity duration-300">
                            <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" onclick="closeModal('modal-hapus-{{ $ta->id }}')"></div>
                            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                                <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md w-full scale-95 scale-transition">
                                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                        <div class="sm:flex sm:items-start">
                                            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                                <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                                            </div>
                                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                                                <h3 class="text-lg leading-6 font-bold text-gray-900">Hapus Tahun Ajaran</h3>
                                                <div class="mt-2">
                                                    <p class="text-sm text-gray-500">Apakah Anda yakin ingin menghapus Tahun Ajaran <strong>{{ $ta->nama }} ({{ $ta->semester }})</strong>? Tindakan ini tidak dapat dibatalkan.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <form action="/tahun-ajaran/{{ $ta->id }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <div class="bg-gray-50 px-4 py-3 sm:px-6 flex flex-row-reverse gap-2 border-t border-gray-100">
                                            <button type="submit" class="w-full inline-flex justify-center rounded-xl px-4 py-2 bg-red-600 text-base font-bold text-white hover:bg-red-700 transition sm:w-auto sm:text-sm">Ya, Hapus Data</button>
                                            <button type="button" onclick="closeModal('modal-hapus-{{ $ta->id }}')" class="mt-3 w-full inline-flex justify-center rounded-xl border border-gray-300 px-4 py-2 bg-white text-base font-bold text-gray-700 hover:bg-gray-50 transition sm:mt-0 sm:w-auto sm:text-sm">Batal</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                    @empty
                        <!-- Jika Database Kosong -->
                        <tr>
                            <td colspan="5" class="py-8 text-center">
                                <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                <p class="text-gray-500 font-semibold">Belum ada data Tahun Ajaran.</p>
                                <p class="text-sm text-gray-400 mt-1">Silakan tambah data baru melalui tombol di atas.</p>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
    </div>

    <!-- ==================== MODAL TAMBAH DATA (Global) ==================== -->
    <div id="modal-tambah" class="fixed inset-0 z-50 hidden opacity-0 transition-opacity duration-300">
        <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" onclick="closeModal('modal-tambah')"></div>
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:max-w-lg w-full scale-95 scale-transition">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 border-b border-gray-100">
                    <h3 class="text-lg leading-6 font-bold text-gray-900">Tambah Tahun Ajaran</h3>
                    <p class="text-sm text-gray-500 mt-1">Masukkan data tahun ajaran dan semester baru.</p>
                </div>
                <!-- Perhatikan action="/tahun-ajaran" dan method="POST" -->
                <form action="/tahun-ajaran" method="POST">
                    @csrf
                    <div class="px-4 py-5 sm:p-6 space-y-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Tahun Ajaran <span class="text-red-500">*</span></label>
                            <input type="text" name="nama" placeholder="Contoh: 2026/2027" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:bg-white focus:border-maarif-600 focus:ring-2 focus:ring-maarif-100 outline-none transition" required>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Semester <span class="text-red-500">*</span></label>
                            <select name="semester" class="w-full px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:bg-white focus:border-maarif-600 focus:ring-2 focus:ring-maarif-100 outline-none transition" required>
                                <option value="" disabled selected>-- Pilih Semester --</option>
                                <option value="Ganjil">Ganjil</option>
                                <option value="Genap">Genap</option>
                            </select>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 flex flex-row-reverse gap-2 border-t border-gray-100">
                        <button type="submit" class="w-full inline-flex justify-center rounded-xl px-4 py-2 bg-maarif-600 text-base font-bold text-white hover:bg-maarif-700 transition sm:w-auto sm:text-sm">Simpan Data</button>
                        <button type="button" onclick="closeModal('modal-tambah')" class="mt-3 w-full inline-flex justify-center rounded-xl border border-gray-300 px-4 py-2 bg-white text-base font-bold text-gray-700 hover:bg-gray-50 transition sm:mt-0 sm:w-auto sm:text-sm">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Script Animasi Modal -->
    <script>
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
    </script>
@endsection