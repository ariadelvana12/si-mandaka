@extends('layouts.app')

@section('title', 'Mapping Kelas')

@section('content')
    <!-- HEADER SECTION -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-sm font-medium text-gray-500 mb-1">
                <a href="/kelas" class="hover:text-maarif-600 transition">Data Kelas</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                <span class="text-gray-900">Mapping Siswa</span>
            </div>
            <h1 class="text-2xl font-bold text-gray-900">Kelas {{ $kelas->nama_kelas }}</h1>
            <p class="text-sm text-gray-500 font-medium mt-1">Total: {{ $siswaDiKelas->count() }} Siswa di kelas ini.</p>
        </div>
        
        <!-- KUMPULAN TOMBOL AKSI -->
        <div class="flex flex-col sm:flex-row items-center gap-2 w-full sm:w-auto">
            <!-- Tombol Undo Terakhir -->
            <form action="/kelas/{{ $kelas->id }}/mapping/undo" method="POST" class="w-full sm:w-auto" onsubmit="return confirm('Batalkan siswa yang terakhir kali dimasukkan ke kelas ini?');">
                @csrf
                <button type="submit" class="w-full sm:w-auto justify-center bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 font-bold py-2.5 px-4 rounded-xl shadow-sm transition flex items-center gap-2 text-sm">
                    <svg class="w-4 h-4 shrink-0 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"></path></svg>
                    <span>Undo Terakhir</span>
                </button>
            </form>

            <a href="/kelas" class="w-full sm:w-auto justify-center bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 font-bold py-2.5 px-5 rounded-xl shadow-sm transition flex items-center gap-2 text-sm">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                <span>Kembali</span>
            </a>
        </div>
    </div>

    <!-- DUAL PANEL LAYOUT -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- PANEL KIRI: DAFTAR SISWA BELUM PUNYA KELAS -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden flex flex-col h-[600px]">
            <div class="p-4 sm:px-6 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center shrink-0">
                <div class="flex items-center gap-2">
                    <h3 class="font-bold text-gray-900">Siswa Tersedia</h3>
                    <span class="bg-gray-200 text-gray-700 text-xs font-bold px-2 py-1 rounded-md">{{ $siswaTersedia->count() }} Data</span>
                </div>
                
                <!-- 🌟 TOMBOL SELECT ALL DITAMBAHKAN DI SINI -->
                @if($siswaTersedia->count() > 0)
                <label class="inline-flex items-center cursor-pointer group">
                    <input type="checkbox" id="check-all" class="rounded border-gray-300 text-maarif-600 focus:ring-maarif-600 w-4 h-4 cursor-pointer" onchange="toggleCheckboxes(this)">
                    <span class="ml-2 text-[13px] text-gray-600 font-bold group-hover:text-maarif-600 transition">Pilih Semua</span>
                </label>
                @endif
            </div>
            
            <form action="/kelas/{{ $kelas->id }}/mapping" method="POST" class="flex flex-col h-full overflow-hidden">
                @csrf
                <div class="flex-1 overflow-y-auto custom-scrollbar p-2">
                    @forelse($siswaTersedia as $siswa)
                        <label class="flex items-center gap-3 p-3 hover:bg-maarif-50/50 rounded-xl cursor-pointer transition group border border-transparent hover:border-maarif-100">
                            <!-- 🌟 Class siswa-checkbox-kelas ditambahkan di sini, dan name diubah ke siswa_id[] -->
                            <input type="checkbox" name="siswa_id[]" value="{{ $siswa->id }}" class="siswa-checkbox-kelas w-5 h-5 text-maarif-600 border-gray-300 rounded focus:ring-maarif-600 transition cursor-pointer">
                            <div>
                                <p class="text-sm font-bold text-gray-900 group-hover:text-maarif-700 transition">{{ $siswa->nama_lengkap }}</p>
                                <p class="text-[12px] text-gray-500 font-medium">NIS: {{ $siswa->nis }} &bull; {{ $siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</p>
                            </div>
                        </label>
                    @empty
                        <div class="flex flex-col items-center justify-center h-full text-gray-400 py-10">
                            <svg class="w-12 h-12 mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <p class="text-sm font-medium">Semua siswa sudah masuk ke dalam kelas.</p>
                        </div>
                    @endforelse
                </div>
                
                @if($siswaTersedia->count() > 0)
                    <div class="p-4 sm:px-6 border-t border-gray-100 bg-white shrink-0">
                        <button type="submit" class="w-full flex items-center justify-center gap-2 bg-maarif-600 hover:bg-maarif-700 text-white font-bold py-2.5 px-5 rounded-xl shadow-sm transition text-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            Pindahkan ke Kelas Ini
                        </button>
                    </div>
                @endif
            </form>
        </div>

        <!-- PANEL KANAN: SISWA DI DALAM KELAS INI -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden flex flex-col h-[600px]">
            <div class="p-4 sm:px-6 border-b border-gray-100 bg-green-50/50 flex justify-between items-center shrink-0">
                <h3 class="font-bold text-green-900">Siswa di Kelas {{ $kelas->nama_kelas }}</h3>
                <span class="bg-green-200 text-green-800 text-xs font-bold px-2 py-1 rounded-md">{{ $siswaDiKelas->count() }} Data</span>
            </div>
            
            <div class="flex-1 overflow-y-auto custom-scrollbar p-2">
                @forelse($siswaDiKelas as $siswa)
                    <div class="flex items-center justify-between p-3 hover:bg-gray-50 rounded-xl transition border border-transparent hover:border-gray-100">
                        <div>
                            <p class="text-sm font-bold text-gray-900">{{ $siswa->nama_lengkap }}</p>
                            <p class="text-[12px] text-gray-500 font-medium">NIS: {{ $siswa->nis }} &bull; {{ $siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</p>
                        </div>
                        <form action="/kelas/{{ $kelas->id }}/mapping/remove/{{ $siswa->id }}" method="POST">
                            @csrf
                            <button type="submit" class="p-2 text-red-500 hover:text-white hover:bg-red-500 bg-red-50 rounded-lg transition" title="Keluarkan dari kelas">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>
                        </form>
                    </div>
                @empty
                    <div class="flex flex-col items-center justify-center h-full text-gray-400 py-10">
                        <svg class="w-12 h-12 mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                        <p class="text-sm font-medium">Belum ada siswa di kelas ini.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- ==================== TOAST NOTIFICATION ==================== -->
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

    <!-- 🌟 JAVASCRIPT UNTUK SELECT ALL -->
    <script>
        // Fungsi Select All
        function toggleCheckboxes(source) {
            let checkboxes = document.querySelectorAll('.siswa-checkbox-kelas');
            for(let i=0; i<checkboxes.length; i++) {
                checkboxes[i].checked = source.checked;
            }
        }

        // Script Bawaan Toast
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