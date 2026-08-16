@extends('layouts.app')

@section('title', 'Data Guru')

@section('content')
    <style>
        /* CSS Murni agar form tidak melayang */
        .input-modern {
            width: 100%;
            padding: 0.625rem 0.875rem;
            background-color: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            color: #111827;
            outline: none;
            transition: all 0.2s ease-in-out;
        }
        .input-modern:focus {
            border-color: #16a34a;
            box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.15);
        }
        .input-modern::placeholder {
            color: #9ca3af;
        }
    </style>

    <!-- HEADER SECTION -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Manajemen Data Guru</h1>
            <p class="text-sm text-gray-500 font-medium mt-1">Kelola data tenaga pendidik, edit profil, dan import dari Excel.</p>
        </div>
        <div class="flex flex-col sm:flex-row items-center gap-2 w-full sm:w-auto mt-2 sm:mt-0">
            <button onclick="openModal('modal-import')" class="w-full sm:w-auto justify-center bg-green-600 hover:bg-green-700 text-white font-bold py-2.5 px-5 rounded-xl shadow-sm transition flex items-center gap-2 text-sm">
                <!-- Icon Arrow Down Tray (Heroicons) -->
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>
                <span>Import Excel</span>
            </button>
            <button onclick="openModal('modal-tambah')" class="w-full sm:w-auto justify-center bg-maarif-600 hover:bg-maarif-700 text-white font-bold py-2.5 px-5 rounded-xl shadow-sm transition flex items-center gap-2 text-sm">
                <!-- Icon User Plus (Heroicons) -->
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM4 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 10.374 21c-2.331 0-4.512-.645-6.374-1.766Z" /></svg>
                <span>Tambah Guru</span>
            </button>
        </div>
    </div>

    <!-- MAIN CARD -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden w-full">
        
        <!-- Toolbar (Search & Sort) -->
        <div class="p-4 sm:px-6 border-b border-gray-100 flex flex-col sm:flex-row gap-3 justify-between items-center bg-white">
            <form action="/guru" method="GET" class="flex flex-col sm:flex-row items-center gap-3 w-full sm:w-auto">
                <div class="relative w-full sm:w-40">
                   <select name="sort" onchange="this.form.submit()" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm text-gray-700 focus:border-maarif-600 focus:ring-2 focus:ring-maarif-100 outline-none transition cursor-pointer">
    <option value="terbaru" {{ request('sort') == 'terbaru' ? 'selected' : '' }}>Terbaru</option>
    <option value="az" {{ request('sort') == 'az' ? 'selected' : '' }}>A-Z (Nama)</option>
    <option value="za" {{ request('sort') == 'za' ? 'selected' : '' }}>Z-A (Nama)</option>
</select>
                </div>
                <div class="relative w-full sm:w-80">
                    <!-- Icon Search (Heroicons) -->
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau NIP/NUPTK..." class="w-full pl-9 pr-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:bg-white focus:border-maarif-600 focus:ring-2 focus:ring-maarif-100 outline-none transition" onchange="this.form.submit()">
                </div>
            </form>
        </div>

        <!-- Area Tabel -->
        <div class="overflow-x-auto custom-scrollbar w-full">
            <table class="w-full text-left border-collapse whitespace-nowrap min-w-max">
                <thead>
                    <tr class="bg-gray-50/80 border-b border-gray-200 text-[13px] text-gray-500 uppercase tracking-wider">
                        <th class="py-4 px-4 sm:px-6 font-bold w-16 text-center">No</th>
                        <th class="py-4 px-4 sm:px-6 font-bold">Nama Guru</th>
                        <th class="py-4 px-4 sm:px-6 font-bold">NIP / NUPTK</th>
                        <th class="py-4 px-4 sm:px-6 font-bold w-32 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-gray-100">
                    @forelse($gurus as $index => $guru)
                        <tr class="hover:bg-gray-50/50 transition group">
                            <td class="py-3.5 px-4 sm:px-6 text-center font-medium text-gray-500">{{ $gurus->firstItem() + $index }}</td>
                            <td class="py-3.5 px-4 sm:px-6">
                                <div class="font-bold text-gray-900">{{ $guru->nama_lengkap }}</div>
                                <div class="text-[12px] text-gray-500 font-medium">{{ $guru->pendidikan_terakhir ?? 'Pendidikan belum diatur' }} &bull; {{ $guru->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</div>
                            </td>
                            <td class="py-3.5 px-4 sm:px-6 font-bold text-gray-700">
                                @if($guru->nip_nuptk)
                                    <span class="bg-gray-100 border border-gray-200 px-2 py-1 rounded-md">{{ $guru->nip_nuptk }}</span>
                                @else
                                    <span class="text-gray-400 italic font-medium">Belum Ada</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 sm:px-6">
                                <div class="flex items-center justify-center gap-2">
                                    <button onclick="openModal('modal-edit-{{ $guru->id }}')" class="p-2 sm:p-1.5 text-blue-600 bg-blue-50 hover:bg-blue-100 rounded-lg sm:rounded-md transition" title="Edit Guru">
                                        <!-- Icon Edit/Pencil (Heroicons) -->
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" /></svg>
                                    </button>
                                    <button onclick="openModal('modal-hapus-{{ $guru->id }}')" class="p-2 sm:p-1.5 text-red-600 bg-red-50 hover:bg-red-100 rounded-lg sm:rounded-md transition" title="Hapus Guru">
                                        <!-- Icon Trash (Heroicons) -->
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" /></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- ==================== MODAL EDIT GURU ==================== -->
                        <div id="modal-edit-{{ $guru->id }}" class="fixed inset-0 z-50 hidden opacity-0 transition-opacity duration-300">
                            <div class="absolute inset-0 bg-gray-900/80 backdrop-blur-sm" onclick="closeModal('modal-edit-{{ $guru->id }}')"></div>
                            <div class="flex items-center justify-center min-h-screen px-4 py-10 text-center sm:p-0">
                                <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:max-w-2xl w-full scale-95 scale-transition flex flex-col max-h-[90vh]">
                                    <div class="bg-white px-6 pt-6 pb-4 border-b border-gray-100 shrink-0">
                                        <h3 class="text-xl font-extrabold text-gray-900">Edit Biodata Guru</h3>
                                        <p class="text-[13px] text-gray-500 mt-1">Perbarui profil dan biodata <span class="font-bold text-gray-800">{{ $guru->nama_lengkap }}</span></p>
                                    </div>
                                    <form action="/guru/{{ $guru->id }}" method="POST" class="flex flex-col overflow-hidden h-full">
                                        @csrf
                                        @method('PUT')
                                        <div class="px-6 py-5 space-y-4 overflow-y-auto custom-scrollbar bg-gray-50/50 flex-1">
                                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-5 gap-y-4">
                                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">NIP / NUPTK</label><input type="text" name="nip_nuptk" value="{{ $guru->nip_nuptk }}" class="input-modern" placeholder="Kosongkan jika belum ada"></div>
                                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">Nama Lengkap & Gelar <span class="text-red-500">*</span></label><input type="text" name="nama_lengkap" value="{{ $guru->nama_lengkap }}" class="input-modern" required></div>
                                                
                                                <div>
                                                    <label class="block text-[13px] font-semibold text-gray-700 mb-1">Jenis Kelamin <span class="text-red-500">*</span></label>
                                                    <select name="jenis_kelamin" class="input-modern" required>
                                                        <option value="L" {{ $guru->jenis_kelamin == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                                        <option value="P" {{ $guru->jenis_kelamin == 'P' ? 'selected' : '' }}>Perempuan</option>
                                                    </select>
                                                </div>
                                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">Tempat Lahir</label><input type="text" name="tempat_lahir" value="{{ $guru->tempat_lahir }}" class="input-modern"></div>
                                                
                                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">Tanggal Lahir</label><input type="date" name="tanggal_lahir" value="{{ $guru->tanggal_lahir }}" class="input-modern"></div>
                                                <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">Nomor WhatsApp / HP</label><input type="text" name="no_hp" value="{{ $guru->no_hp }}" class="input-modern"></div>
                                                
                                                <div class="sm:col-span-2"><label class="block text-[13px] font-semibold text-gray-700 mb-1">Pendidikan Terakhir</label><input type="text" name="pendidikan_terakhir" value="{{ $guru->pendidikan_terakhir }}" class="input-modern" placeholder="Contoh: S1 Pendidikan Agama Islam"></div>
                                                <div class="sm:col-span-2"><label class="block text-[13px] font-semibold text-gray-700 mb-1">Alamat Lengkap</label><textarea name="alamat" rows="2" class="input-modern" placeholder="Alamat domisili saat ini">{{ $guru->alamat }}</textarea></div>
                                            </div>
                                        </div>
                                        <div class="bg-white px-6 py-4 flex flex-col sm:flex-row-reverse gap-2 sm:gap-3 border-t border-gray-100 shrink-0">
                                            <button type="submit" class="w-full inline-flex justify-center rounded-xl px-5 py-2.5 bg-blue-600 text-base font-bold text-white hover:bg-blue-700 transition sm:w-auto sm:text-sm shadow-sm">Perbarui Data</button>
                                            <button type="button" onclick="closeModal('modal-edit-{{ $guru->id }}')" class="w-full inline-flex justify-center rounded-xl border border-gray-300 px-5 py-2.5 bg-white text-base font-bold text-gray-700 hover:bg-gray-50 transition sm:w-auto sm:text-sm">Batal</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- ==================== MODAL HAPUS ==================== -->
                        <div id="modal-hapus-{{ $guru->id }}" class="fixed inset-0 z-50 hidden opacity-0 transition-opacity duration-300">
                            <div class="absolute inset-0 bg-gray-900/80 backdrop-blur-sm" onclick="closeModal('modal-hapus-{{ $guru->id }}')"></div>
                            <div class="flex items-center justify-center min-h-screen px-4 py-10 text-center sm:p-0">
                                <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:max-w-md w-full scale-95 scale-transition">
                                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                        <div class="sm:flex sm:items-start flex-col sm:flex-row items-center sm:items-start text-center sm:text-left">
                                            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10 mb-4 sm:mb-0">
                                                <!-- Icon Warning Triangle (Heroicons) -->
                                                <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3Z" /></svg>
                                            </div>
                                            <div class="sm:ml-4">
                                                <h3 class="text-lg leading-6 font-bold text-gray-900">Hapus Data Guru</h3>
                                                <div class="mt-2"><p class="text-sm text-gray-500">Yakin ingin menghapus <strong>{{ $guru->nama_lengkap }}</strong> dari sistem?</p></div>
                                            </div>
                                        </div>
                                    </div>
                                    <form action="/guru/{{ $guru->id }}" method="POST">
                                        @csrf @method('DELETE')
                                        <div class="bg-gray-50 px-4 py-4 sm:px-6 flex flex-col sm:flex-row-reverse gap-2 sm:gap-3 border-t border-gray-100">
                                            <button type="submit" class="w-full inline-flex justify-center rounded-xl px-5 py-2.5 bg-red-600 text-base font-bold text-white hover:bg-red-700 transition sm:w-auto sm:text-sm">Ya, Hapus Data</button>
                                            <button type="button" onclick="closeModal('modal-hapus-{{ $guru->id }}')" class="w-full inline-flex justify-center rounded-xl border border-gray-300 px-5 py-2.5 bg-white text-base font-bold text-gray-700 hover:bg-gray-50 transition sm:w-auto sm:text-sm">Batal</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="4" class="py-10 text-center text-gray-500">
                                <!-- Icon Empty State (Heroicons) -->
                                <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" /></svg>
                                <span class="block font-medium text-sm">Belum ada data guru terdaftar.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($gurus->hasPages())
            <div class="p-4 sm:px-6 border-t border-gray-100 bg-gray-50 overflow-x-auto w-full">
                {{ $gurus->links() }}
            </div>
        @endif
    </div>

    <!-- ==================== MODAL TAMBAH GURU ==================== -->
    <div id="modal-tambah" class="fixed inset-0 z-50 hidden opacity-0 transition-opacity duration-300">
        <div class="absolute inset-0 bg-gray-900/80 backdrop-blur-sm" onclick="closeModal('modal-tambah')"></div>
        <div class="flex items-center justify-center min-h-screen px-4 py-10 text-center sm:p-0">
            <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:max-w-2xl w-full scale-95 scale-transition flex flex-col max-h-[90vh]">
                <div class="bg-white px-6 pt-6 pb-4 border-b border-gray-100 shrink-0">
                    <h3 class="text-xl font-extrabold text-gray-900">Tambah Guru Baru</h3>
                    <p class="text-[13px] text-gray-500 mt-1">Lengkapi form berikut untuk menambahkan data tenaga pendidik.</p>
                </div>
                <form action="/guru" method="POST" class="flex flex-col overflow-hidden h-full">
                    @csrf
                    <div class="px-6 py-5 space-y-4 overflow-y-auto custom-scrollbar bg-gray-50/50 flex-1">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-5 gap-y-4">
                            <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">NIP / NUPTK</label><input type="text" name="nip_nuptk" class="input-modern" placeholder="Kosongkan jika belum ada"></div>
                            <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">Nama Lengkap & Gelar <span class="text-red-500">*</span></label><input type="text" name="nama_lengkap" class="input-modern" required placeholder="Contoh: Ahmad Budiman, S.Pd."></div>
                            
                            <div>
                                <label class="block text-[13px] font-semibold text-gray-700 mb-1">Jenis Kelamin <span class="text-red-500">*</span></label>
                                <select name="jenis_kelamin" class="input-modern" required>
                                    <option value="" disabled selected>-- Pilih Jenis Kelamin --</option>
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </div>
                            <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">Tempat Lahir</label><input type="text" name="tempat_lahir" class="input-modern"></div>
                            
                            <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">Tanggal Lahir</label><input type="date" name="tanggal_lahir" class="input-modern"></div>
                            <div><label class="block text-[13px] font-semibold text-gray-700 mb-1">Nomor WhatsApp / HP</label><input type="text" name="no_hp" class="input-modern" placeholder="Contoh: 081234567890"></div>
                            
                            <div class="sm:col-span-2"><label class="block text-[13px] font-semibold text-gray-700 mb-1">Pendidikan Terakhir</label><input type="text" name="pendidikan_terakhir" class="input-modern" placeholder="Contoh: S1 Pendidikan Agama Islam"></div>
                            <div class="sm:col-span-2"><label class="block text-[13px] font-semibold text-gray-700 mb-1">Alamat Lengkap</label><textarea name="alamat" rows="2" class="input-modern" placeholder="Masukkan domisili saat ini"></textarea></div>
                        </div>
                    </div>
                    <div class="bg-white px-6 py-4 flex flex-col sm:flex-row-reverse gap-2 sm:gap-3 border-t border-gray-100 shrink-0">
                        <button type="submit" class="w-full inline-flex justify-center rounded-xl px-5 py-2.5 bg-maarif-600 text-base font-bold text-white hover:bg-maarif-700 transition sm:w-auto sm:text-sm shadow-sm">Simpan Data</button>
                        <button type="button" onclick="closeModal('modal-tambah')" class="w-full inline-flex justify-center rounded-xl border border-gray-300 px-5 py-2.5 bg-white text-base font-bold text-gray-700 hover:bg-gray-50 transition sm:w-auto sm:text-sm">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ==================== MODAL IMPORT EXCEL ==================== -->
    <div id="modal-import" class="fixed inset-0 z-50 hidden opacity-0 transition-opacity duration-300">
        <div class="absolute inset-0 bg-gray-900/80 backdrop-blur-sm" onclick="closeModal('modal-import')"></div>
        <div class="flex items-center justify-center min-h-screen px-4 py-10 text-center sm:p-0">
            <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:max-w-lg w-full scale-95 scale-transition flex flex-col max-h-[90vh]">
                <div class="bg-white px-6 pt-6 pb-4 border-b border-gray-100 shrink-0">
                    <h3 class="text-xl font-extrabold text-gray-900">Import Data via Excel</h3>
                    <p class="text-sm text-gray-500 mt-1">Unggah file .xlsx untuk menambahkan banyak data guru sekaligus.</p>
                </div>
                <form action="/guru/import" method="POST" enctype="multipart/form-data" onsubmit="startLoading(this)" class="flex flex-col overflow-hidden">
                    @csrf
                    <div class="px-6 py-5 space-y-4 overflow-y-auto custom-scrollbar">
                        <div class="border-2 border-dashed border-gray-300 rounded-xl p-8 text-center bg-gray-50 hover:bg-gray-100 transition cursor-pointer relative overflow-hidden group">
                            <!-- Icon Upload Cloud (Heroicons) -->
                            <svg class="mx-auto h-12 w-12 text-green-500 mb-3 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 16.5V9.75m0 0 3 3m-3-3-3 3M6.75 19.5a4.5 4.5 0 0 1-1.41-8.775 5.25 5.25 0 0 1 10.233-2.33 3 3 0 0 1 3.758 3.848A3.752 3.752 0 0 1 18 19.5H6.75Z" /></svg>
                            <p class="text-sm font-semibold text-gray-700">Klik untuk mengunggah file</p>
                            <p id="file-name" class="text-xs text-gray-500 mt-2">Format: XLSX, CSV (Max: 2MB)</p>
                            <input type="file" name="file" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" accept=".xlsx, .csv" required onchange="updateFileName(this)">
                        </div>
                        <div class="text-sm text-blue-700 bg-blue-50 p-3 rounded-lg flex items-center gap-2 border border-blue-100 mt-4">
                            <!-- Icon Template File (Heroicons) -->
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" /></svg>
                            <a href="/guru/template" class="font-bold hover:underline">Unduh Template Excel (.xlsx)</a>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-6 py-4 flex flex-col sm:flex-row-reverse gap-2 sm:gap-3 border-t border-gray-100 shrink-0">
                        <button type="submit" id="btn-import" class="w-full inline-flex justify-center items-center gap-2 rounded-xl px-5 py-2.5 bg-green-600 text-base font-bold text-white hover:bg-green-700 transition sm:w-auto sm:text-sm shadow-sm">
                            <span id="text-import">Proses Import</span>
                        </button>
                        <button type="button" onclick="closeModal('modal-import')" class="w-full inline-flex justify-center rounded-xl border border-gray-300 px-5 py-2.5 bg-white text-base font-bold text-gray-700 hover:bg-gray-50 transition sm:w-auto sm:text-sm">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- TOAST NOTIFICATION -->
    @if(session('success'))
        <div id="toast-success" class="fixed top-6 right-6 z-[100] flex items-center w-full max-w-sm p-4 bg-white rounded-2xl shadow-xl border border-gray-100 transform transition-all duration-500 translate-x-[150%] opacity-0" role="alert">
            <div class="inline-flex items-center justify-center flex-shrink-0 w-12 h-12 text-maarif-700 bg-maarif-100 rounded-xl">
                <!-- Icon Check Circle (Heroicons) -->
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
            </div>
            <div class="ml-4 mr-2 flex-1"><h4 class="text-sm font-extrabold text-gray-900">Berhasil!</h4><p class="text-[13px] font-medium text-gray-500 mt-0.5 leading-snug">{{ session('success') }}</p></div>
            <button onclick="closeToast('toast-success')" class="ml-auto bg-white text-gray-400 hover:text-gray-900 rounded-lg p-1.5 hover:bg-gray-50 transition border border-transparent hover:border-gray-200"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg></button>
        </div>
    @endif
    @if($errors->any())
        <div id="toast-error" class="fixed top-6 right-6 z-[100] flex items-center w-full max-w-sm p-4 bg-white rounded-2xl shadow-xl border border-gray-100 transform transition-all duration-500 translate-x-[150%] opacity-0" role="alert">
            <div class="inline-flex items-center justify-center flex-shrink-0 w-12 h-12 text-red-600 bg-red-100 rounded-xl">
                <!-- Icon X Circle (Heroicons) -->
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3Z" /></svg>
            </div>
            <div class="ml-4 mr-2 flex-1"><h4 class="text-sm font-extrabold text-gray-900">Oops, Gagal!</h4><p class="text-[13px] font-medium text-gray-500 mt-0.5 leading-snug">{{ $errors->first() }}</p></div>
            <button onclick="closeToast('toast-error')" class="ml-auto bg-white text-gray-400 hover:text-gray-900 rounded-lg p-1.5 hover:bg-gray-50 transition border border-transparent hover:border-gray-200"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg></button>
        </div>
    @endif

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
            btn.disabled = true; btn.classList.add('opacity-75', 'cursor-not-allowed');
            document.getElementById('text-import').textContent = 'Mengimpor Data...';
        }
        function openModal(id) {
            const modal = document.getElementById(id);
            const content = modal.querySelector('.scale-transition');
            modal.classList.remove('hidden');
            setTimeout(() => { modal.classList.remove('opacity-0'); content.classList.remove('scale-95'); content.classList.add('scale-100'); }, 10);
        }
        function closeModal(id) {
            const modal = document.getElementById(id);
            const content = modal.querySelector('.scale-transition');
            modal.classList.add('opacity-0'); content.classList.remove('scale-100'); content.classList.add('scale-95');
            setTimeout(() => { modal.classList.add('hidden'); }, 300);
        }
        document.addEventListener('DOMContentLoaded', function() {
            ['toast-success', 'toast-error'].forEach(id => {
                const toast = document.getElementById(id);
                if (toast) {
                    setTimeout(() => { toast.classList.remove('translate-x-[150%]', 'opacity-0'); }, 100);
                    setTimeout(() => { closeToast(id); }, id === 'toast-success' ? 4000 : 5000); 
                }
            });
        });
        function closeToast(id) {
            const toast = document.getElementById(id);
            if (toast) { toast.classList.add('translate-x-[150%]', 'opacity-0'); setTimeout(() => { toast.remove(); }, 500); }
        }
    </script>
@endsection