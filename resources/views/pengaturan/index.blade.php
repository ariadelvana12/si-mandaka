@extends('layouts.app')

@section('title', 'Pengaturan Sistem')

@section('content')
<style>
    .card-settings { background: #fff; border: 1px solid #e5e7eb; border-radius: 1rem; padding: 1.5rem; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); }
</style>

<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Pengaturan Sistem</h1>
    <p class="text-sm text-gray-500 font-medium mt-1">Manajemen database, pemulihan data, dan pembaruan patch sistem.</p>
</div>

<!-- KONTENER UTAMA -->
<div class="space-y-6 max-w-5xl">
    
    <!-- BACKUP & RESTORE -->
    <div class="card-settings grid grid-cols-1 sm:grid-cols-2 gap-6 relative overflow-hidden">
        <!-- Badge Versi -->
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

<!-- ==================== MODALS ==================== -->

<!-- Modal Restore -->
<div id="modal-restore" class="fixed inset-0 z-50 hidden opacity-0 transition-opacity duration-300">
    <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" onclick="closeModal('modal-restore')"></div>
    <div class="flex items-center justify-center min-h-screen px-4 text-center">
        <div class="relative bg-white rounded-2xl text-left shadow-xl w-full max-w-md transform scale-transition">
            <div class="px-6 py-5 border-b">
                <h3 class="text-lg font-bold text-gray-900">Upload File Restore</h3>
            </div>
            <form action="/pengaturan/restore" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="p-6">
                    <input type="file" name="file_sql" accept=".sql" class="w-full text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer border rounded-lg p-2" required>
                </div>
                <div class="px-6 py-4 bg-gray-50 flex justify-end gap-2 border-t">
                    <button type="button" onclick="closeModal('modal-restore')" class="px-4 py-2 border rounded-lg font-bold text-gray-600 hover:bg-gray-100">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg font-bold hover:bg-blue-700">Mulai Restore</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Update Patch -->
<div id="modal-patch" class="fixed inset-0 z-50 hidden opacity-0 transition-opacity duration-300">
    <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" onclick="closeModal('modal-patch')"></div>
    <div class="flex items-center justify-center min-h-screen px-4 text-center">
        <div class="relative bg-white rounded-2xl text-left shadow-xl w-full max-w-md transform scale-transition">
            <div class="px-6 py-5 border-b">
                <h3 class="text-lg font-bold text-gray-900">Update Patch Sistem</h3>
                <p class="text-xs text-amber-600 mt-1">Hanya unggah file berektensi .zip resmi.</p>
            </div>
            <form action="/pengaturan/update-patch" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="p-6">
                    <input type="file" name="file_patch" accept=".zip" class="w-full text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100 cursor-pointer border rounded-lg p-2" required>
                </div>
                <div class="px-6 py-4 bg-gray-50 flex justify-end gap-2 border-t">
                    <button type="button" onclick="closeModal('modal-patch')" class="px-4 py-2 border rounded-lg font-bold text-gray-600 hover:bg-gray-100">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-amber-500 text-white rounded-lg font-bold hover:bg-amber-600">Ekstrak & Instal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Reset Warning -->
<div id="modal-reset" class="fixed inset-0 z-50 hidden opacity-0 transition-opacity duration-300">
    <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" onclick="closeModal('modal-reset')"></div>
    <div class="flex items-center justify-center min-h-screen px-4 text-center">
        <div class="relative bg-white rounded-2xl text-left shadow-xl w-full max-w-md transform scale-transition">
            <div class="px-6 py-6 text-center">
                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-red-100 mb-4">
                    <svg class="h-8 w-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900">Yakin ingin Reset Total?</h3>
                <p class="text-sm text-gray-500 mt-2">Semua data tabel akan dikosongkan. Sistem akan kembali seperti saat pertama kali diinstal. <strong>Tindakan ini tidak bisa dibatalkan!</strong></p>
            </div>
            <form action="/pengaturan/reset" method="POST">
                @csrf
                <div class="px-6 py-4 bg-gray-50 flex flex-col sm:flex-row-reverse gap-2 border-t">
                    <button type="submit" class="w-full sm:w-auto px-6 py-2.5 bg-red-600 text-white rounded-xl font-bold hover:bg-red-700">Ya, Hapus Semua Data</button>
                    <button type="button" onclick="closeModal('modal-reset')" class="w-full sm:w-auto px-6 py-2.5 border rounded-xl font-bold text-gray-700 hover:bg-gray-100">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ==================== TOAST NOTIFICATION ==================== -->
@if(session('success'))
    <div id="toast-success" class="fixed top-4 right-4 sm:top-6 sm:right-6 z-[100] flex items-center w-full max-w-sm p-4 bg-white rounded-2xl shadow-xl border border-gray-100 transform transition-all duration-500 translate-x-[150%] opacity-0">
        <div class="inline-flex items-center justify-center flex-shrink-0 w-10 h-10 text-green-700 bg-green-100 rounded-xl">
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
        <div class="inline-flex items-center justify-center flex-shrink-0 w-10 h-10 text-red-600 bg-red-100 rounded-xl">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        </div>
        <div class="ml-3 mr-2 flex-1">
            <h4 class="text-sm font-extrabold text-gray-900">Oops!</h4>
            <p class="text-[13px] font-medium text-gray-500">{{ session('error') ?? $errors->first() }}</p>
        </div>
    </div>
@endif

<script>
    // Fungsi Modal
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

    // Fungsi Notifikasi Toast melayang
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