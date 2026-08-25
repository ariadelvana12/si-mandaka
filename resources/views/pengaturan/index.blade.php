@extends('layouts.app')

@section('title', 'Pengaturan & Pembaruan Sistem')

@section('content')
<style>
    .card-settings { background: #fff; border: 1px solid #e5e7eb; border-radius: 1rem; padding: 1.5rem; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); }
</style>

    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Pengaturan Sistem</h1>
            <p class="text-sm text-gray-500 font-medium mt-1">Kelola preferensi akun dan pembaruan aplikasi Si-Mandaka.</p>
        </div>
    </div>

    @php
        // 🌟 DETEKSI PERAN (ROLE)
        $userRoles = auth()->check() && is_array(auth()->user()->role) ? auth()->user()->role : [];
        $isAdminOrGuru = in_array('Admin', $userRoles) || in_array('Guru', $userRoles);
        $isSekretaris = in_array('Sekretaris', $userRoles);
        $isSiswa = in_array('Siswa', $userRoles);

        $roleName = $isAdminOrGuru ? "Admin / Guru" : ($isSekretaris ? "Sekretaris Kelas" : "Siswa");

        // 🌟 TARIK DATA CHANGELOG DARI INPUT JSON MANUAL
        $changelogFile = storage_path('app/changelog.json');
        $allChangelogs = file_exists($changelogFile) ? json_decode(file_get_contents($changelogFile), true) : [];

        // 🌟 FILTER DATA SESUAI ROLE LOGIN
        $activeChangelogs = array_filter($allChangelogs, function($log) use ($isAdminOrGuru, $isSekretaris, $isSiswa) {
            if ($log['role'] === 'Semua') return true;
            if ($isAdminOrGuru && in_array($log['role'], ['Admin', 'Guru'])) return true;
            if ($isSekretaris && $log['role'] === 'Sekretaris') return true;
            if ($isSiswa && $log['role'] === 'Siswa') return true;
            return false;
        });

        // Cek Status Pop-up saat ini
        $popupActive = false;
        if(file_exists(storage_path('app/popup_dashboard.json'))) {
            $popupActive = json_decode(file_get_contents(storage_path('app/popup_dashboard.json')), true)['is_active'] ?? false;
        }
    @endphp

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        
        <!-- PANEL KIRI (Info Akun & Menu Navigasi) -->
        <div class="lg:col-span-1 space-y-6">
            
            <!-- Info Akun -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="p-6 flex items-center gap-4">
                    <div class="w-16 h-16 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center font-black text-2xl border-2 border-white shadow-md">
                        {{ substr(auth()->user()->name ?? 'U', 0, 1) }}
                    </div>
                    <div>
                        <h2 class="font-bold text-gray-900 text-lg">{{ auth()->user()->name ?? 'Nama Pengguna' }}</h2>
                        <span class="inline-block mt-1 px-2.5 py-1 bg-gray-100 text-gray-600 text-[11px] font-bold uppercase tracking-wider rounded-md border border-gray-200">
                            Akses: {{ $roleName }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- List Menu Personal -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden p-2">
                <button onclick="openModal('modal-profil')" class="w-full text-left flex items-center gap-3 px-4 py-3 text-sm font-semibold text-gray-700 hover:bg-gray-50 hover:text-indigo-600 rounded-xl transition">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    Profil Saya
                </button>
                <button onclick="openModal('modal-password')" class="w-full text-left flex items-center gap-3 px-4 py-3 text-sm font-semibold text-gray-700 hover:bg-gray-50 hover:text-indigo-600 rounded-xl transition">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    Ubah Password
                </button>
                <button class="w-full text-left flex items-center gap-3 px-4 py-3 text-sm font-bold text-indigo-700 bg-indigo-50 border border-indigo-100 rounded-xl transition">
                    <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Changelog Sistem
                </button>
            </div>
        </div>

        <!-- PANEL KANAN (Isi Changelog Timeline) -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden h-full">
                <div class="p-5 sm:p-6 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white flex flex-col sm:flex-row justify-between sm:items-start gap-4">
                    <div>
                        <h2 class="text-lg font-extrabold text-gray-900 flex items-center gap-2">
                            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                            Pembaruan Sistem (Changelog)
                        </h2>
                        <p class="text-[13px] text-gray-500 mt-1">Versi sistem terbaru yang dirancang khusus untuk akses <strong class="text-gray-700">{{ $roleName }}</strong>.</p>
                    </div>
                    
                    <!-- 🌟 KUMPULAN TOMBOL HANYA UNTUK ADMIN -->
                    @if($isAdminOrGuru)
                    <div class="flex flex-col sm:flex-row gap-2 w-full sm:w-auto">
                        <!-- Tombol Matikan Popup -->
                        @if($popupActive)
                        <form action="/pengaturan/popup/off" method="POST" onsubmit="return confirm('Matikan Pop-up di Dashboard?');" class="w-full sm:w-auto">
                            @csrf
                            <button type="submit" class="w-full sm:w-auto bg-red-50 hover:bg-red-100 text-red-600 border border-red-200 font-bold py-2.5 px-4 rounded-xl text-sm transition flex items-center justify-center gap-2 shadow-sm">
                                Matikan Pop-up
                            </button>
                        </form>
                        @endif
                        <!-- Tombol Tambah Catatan -->
                        <button onclick="openModal('modal-changelog')" class="w-full sm:w-auto bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-4 rounded-xl text-sm transition flex items-center justify-center gap-2 shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            Tambah Catatan
                        </button>
                    </div>
                    @endif
                </div>

                <div class="p-5 sm:p-8">
                    <!-- Garis Timeline Vertical -->
                    <div class="space-y-8 border-l-2 border-dashed border-gray-200 ml-3 sm:ml-4 pl-6 sm:pl-8 py-2">
                        
                        @forelse($activeChangelogs as $index => $log)
                            <div class="relative group">
                                <div class="absolute -left-[35px] sm:-left-[43px] top-0 sm:top-1 w-5 h-5 rounded-full border-4 border-white shadow-sm transition-transform group-hover:scale-125 {{ $index === 0 ? 'bg-indigo-600' : 'bg-gray-300' }}"></div>
                                
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 sm:gap-4 mb-3 relative">
                                    <h3 class="text-base font-extrabold text-gray-900 flex items-center gap-2 pr-8 sm:pr-0">
                                        Versi {{ $log['versi'] }}
                                        @if($index === 0)
                                            <span class="px-2 py-0.5 bg-indigo-100 text-indigo-700 text-[10px] uppercase font-black tracking-widest rounded-md">Terbaru</span>
                                        @endif
                                    </h3>
                                    
                                    <div class="flex items-center gap-3">
                                        <span class="text-xs font-bold text-gray-400 flex items-center gap-1.5">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            {{ $log['tanggal'] }}
                                        </span>

                                        <!-- 🌟 TOMBOL HAPUS HANYA UNTUK ADMIN -->
                                        @if($isAdminOrGuru)
                                        <form action="/pengaturan/changelog/{{ $log['id'] }}" method="POST" class="absolute right-0 top-0 sm:relative" onsubmit="return confirm('Yakin ingin menghapus catatan rilis ini?');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="p-1 text-red-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition" title="Hapus Riwayat">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                        @endif
                                    </div>
                                </div>
                                
                                <div class="bg-gray-50 border border-gray-100 rounded-xl p-4 sm:p-5">
                                    <ul class="space-y-2.5">
                                        @foreach($log['fitur'] as $fitur)
                                            <li class="flex items-start gap-3 text-[13px] sm:text-sm text-gray-600 font-medium">
                                                <svg class="w-4 h-4 text-green-500 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                                {{ $fitur }}
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-6">
                                <svg class="mx-auto h-12 w-12 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                <p class="text-sm text-gray-500 font-medium italic">Belum ada catatan pembaruan sistem yang tersedia.</p>
                            </div>
                        @endforelse

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 🌟 BAGIAN INI HANYA BISA DILIHAT OLEH ADMIN / GURU -->
    @if($isAdminOrGuru)
    <div class="space-y-6">
        
        <div class="mb-2 mt-8 border-b border-gray-200 pb-2">
            <h2 class="text-xl font-bold text-gray-900">Manajemen Database & Core System</h2>
            <p class="text-sm text-gray-500 font-medium mt-1">Area berbahaya. Hanya diperuntukkan untuk Administrator.</p>
        </div>

        <!-- BACKUP & RESTORE -->
        <div class="card-settings grid grid-cols-1 sm:grid-cols-2 gap-6 relative overflow-hidden">
            <div class="absolute top-0 right-0 bg-indigo-500 text-white text-[10px] font-bold px-3 py-1 rounded-bl-lg">
                v1.0.0 (Stable)
            </div>

            <!-- Backup -->
            <div>
                <h3 class="text-lg font-bold text-gray-800 mb-2 flex items-center gap-2">
                    <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    Backup Database
                </h3>
                <p class="text-[12px] text-gray-500 mb-4">Unduh salinan seluruh data aplikasi (SQL) untuk keamanan.</p>
                <form action="/pengaturan/backup" method="POST">
                    @csrf
                    <button type="submit" class="w-full bg-green-50 text-green-700 border border-green-200 hover:bg-green-100 font-bold py-2.5 px-4 rounded-xl text-sm transition flex justify-center items-center gap-2">
                        Buat & Unduh Backup
                    </button>
                </form>
            </div>
            
            <!-- Restore -->
            <div class="border-t sm:border-t-0 sm:border-l border-gray-100 pt-4 sm:pt-0 sm:pl-6">
                <h3 class="text-lg font-bold text-gray-800 mb-2 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                    Restore Data
                </h3>
                <p class="text-[12px] text-gray-500 mb-4">Pulihkan sistem dari file backup (.sql) yang pernah dibuat.</p>
                <button onclick="openModal('modal-restore')" class="w-full bg-blue-50 text-blue-700 border border-blue-200 hover:bg-blue-100 font-bold py-2.5 px-4 rounded-xl text-sm transition flex justify-center items-center gap-2">
                    Pilih File Restore
                </button>
            </div>
        </div>

        <!-- UPDATE PATCH & RESET -->
        <div class="card-settings grid grid-cols-1 sm:grid-cols-2 gap-6">
            <!-- Update Patch -->
            <div>
                <h3 class="text-lg font-bold text-gray-800 mb-2 flex items-center gap-2">
                    <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    Update Patch
                </h3>
                <p class="text-[12px] text-gray-500 mb-4">Instal pembaruan fitur (.zip) tanpa menghapus data yang ada.</p>
                <button onclick="openModal('modal-patch')" class="w-full bg-amber-50 text-amber-700 border border-amber-200 hover:bg-amber-100 font-bold py-2.5 px-4 rounded-xl text-sm transition flex justify-center items-center gap-2">
                    Upload & Instal Patch
                </button>
            </div>

            <!-- Reset Data (Danger Zone) -->
            <div class="border-t sm:border-t-0 sm:border-l border-gray-100 pt-4 sm:pt-0 sm:pl-6 relative">
                <div class="absolute inset-0 bg-red-50/50 rounded-xl sm:rounded-none sm:rounded-r-xl -m-6 sm:m-0 pointer-events-none border border-red-100 sm:border-0"></div>
                <div class="relative z-10">
                    <h3 class="text-lg font-bold text-red-700 mb-2 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        Factory Reset
                    </h3>
                    <p class="text-[12px] text-red-500 mb-4 font-medium">Hapus SELURUH data Siswa, Kelas, Absen, dan Alumni secara permanen.</p>
                    <button onclick="openModal('modal-reset')" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-2.5 px-4 rounded-xl text-sm transition shadow-sm">
                        Reset Data Sistem
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif
    <!-- 🌟 SELESAI BLOK PROTEKSI ADMIN -->

    <!-- ==================== MODALS UMUM (PROFIL & PASSWORD) ==================== -->
    <div id="modal-profil" class="fixed inset-0 z-[100] hidden opacity-0 transition-opacity duration-300">
        <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" onclick="closeModal('modal-profil')"></div>
        <div class="flex items-center justify-center min-h-screen px-4 text-center">
            <div class="relative bg-white rounded-2xl text-left shadow-xl w-full max-w-md transform scale-transition">
                <div class="px-6 py-5 border-b border-gray-100">
                    <h3 class="text-lg font-bold text-gray-900">Edit Profil Saya</h3>
                </div>
                <form action="/pengaturan/simpan-profil" method="POST">
                    @csrf
                    <div class="p-6 space-y-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Tampilan</label>
                            <input type="text" name="name" value="{{ auth()->user()->name }}" class="w-full px-4 py-2 border border-gray-300 rounded-xl outline-none focus:border-indigo-500 transition" required>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Email / Username Akun</label>
                            <input type="text" name="email" value="{{ auth()->user()->email }}" class="w-full px-4 py-2 border border-gray-300 rounded-xl outline-none focus:border-indigo-500 bg-gray-50 transition" {{ $isAdminOrGuru ? '' : 'readonly' }} required>
                            @if(!$isAdminOrGuru)
                                <p class="text-[11px] text-gray-400 mt-1">Hubungi Admin jika ingin mengubah Email.</p>
                            @endif
                        </div>
                    </div>
                    <div class="px-6 py-4 bg-gray-50 flex justify-end gap-2 border-t border-gray-100 rounded-b-2xl">
                        <button type="button" onclick="closeModal('modal-profil')" class="px-4 py-2.5 border border-gray-300 bg-white rounded-xl font-bold text-gray-600 hover:bg-gray-50 transition">Batal</button>
                        <button type="submit" class="px-4 py-2.5 bg-indigo-600 text-white rounded-xl font-bold hover:bg-indigo-700 transition shadow-sm">Simpan Profil</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div id="modal-password" class="fixed inset-0 z-[100] hidden opacity-0 transition-opacity duration-300">
        <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" onclick="closeModal('modal-password')"></div>
        <div class="flex items-center justify-center min-h-screen px-4 text-center">
            <div class="relative bg-white rounded-2xl text-left shadow-xl w-full max-w-md transform scale-transition">
                <div class="px-6 py-5 border-b border-gray-100">
                    <h3 class="text-lg font-bold text-gray-900">Ubah Password</h3>
                </div>
                <form action="/pengaturan/ubah-password" method="POST">
                    @csrf
                    <div class="p-6 space-y-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Password Lama</label>
                            <input type="password" name="password_lama" class="w-full px-4 py-2 border border-gray-300 rounded-xl outline-none focus:border-indigo-500 transition" required>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Password Baru</label>
                            <input type="password" name="password_baru" minlength="6" class="w-full px-4 py-2 border border-gray-300 rounded-xl outline-none focus:border-indigo-500 transition" required>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Konfirmasi Password</label>
                            <input type="password" name="password_baru_confirmation" minlength="6" class="w-full px-4 py-2 border border-gray-300 rounded-xl outline-none focus:border-indigo-500 transition" required>
                        </div>
                    </div>
                    <div class="px-6 py-4 bg-gray-50 flex justify-end gap-2 border-t border-gray-100 rounded-b-2xl">
                        <button type="button" onclick="closeModal('modal-password')" class="px-4 py-2.5 border border-gray-300 bg-white rounded-xl font-bold text-gray-600 hover:bg-gray-50 transition">Batal</button>
                        <button type="submit" class="px-4 py-2.5 bg-indigo-600 text-white rounded-xl font-bold hover:bg-indigo-700 transition shadow-sm">Ubah Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- 🌟 MODAL FORM TAMBAH CHANGELOG (HANYA ADMIN) -->
    @if($isAdminOrGuru)
    <div id="modal-changelog" class="fixed inset-0 z-[100] hidden opacity-0 transition-opacity duration-300">
        <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" onclick="closeModal('modal-changelog')"></div>
        <div class="flex items-center justify-center min-h-screen px-4 text-center">
            <div class="relative bg-white rounded-2xl text-left shadow-xl w-full max-w-lg transform scale-transition">
                <div class="px-6 py-5 border-b border-gray-100">
                    <h3 class="text-lg font-bold text-gray-900">Tambah Catatan Pembaruan</h3>
                </div>
                <form action="/pengaturan/changelog" method="POST">
                    @csrf
                    <div class="p-6 space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Versi Rilis</label>
                                <input type="text" name="versi" placeholder="Cth: v1.3.0" class="w-full px-4 py-2 border border-gray-300 rounded-xl outline-none focus:border-indigo-500 transition" required>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Tanggal</label>
                                <input type="text" name="tanggal" value="{{ date('d F Y') }}" class="w-full px-4 py-2 border border-gray-300 rounded-xl outline-none focus:border-indigo-500 transition" required>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Tampilkan Untuk (Role Target)</label>
                            <select name="role" class="w-full px-4 py-2 border border-gray-300 rounded-xl outline-none focus:border-indigo-500 transition" required>
                                <option value="Semua">Semua Pengguna</option>
                                <option value="Admin">Hanya Admin / Guru</option>
                                <option value="Sekretaris">Hanya Sekretaris</option>
                                <option value="Siswa">Hanya Siswa</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Daftar Fitur (Pisahkan dengan Enter)</label>
                            <textarea name="fitur" rows="4" placeholder="Fitur A&#10;Fitur B..." class="w-full px-4 py-2 border border-gray-300 rounded-xl outline-none focus:border-indigo-500 transition custom-scrollbar" required></textarea>
                        </div>
                        
                        <!-- 🌟 OPSI POP-UP -->
                        <div class="pt-4 border-t border-gray-100 mt-2">
                            <div class="flex items-center gap-3 mb-3 bg-indigo-50 p-3 rounded-xl border border-indigo-100">
                                <input type="checkbox" name="is_popup" id="is_popup" class="w-5 h-5 text-indigo-600 rounded border-gray-300 focus:ring-indigo-500 cursor-pointer" onchange="document.getElementById('durasi_popup').classList.toggle('hidden')">
                                <label for="is_popup" class="font-bold text-indigo-900 cursor-pointer text-[13px]">Jadikan Pop-up Otomatis di Layar Dashboard</label>
                            </div>
                            <div id="durasi_popup" class="hidden">
                                <label class="block text-[13px] font-semibold text-gray-700 mb-1">Durasi Pop-up Muncul (Detik)</label>
                                <input type="number" name="durasi" value="5" class="w-full px-4 py-2 border border-gray-300 rounded-xl outline-none focus:border-indigo-500 transition">
                            </div>
                        </div>
                    </div>
                    <div class="px-6 py-4 bg-gray-50 flex justify-end gap-2 border-t border-gray-100 rounded-b-2xl">
                        <button type="button" onclick="closeModal('modal-changelog')" class="px-4 py-2.5 border border-gray-300 bg-white rounded-xl font-bold text-gray-600 hover:bg-gray-50 transition">Batal</button>
                        <button type="submit" class="px-4 py-2.5 bg-indigo-600 text-white rounded-xl font-bold hover:bg-indigo-700 transition shadow-sm">Publikasikan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL DATABASE (BACKUP, RESTORE, PATCH, RESET) TETAP ADA DI BAWAH SINI SEPERTI BIASA -->
    <div id="modal-restore" class="fixed inset-0 z-50 hidden opacity-0 transition-opacity duration-300">
        <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" onclick="closeModal('modal-restore')"></div>
        <div class="flex items-center justify-center min-h-screen px-4 text-center">
            <div class="relative bg-white rounded-2xl text-left shadow-xl w-full max-w-md transform scale-transition">
                <div class="px-6 py-5 border-b border-gray-100">
                    <h3 class="text-lg font-bold text-gray-900">Upload File Restore</h3>
                </div>
                <form action="/pengaturan/restore" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="p-6">
                        <input type="file" name="file_sql" accept=".sql" class="w-full text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer border rounded-lg p-2" required>
                    </div>
                    <div class="px-6 py-4 bg-gray-50 flex justify-end gap-2 border-t border-gray-100">
                        <button type="button" onclick="closeModal('modal-restore')" class="px-4 py-2 border rounded-lg font-bold text-gray-600 hover:bg-gray-100 transition">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg font-bold hover:bg-blue-700 transition">Mulai Restore</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div id="modal-patch" class="fixed inset-0 z-50 hidden opacity-0 transition-opacity duration-300">
        <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" onclick="closeModal('modal-patch')"></div>
        <div class="flex items-center justify-center min-h-screen px-4 text-center">
            <div class="relative bg-white rounded-2xl text-left shadow-xl w-full max-w-md transform scale-transition">
                <div class="px-6 py-5 border-b border-gray-100">
                    <h3 class="text-lg font-bold text-gray-900">Update Patch Sistem</h3>
                    <p class="text-xs text-amber-600 mt-1">Hanya unggah file berektensi .zip resmi.</p>
                </div>
                <form action="/pengaturan/update-patch" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="p-6">
                        <input type="file" name="file_patch" accept=".zip" class="w-full text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100 cursor-pointer border rounded-lg p-2" required>
                    </div>
                    <div class="px-6 py-4 bg-gray-50 flex justify-end gap-2 border-t border-gray-100">
                        <button type="button" onclick="closeModal('modal-patch')" class="px-4 py-2 border rounded-lg font-bold text-gray-600 hover:bg-gray-100 transition">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-amber-500 text-white rounded-lg font-bold hover:bg-amber-600 transition">Ekstrak & Instal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div id="modal-reset" class="fixed inset-0 z-50 hidden opacity-0 transition-opacity duration-300">
        <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" onclick="closeModal('modal-reset')"></div>
        <div class="flex items-center justify-center min-h-screen px-4 text-center">
            <div class="relative bg-white rounded-2xl text-left shadow-xl w-full max-w-md transform scale-transition">
                <div class="px-6 py-6 text-center">
                    <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-red-100 mb-4 border-4 border-white shadow-sm">
                        <svg class="h-8 w-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900">Yakin ingin Reset Total?</h3>
                    <p class="text-sm text-gray-500 mt-2">Semua data tabel akan dikosongkan. Sistem akan kembali seperti saat pertama kali diinstal. <strong>Tindakan ini tidak bisa dibatalkan!</strong></p>
                </div>
                <form action="/pengaturan/reset" method="POST">
                    @csrf
                    <div class="px-6 py-4 bg-gray-50 flex flex-col sm:flex-row-reverse gap-2 border-t border-gray-100 rounded-b-2xl">
                        <button type="submit" class="w-full sm:w-auto px-6 py-2.5 bg-red-600 text-white rounded-xl font-bold hover:bg-red-700 transition">Ya, Hapus Semua Data</button>
                        <button type="button" onclick="closeModal('modal-reset')" class="w-full sm:w-auto px-6 py-2.5 border border-gray-300 bg-white rounded-xl font-bold text-gray-700 hover:bg-gray-50 transition">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif

    <!-- ==================== TOAST NOTIFICATION ==================== -->
    @if(session('success'))
        <div id="toast-success" class="fixed top-4 right-4 sm:top-6 sm:right-6 z-[100] flex items-center w-full max-w-sm p-4 bg-white rounded-2xl shadow-xl border border-gray-100 transform transition-all duration-500 translate-x-[150%] opacity-0">
            <div class="inline-flex items-center justify-center flex-shrink-0 w-10 h-10 text-green-700 bg-green-100 rounded-xl border border-green-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
            </div>
            <div class="ml-3 mr-2 flex-1">
                <h4 class="text-sm font-extrabold text-gray-900">Berhasil!</h4>
                <p class="text-[13px] font-medium text-gray-500">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    @if(session('error') || $errors->any())
        <div id="toast-error" class="fixed top-4 right-4 sm:top-6 sm:right-6 z-[100] flex items-center w-full max-w-sm p-4 bg-white rounded-2xl shadow-xl border border-gray-100 transform transition-all duration-500 translate-x-[150%] opacity-0">
            <div class="inline-flex items-center justify-center flex-shrink-0 w-10 h-10 text-red-600 bg-red-100 rounded-xl border border-red-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div class="ml-3 mr-2 flex-1">
                <h4 class="text-sm font-extrabold text-gray-900">Oops!</h4>
                <p class="text-[13px] font-medium text-gray-500">{{ session('error') ?? $errors->first() }}</p>
            </div>
        </div>
    @endif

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

    document.addEventListener('DOMContentLoaded', function() {
        const toastSuccess = document.getElementById('toast-success');
        const toastError = document.getElementById('toast-error');
        
        if (toastSuccess) {
            setTimeout(() => { toastSuccess.classList.remove('translate-x-[150%]', 'opacity-0'); }, 100);
            setTimeout(() => { toastSuccess.classList.add('translate-x-[150%]', 'opacity-0'); }, 4000); 
        }
        if (toastError) {
            setTimeout(() => { toastError.classList.remove('translate-x-[150%]', 'opacity-0'); }, 100);
            setTimeout(() => { toastError.classList.add('translate-x-[150%]', 'opacity-0'); }, 5000);
        }
    });
</script>
@endsection