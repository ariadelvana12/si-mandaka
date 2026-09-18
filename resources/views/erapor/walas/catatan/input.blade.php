@extends('layouts.erapor')

@section('title', 'Input Catatan Wali Kelas')

@section('content')
    <style>
        /* Animasi Toast */
        .toast-muncul { animation: slideInRight 0.5s cubic-bezier(0.25, 0.8, 0.25, 1) forwards; }
        .toast-hilang { animation: slideOutRight 0.5s cubic-bezier(0.25, 0.8, 0.25, 1) forwards; }
        @keyframes slideInRight { 0% { transform: translateX(120%); opacity: 0; } 100% { transform: translateX(0); opacity: 1; } }
        @keyframes slideOutRight { 0% { transform: translateX(0); opacity: 1; } 100% { transform: translateX(120%); opacity: 0; } }
    </style>

    <!-- HEADER SECTION -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-sm font-medium text-gray-500 mb-1">
                <a href="{{ route('erapor.walas.catatan') }}" class="hover:text-blue-600 transition">Catatan Walas</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                <span class="text-gray-900">Data Kelas {{ $kelas->nama_kelas }}</span>
            </div>
            <h1 class="text-2xl font-bold text-gray-900">Data Catatan Wali Kelas</h1>
        </div>
        <a href="{{ route('erapor.walas.catatan') }}" class="w-full sm:w-auto justify-center bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 font-bold py-2.5 px-5 rounded-xl shadow-sm transition flex items-center gap-2 text-sm">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3" /></svg>
            <span>Kembali</span>
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden w-full">
        <!-- Info Kelas & Pencarian -->
        <div class="p-4 sm:px-6 border-b border-gray-100 bg-gray-50/50 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div class="text-sm">
                <table class="text-gray-700 font-medium">
                    <tr><td class="py-1 pr-4">Kelas</td><td class="font-bold text-gray-900">: {{ $kelas->nama_kelas }}</td></tr>
                    <tr><td class="py-1 pr-4">Wali Kelas</td><td class="font-bold text-gray-900">: {{ $user->nama_lengkap ?? $user->name }}</td></tr>
                    <tr><td class="py-1 pr-4">Tahun Pelajaran</td><td class="font-bold text-gray-900">: {{ date('Y') }}/{{ date('Y')+1 }} - Ganjil</td></tr>
                </table>
            </div>
            
            <div class="relative w-full md:w-64">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
                <input type="text" id="searchInput" placeholder="Cari siswa..." class="w-full pl-9 pr-4 py-2 bg-white border border-gray-300 rounded-lg text-sm focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none transition shadow-sm">
            </div>
        </div>

        <form action="{{ route('erapor.walas.catatan.simpan', $kelas->id) }}" method="POST">
            @csrf
            <div class="overflow-x-auto w-full custom-scrollbar">
                <table class="w-full text-left border-collapse min-w-max" id="siswaTable">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200 text-[13px] text-gray-500 uppercase tracking-wider">
                            <th class="py-4 px-4 sm:px-6 font-bold w-12 text-center">No</th>
                            <th class="py-4 px-4 sm:px-6 font-bold w-56">Nama</th>
                            <th class="py-4 px-4 sm:px-6 font-bold w-32 text-center">NIS</th>
                            <th class="py-4 px-4 sm:px-6 font-bold w-16 text-center">L/P</th>
                            <th class="py-4 px-4 sm:px-6 font-bold min-w-[300px]">Catatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @forelse($siswas as $index => $siswa)
                            <tr class="hover:bg-gray-50/30 transition siswa-row">
                                <td class="py-4 px-4 sm:px-6 text-center font-medium text-gray-500">{{ $index + 1 }}</td>
                                <td class="py-4 px-4 sm:px-6 font-bold text-gray-900 nama-siswa capitalize">{{ strtolower($siswa->nama_lengkap) }}</td>
                                <td class="py-4 px-4 sm:px-6 text-center font-semibold text-gray-600 nis-siswa">{{ $siswa->nis }}</td>
                                <td class="py-4 px-4 sm:px-6 text-center font-bold {{ ($siswa->jenis_kelamin == 'L' || $siswa->jenis_kelamin == 'Laki-laki') ? 'text-blue-600' : 'text-pink-600' }}">
                                    {{ substr($siswa->jenis_kelamin, 0, 1) }}
                                </td>
                                <td class="py-4 px-4 sm:px-6">
                                    <!-- Menggunakan kolom 'catatan_walas' (Sesuaikan jika nama kolom di DB beda) -->
                                    <textarea name="catatan[{{ $siswa->id }}]" rows="2" class="w-full px-3 py-2 bg-white border border-gray-300 rounded-lg text-sm text-gray-700 focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none transition resize-y shadow-sm placeholder-gray-400" placeholder="Tulis catatan untuk {{ $siswa->nama_panggilan ?? $siswa->nama_lengkap }}...">{{ $siswa->catatan_walas ?? '' }}</textarea>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-12 text-center text-gray-500 font-medium">Belum ada siswa terdaftar di kelas ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if(count($siswas) > 0)
                <div class="p-4 sm:px-6 border-t border-gray-100 bg-gray-50 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <!-- Checkbox Konfirmasi -->
                    <label class="flex items-center gap-2 cursor-pointer group">
                        <div class="relative flex items-center">
                            <input type="checkbox" id="checkKonfirmasi" class="peer sr-only">
                            <div class="w-5 h-5 border-2 border-gray-300 rounded bg-white peer-checked:bg-blue-600 peer-checked:border-blue-600 transition-all flex items-center justify-center">
                                <svg class="w-3.5 h-3.5 text-white opacity-0 peer-checked:opacity-100" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                        </div>
                        <span class="text-sm font-bold text-gray-700 group-hover:text-gray-900 select-none">Saya yakin sudah mengisi dengan benar</span>
                    </label>

                    <!-- Tombol Perbarui (Disabled by default) -->
                    <button type="submit" id="btnPerbarui" disabled class="w-full sm:w-auto bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-8 rounded-xl shadow-sm transition flex items-center justify-center gap-2 text-sm opacity-50 cursor-not-allowed">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                        Perbarui
                    </button>
                </div>
            @endif
        </form>
    </div>

    <!-- TOAST NOTIFICATION CSS MURNI -->
    @if(session('success'))
        <div id="toast-success" class="fixed top-6 right-6 z-[100] flex items-center w-full max-w-sm p-4 bg-white rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.08)] border border-gray-100 opacity-0" style="transform: translateX(120%);" role="alert">
            <div class="inline-flex items-center justify-center flex-shrink-0 w-12 h-12 text-green-700 bg-green-100 rounded-xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
            </div>
            <div class="ml-4 mr-6 flex-1">
                <h4 class="text-[15px] font-bold text-gray-900 leading-none mb-1">Berhasil!</h4>
                <p class="text-[13px] font-medium text-gray-500 leading-snug">{{ session('success') }}</p>
            </div>
            <button type="button" onclick="closeToast('toast-success')" class="text-gray-400 hover:text-gray-600 transition-colors p-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
    @endif
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // 1. Logika Checkbox Konfirmasi (Persis seperti di video)
            const checkbox = document.getElementById('checkKonfirmasi');
            const btnPerbarui = document.getElementById('btnPerbarui');

            if(checkbox && btnPerbarui) {
                checkbox.addEventListener('change', function() {
                    if(this.checked) {
                        btnPerbarui.disabled = false;
                        btnPerbarui.classList.remove('opacity-50', 'cursor-not-allowed');
                    } else {
                        btnPerbarui.disabled = true;
                        btnPerbarui.classList.add('opacity-50', 'cursor-not-allowed');
                    }
                });
            }

            // 2. Fitur Pencarian Real-time (Filter Tabel)
            const searchInput = document.getElementById('searchInput');
            if(searchInput) {
                searchInput.addEventListener('keyup', function() {
                    let filter = this.value.toLowerCase();
                    let rows = document.querySelectorAll('.siswa-row');
                    
                    rows.forEach(row => {
                        let nama = row.querySelector('.nama-siswa').innerText.toLowerCase();
                        let nis = row.querySelector('.nis-siswa').innerText.toLowerCase();
                        if (nama.includes(filter) || nis.includes(filter)) {
                            row.style.display = '';
                        } else {
                            row.style.display = 'none';
                        }
                    });
                });
            }

            // 3. Animasi Toast
            const toastSuccess = document.getElementById('toast-success');
            if (toastSuccess) {
                toastSuccess.classList.add('toast-muncul');
                setTimeout(() => { closeToast('toast-success'); }, 3000); 
            }
        });

        function closeToast(id) {
            const toast = document.getElementById(id);
            if (toast) {
                toast.classList.remove('toast-muncul');
                toast.classList.add('toast-hilang');
                setTimeout(() => { toast.remove(); }, 500);
            }
        }
    </script>
@endsection