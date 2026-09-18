@extends('layouts.erapor')

@section('title', 'Input Kehadiran Harian')

@section('content')
    <style>
        /* Animasi Toast Modern Minimalis */
        .toast-muncul { animation: slideInRight 0.5s cubic-bezier(0.25, 0.8, 0.25, 1) forwards; }
        .toast-hilang { animation: slideOutRight 0.5s cubic-bezier(0.25, 0.8, 0.25, 1) forwards; }
        @keyframes slideInRight { 0% { transform: translateX(120%); opacity: 0; } 100% { transform: translateX(0); opacity: 1; } }
        @keyframes slideOutRight { 0% { transform: translateX(0); opacity: 1; } 100% { transform: translateX(120%); opacity: 0; } }
    </style>

    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-sm font-medium text-gray-500 mb-1">
                <a href="{{ route('erapor.walas.ketidakhadiran') }}" class="hover:text-blue-600 transition">Data Kehadiran</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                <span class="text-gray-900">Input Absen</span>
            </div>
            <h1 class="text-2xl font-bold text-gray-900">Kelas {{ $kelas->nama_kelas }}</h1>
            <p class="text-sm text-gray-500 font-medium mt-1">Total: {{ count($siswas) }} Siswa.</p>
        </div>
        <a href="{{ route('erapor.walas.ketidakhadiran') }}" class="w-full sm:w-auto justify-center bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 font-bold py-2.5 px-5 rounded-xl shadow-sm transition flex items-center gap-2 text-sm">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3" /></svg>
            <span>Kembali</span>
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden w-full">
        
        <div class="p-4 sm:px-6 border-b border-gray-100 bg-gray-50/50 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h3 class="font-bold text-gray-900">Pilih Tanggal Absensi</h3>
                <p class="text-[12px] text-gray-500">Anda dapat mengubah tanggal untuk mengedit absensi yang lalu.</p>
            </div>
            <form action="{{ route('erapor.walas.ketidakhadiran.input', $kelas->id) }}" method="GET" class="w-full sm:w-auto">
                <input type="date" name="tanggal" value="{{ $tanggal }}" onchange="this.form.submit()" class="w-full sm:w-auto px-4 py-2 bg-white border border-gray-300 rounded-lg text-sm font-bold text-gray-700 focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none transition cursor-pointer shadow-sm">
            </form>
        </div>

        <form action="{{ route('erapor.walas.ketidakhadiran.simpan', $kelas->id) }}" method="POST">
            @csrf
            <input type="hidden" name="tanggal" value="{{ $tanggal }}">
            
            <div class="overflow-x-auto w-full custom-scrollbar">
                <table class="w-full text-left border-collapse whitespace-nowrap min-w-max">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200 text-[13px] text-gray-500 uppercase tracking-wider">
                            <th class="py-4 px-4 sm:px-6 font-bold w-12 text-center">No</th>
                            <th class="py-4 px-4 sm:px-6 font-bold">Nama Lengkap & NIS</th>
                            <th class="py-4 px-4 sm:px-6 font-bold text-center">Rekap Data Siswa</th>
                            <th class="py-4 px-4 sm:px-6 font-bold text-center">Status ({{ date('d/m/Y', strtotime($tanggal)) }})</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($siswas as $index => $siswa)
                            <tr class="hover:bg-gray-50/30 transition">
                                <td class="py-4 px-4 sm:px-6 text-center font-medium text-gray-500 text-sm">{{ $index + 1 }}</td>
                                <td class="py-4 px-4 sm:px-6">
                                    <div class="font-bold text-gray-900 text-sm uppercase">{{ $siswa->nama_lengkap }}</div>
                                    <div class="text-[12px] text-gray-500 font-medium">NIS: {{ $siswa->nis }} &bull; {{ $siswa->jenis_kelamin }}</div>
                                </td>
                                
                                <td class="py-4 px-4 sm:px-6">
                                    <div class="flex flex-col items-center gap-1">
                                        <div class="flex items-center gap-2 text-[11px] font-bold text-gray-600 bg-gray-100 px-2 py-1 rounded-md border border-gray-200">
                                            {{ $siswa->rekap }}
                                        </div>
                                        <div class="flex items-center gap-1">
                                            <span class="text-[11px] text-gray-500">Persentase:</span>
                                            <span class="text-xs font-bold {{ $siswa->persentase >= 80 ? 'text-green-600' : ($siswa->persentase >= 60 ? 'text-amber-500' : 'text-red-500') }}">{{ $siswa->persentase }}%</span>
                                        </div>
                                    </div>
                                </td>

                                <td class="py-4 px-4 sm:px-6">
                                    @php
                                        // Cari status si anak di tanggal ini (kalau belum diisi default H)
                                        $statusSaatIni = $kehadiranHariIni[$siswa->id] ?? 'H';
                                    @endphp
                                    <div class="flex items-center justify-center gap-2">
                                        <label class="cursor-pointer relative">
                                            <input type="radio" name="status[{{ $siswa->id }}]" value="H" class="peer sr-only" {{ $statusSaatIni == 'H' ? 'checked' : '' }}>
                                            <div class="w-10 h-10 rounded-full flex items-center justify-center font-extrabold text-sm border-2 border-gray-200 text-gray-400 peer-checked:bg-green-500 peer-checked:border-green-500 peer-checked:text-white hover:border-green-300 transition-all shadow-sm">H</div>
                                        </label>
                                        <label class="cursor-pointer relative">
                                            <input type="radio" name="status[{{ $siswa->id }}]" value="S" class="peer sr-only" {{ $statusSaatIni == 'S' ? 'checked' : '' }}>
                                            <div class="w-10 h-10 rounded-full flex items-center justify-center font-extrabold text-sm border-2 border-gray-200 text-gray-400 peer-checked:bg-amber-400 peer-checked:border-amber-400 peer-checked:text-white hover:border-amber-300 transition-all shadow-sm">S</div>
                                        </label>
                                        <label class="cursor-pointer relative">
                                            <input type="radio" name="status[{{ $siswa->id }}]" value="I" class="peer sr-only" {{ $statusSaatIni == 'I' ? 'checked' : '' }}>
                                            <div class="w-10 h-10 rounded-full flex items-center justify-center font-extrabold text-sm border-2 border-gray-200 text-gray-400 peer-checked:bg-blue-500 peer-checked:border-blue-500 peer-checked:text-white hover:border-blue-300 transition-all shadow-sm">I</div>
                                        </label>
                                        <label class="cursor-pointer relative">
                                            <input type="radio" name="status[{{ $siswa->id }}]" value="A" class="peer sr-only" {{ $statusSaatIni == 'A' ? 'checked' : '' }}>
                                            <div class="w-10 h-10 rounded-full flex items-center justify-center font-extrabold text-sm border-2 border-gray-200 text-gray-400 peer-checked:bg-red-500 peer-checked:border-red-500 peer-checked:text-white hover:border-red-300 transition-all shadow-sm">A</div>
                                        </label>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-12 text-center text-gray-500">
                                    <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3Z" /></svg>
                                    <span class="block font-medium text-sm">Belum ada siswa terdaftar di kelas perwalian ini.</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if(count($siswas) > 0)
                <div class="p-4 sm:px-6 border-t border-gray-100 bg-gray-50 flex items-center justify-between">
                    <p class="text-xs text-gray-500 font-medium">Secara default, semua siswa yang belum diabsen akan dianggap Hadir (H).</p>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-xl shadow-sm transition flex items-center gap-2 text-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                        Simpan Absensi
                    </button>
                </div>
            @endif
        </form>
    </div>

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