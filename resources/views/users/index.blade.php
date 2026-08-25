@extends('layouts.app')

@section('title', 'Data Pengguna')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Data Pengguna</h1>
        <p class="text-sm text-gray-500 font-medium mt-1">Kelola akses, akun, dan multi-peran (Admin, Guru, dll).</p>
    </div>
    
    <!-- KUMPULAN TOMBOL AKSI -->
    <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
        <!-- 1. Tombol Generate Massal -->
        <form action="/users/generate" method="POST" onsubmit="return confirm('Fitur ini akan menarik data dari Data Guru & Siswa, lalu membuatkan akun dengan password default 12345678. Lanjutkan?');" class="w-full sm:w-auto">
            @csrf
            <button type="submit" class="w-full sm:w-auto justify-center bg-amber-500 hover:bg-amber-600 text-white font-bold py-2.5 px-4 rounded-xl text-sm transition flex items-center gap-2 shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                Generate Akun Massal
            </button>
        </form>

        <!-- 🌟 TOMBOL BARU: CETAK KARTU TERPILIH -->
        <button type="button" onclick="cetakTerpilih()" class="w-full sm:w-auto justify-center flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-4 rounded-xl shadow-sm transition text-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
            Cetak Terpilih
        </button>

        <!-- 2. Tombol Tambah Manual -->
        <button onclick="openModal('modal-tambah')" class="w-full sm:w-auto justify-center bg-gray-900 hover:bg-gray-800 text-white font-bold py-2.5 px-4 rounded-xl text-sm transition flex items-center gap-2 shadow-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Tambah Manual
        </button>
    </div>
</div>

<!-- 🌟 TOOLBAR: Search & Filter -->
<div class="bg-white border border-gray-200 rounded-2xl shadow-sm mb-6 p-4">
    <form action="/users" method="GET" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="sm:col-span-2 relative">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email pengguna..." class="w-full pl-10 pr-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm focus:bg-white focus:border-indigo-500 outline-none transition">
            <svg class="absolute left-3 top-2.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
        </div>
        <div class="flex gap-2">
            <select name="role_filter" class="w-full bg-gray-50 border border-gray-200 rounded-lg text-sm focus:border-indigo-500 outline-none transition">
                <option value="">Semua Peran</option>
                @foreach(['Admin', 'Guru', 'Kesiswaan', 'Sekretaris', 'Bendahara', 'Siswa'] as $prn)
                    <option value="{{ $prn }}" {{ request('role_filter') == $prn ? 'selected' : '' }}>{{ $prn }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 bg-gray-900 text-white rounded-lg text-sm font-bold hover:bg-gray-800 transition">Filter</button>
        </div>
    </form>
</div>

<!-- TABEL PENGGUNA -->
<div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto custom-scrollbar">
        <table class="w-full text-left border-collapse whitespace-nowrap">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100 text-[11px] uppercase tracking-wider text-gray-500 font-extrabold">
                    <!-- 🌟 BARU: CHECKBOX PILIH SEMUA -->
                    <th class="py-4 px-6 w-12 text-center">
                        <input type="checkbox" id="checkAllUsers" onchange="toggleAllUsers(this)" class="w-4 h-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer" title="Pilih Semua">
                    </th>
                    <th class="py-4 px-2 text-center w-12">No</th>
                    <th class="py-4 px-6">Identitas Pengguna</th>
                    <th class="py-4 px-6 w-1/3">Peran / Akses</th>
                    <th class="py-4 px-6 text-center w-28">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm">
                @forelse ($users as $index => $user)
                <tr class="hover:bg-gray-50/50 transition">
                    
                    <!-- 🌟 BARU: CHECKBOX PER BARIS -->
                    <td class="py-4 px-6 text-center">
                        @php
                            $roleArray = is_array($user->role) ? $user->role : (is_string($user->role) ? json_decode($user->role, true) : []);
                        @endphp
                        
                        @if(!in_array('Admin', $roleArray ?? []))
                            <input type="checkbox" value="{{ $user->id }}" class="user-checkbox w-4 h-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer">
                        @else
                            <span class="text-[10px] text-gray-300 font-bold" title="Akun Admin tidak bisa dicetak">-</span>
                        @endif
                    </td>

                    <td class="py-4 px-2 text-center font-semibold text-gray-600">{{ ($users->firstItem() ?? 1) + $index }}</td>
                    <td class="py-4 px-6">
                        <div class="font-bold text-gray-900">{{ $user->name }}</div>
                        <div class="text-xs text-gray-500 mt-0.5">{{ $user->email }}</div>
                    </td>
                    <td class="py-4 px-6">
                        <div class="flex flex-wrap gap-1.5">
                            @php 
                                $userRoles = $user->role ?? []; 
                                if(is_string($userRoles)) $userRoles = json_decode($userRoles, true) ?? [$userRoles];
                            @endphp

                            @if(empty($userRoles))
                                <span class="text-xs text-gray-400 italic">Belum ada peran</span>
                            @else
                                @foreach($userRoles as $r)
                                    @php
                                        $color = 'bg-gray-100 text-gray-600';
                                        if($r == 'Admin') $color = 'bg-red-100 text-red-700';
                                        if($r == 'Guru') $color = 'bg-blue-100 text-blue-700';
                                        if($r == 'Kesiswaan') $color = 'bg-indigo-100 text-indigo-700';
                                        if($r == 'Sekretaris') $color = 'bg-purple-100 text-purple-700';
                                        if($r == 'Bendahara') $color = 'bg-green-100 text-green-700';
                                        if($r == 'Siswa') $color = 'bg-yellow-100 text-yellow-700';
                                    @endphp
                                    <span class="px-2.5 py-1 {{ $color }} rounded-lg text-[10px] font-bold border border-white/20 uppercase tracking-wider">
                                        {{ $r }}
                                    </span>
                                @endforeach
                            @endif
                        </div>
                    </td>
                    <td class="py-4 px-6">
                        <div class="flex items-center justify-center gap-2">
                            <button onclick="openModal('modal-edit-{{ $user->id }}')" class="p-2 text-indigo-600 bg-indigo-50 hover:bg-indigo-100 rounded-lg transition" title="Edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            </button>
                            @if(auth()->id() != $user->id)
                            <form action="/users/{{ $user->id }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pengguna ini?');" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-red-600 bg-red-50 hover:bg-red-100 rounded-lg transition" title="Hapus">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>

                <!-- MODAL EDIT PENGGUNA (TETAP SAMA SEPERTI KODEMU) -->
                <div id="modal-edit-{{ $user->id }}" class="fixed inset-0 z-50 hidden opacity-0 transition-opacity duration-300">
                    <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" onclick="closeModal('modal-edit-{{ $user->id }}')"></div>
                    <div class="flex items-center justify-center min-h-screen px-4 py-6 text-center">
                        <div class="relative bg-white rounded-2xl text-left shadow-2xl w-full max-w-lg transform transition-all scale-95 scale-transition">
                            <div class="bg-white px-6 py-4 border-b border-gray-100 flex justify-between items-center rounded-t-2xl">
                                <h3 class="text-lg font-bold text-gray-900">Edit Data Pengguna</h3>
                                <button type="button" onclick="closeModal('modal-edit-{{ $user->id }}')" class="text-gray-400 hover:text-gray-900"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
                            </div>
                            <form action="/users/{{ $user->id }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="p-6 space-y-4 max-h-[70vh] overflow-y-auto custom-scrollbar">
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <div><label class="block text-[13px] font-bold text-gray-700 mb-1">Nama Lengkap</label><input type="text" name="name" value="{{ $user->name }}" class="w-full padding-modern border rounded-lg p-2 text-sm" required></div>
                                        <div><label class="block text-[13px] font-bold text-gray-700 mb-1">Email</label><input type="email" name="email" value="{{ $user->email }}" class="w-full border rounded-lg p-2 text-sm" required></div>
                                    </div>
                                    <div>
                                        <label class="block text-[13px] font-bold text-gray-700 mb-1">Password Baru <span class="font-normal text-gray-400">(Opsional)</span></label>
                                        <input type="password" name="password" placeholder="Kosongkan jika tidak ingin mengubah sandi" class="w-full border rounded-lg p-2 text-sm">
                                    </div>
                                    <div class="pt-2">
                                        <label class="block text-[13px] font-bold text-gray-700 mb-2">Pilih Peran (Bisa Lebih dari Satu)</label>
                                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                                            @php $availableRoles = ['Admin', 'Guru', 'Kesiswaan', 'Sekretaris', 'Bendahara', 'Siswa']; @endphp
                                            @foreach($availableRoles as $prn)
                                                <label class="flex items-center gap-2 p-2.5 border border-gray-200 rounded-xl cursor-pointer hover:bg-indigo-50 transition group {{ in_array($prn, $userRoles) ? 'bg-indigo-50/50 border-indigo-200' : '' }}">
                                                    <input type="checkbox" name="roles[]" value="{{ $prn }}" class="w-4 h-4 text-indigo-600 rounded border-gray-300 focus:ring-indigo-500" {{ in_array($prn, $userRoles) ? 'checked' : '' }}>
                                                    <span class="text-[13px] font-bold text-gray-700 group-hover:text-indigo-700">{{ $prn }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                <div class="px-6 py-4 bg-gray-50 flex flex-col sm:flex-row-reverse gap-2 border-t rounded-b-2xl">
                                    <button type="submit" class="w-full sm:w-auto px-6 py-2.5 bg-indigo-600 text-white rounded-xl font-bold hover:bg-indigo-700 transition">Simpan Perubahan</button>
                                    <button type="button" onclick="closeModal('modal-edit-{{ $user->id }}')" class="w-full sm:w-auto px-6 py-2.5 border border-gray-300 bg-white rounded-xl font-bold text-gray-700 hover:bg-gray-50 transition">Batal</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @empty
                <tr>
                    <td colspan="5" class="py-8 text-center text-gray-500 font-bold">Belum ada data pengguna.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- LINK PAGINATION -->
    @if($users->hasPages())
    <div class="p-4 border-t border-gray-100 bg-gray-50/50">
        {{ $users->links() }}
    </div>
    @endif
</div>

<!-- MODAL TAMBAH PENGGUNA -->
<div id="modal-tambah" class="fixed inset-0 z-50 hidden opacity-0 transition-opacity duration-300">
    <!-- Konten Modal Tambah (Tidak ada perubahan, sama seperti aslimu) -->
    <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" onclick="closeModal('modal-tambah')"></div>
    <div class="flex items-center justify-center min-h-screen px-4 py-6 text-center">
        <div class="relative bg-white rounded-2xl text-left shadow-2xl w-full max-w-lg transform transition-all scale-95 scale-transition">
            <div class="bg-white px-6 py-4 border-b border-gray-100 flex justify-between items-center rounded-t-2xl">
                <h3 class="text-lg font-bold text-gray-900">Tambah Pengguna Baru</h3>
                <button type="button" onclick="closeModal('modal-tambah')" class="text-gray-400 hover:text-gray-900"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
            </div>
            <form action="/users" method="POST">
                @csrf
                <div class="p-6 space-y-4 max-h-[70vh] overflow-y-auto custom-scrollbar">
                    <div class="grid grid-cols-1 gap-4">
                        <div><label class="block text-[13px] font-bold text-gray-700 mb-1">Nama Lengkap</label><input type="text" name="name" class="w-full border rounded-lg p-2 text-sm" required></div>
                        <div><label class="block text-[13px] font-bold text-gray-700 mb-1">Email</label><input type="email" name="email" class="w-full border rounded-lg p-2 text-sm" required></div>
                        <div><label class="block text-[13px] font-bold text-gray-700 mb-1">Password</label><input type="password" name="password" class="w-full border rounded-lg p-2 text-sm" required></div>
                    </div>
                    <div class="pt-2">
                        <label class="block text-[13px] font-bold text-gray-700 mb-2">Pilih Peran Awal (Wajib minimal 1)</label>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                            @foreach(['Admin', 'Guru', 'Kesiswaan', 'Sekretaris', 'Bendahara', 'Siswa'] as $prn)
                                <label class="flex items-center gap-2 p-2.5 border border-gray-200 rounded-xl cursor-pointer hover:bg-indigo-50 transition">
                                    <input type="checkbox" name="roles[]" value="{{ $prn }}" class="w-4 h-4 text-indigo-600 rounded border-gray-300">
                                    <span class="text-[13px] font-bold text-gray-700">{{ $prn }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="px-6 py-4 bg-gray-50 flex flex-col sm:flex-row-reverse gap-2 border-t rounded-b-2xl">
                    <button type="submit" class="w-full sm:w-auto px-6 py-2.5 bg-indigo-600 text-white rounded-xl font-bold hover:bg-indigo-700 transition">Simpan Pengguna</button>
                    <button type="button" onclick="closeModal('modal-tambah')" class="w-full sm:w-auto px-6 py-2.5 border border-gray-300 bg-white rounded-xl font-bold text-gray-700 hover:bg-gray-50 transition">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function openModal(id) {
        const modal = document.getElementById(id);
        modal.classList.remove('hidden');
        setTimeout(() => modal.classList.remove('opacity-0'), 10);
    }
    function closeModal(id) {
        const modal = document.getElementById(id);
        modal.classList.add('opacity-0');
        setTimeout(() => modal.classList.add('hidden'), 300);
    }

    // 🌟 SCRIPT UNTUK CHECKBOX CETAK KARTU
    function toggleAllUsers(source) {
        let checkboxes = document.querySelectorAll('.user-checkbox');
        for(let i = 0; i < checkboxes.length; i++) {
            checkboxes[i].checked = source.checked;
        }
    }

    function cetakTerpilih() {
        let selected = [];
        let checkboxes = document.querySelectorAll('.user-checkbox:checked');
        
        checkboxes.forEach((cb) => {
            selected.push(cb.value);
        });

        if(selected.length === 0) {
            alert('Pilih minimal satu akun pengguna untuk dicetak!');
            return;
        }

        // Buka halaman cetak dengan parameter ID
        let url = '/users/cetak-kartu?ids=' + selected.join(',');
        window.open(url, '_blank');
    }
</script>
@endsection