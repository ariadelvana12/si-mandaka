@extends('layouts.erapor')

@section('title', 'Dashboard E-Rapor')

@section('content')
    <!-- HEADER & WELCOME MESSAGE -->
    <div class="mb-8 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Selamat Datang, {{ auth()->user()->nama_lengkap ?? auth()->user()->name ?? 'Pengguna' }}</h1>
            <p class="text-sm text-gray-500 font-medium mt-1">Sistem Informasi Penilaian dan Rapor (Si-Mandaka)</p>
        </div>
        <div class="flex gap-2">
            <!-- 🌟 LOGIKA BADGE SMART ROLE -->
            @if($role == 'admin')
                <span class="px-4 py-2 bg-red-50 text-red-700 font-bold rounded-xl text-sm border border-red-100 shadow-sm">
                    Administrator
                </span>
            @elseif($role == 'guru')
                @if($is_walikelas)
                    <!-- Jika dia adalah Guru DAN Wali Kelas -->
                    <span class="px-4 py-2 bg-emerald-50 text-emerald-700 font-bold rounded-xl text-sm border border-emerald-100 shadow-sm">
                        Guru + Wali Kelas
                    </span>
                @else
                    <!-- Jika dia HANYA Guru Biasa -->
                    <span class="px-4 py-2 bg-indigo-50 text-indigo-700 font-bold rounded-xl text-sm border border-indigo-100 shadow-sm">
                        Guru Biasa
                    </span>
                @endif
            @endif
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- 🌟 AREA DASHBOARD KHUSUS ADMINISTRATOR                                  -->
    <!-- ========================================================================= -->
    @if($role == 'admin')
        <div class="mb-5">
            <h2 class="text-base font-bold text-gray-800 uppercase tracking-wide">Panel Administrator</h2>
            <p class="text-xs text-gray-500 mt-1 font-medium">Pantau dan kelola master data E-Rapor Si-Mandaka.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
            <!-- Card Admin 1: Pengguna -->
            <a href="{{ route('erapor.pengguna') }}" class="relative block p-6 bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-lg hover:border-red-200 transition-all duration-300 overflow-hidden group">
                <div class="absolute -right-6 -top-6 w-28 h-28 bg-gradient-to-br from-red-50 to-red-100 rounded-full opacity-50 group-hover:scale-125 transition-transform duration-500"></div>
                <div class="relative flex justify-between items-start">
                    <div class="flex-1 pr-4">
                        <h3 class="text-[15px] font-extrabold text-gray-900 group-hover:text-red-600 transition-colors">Data Pengguna</h3>
                        <p class="text-[11px] text-gray-500 mt-1 font-medium">Kelola akses akun admin dan guru.</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-red-50 text-red-600 flex items-center justify-center border border-red-100 group-hover:bg-red-600 group-hover:text-white transition-all shadow-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                </div>
                <div class="relative mt-5 flex items-center text-xs font-bold text-red-600">
                    <span>Kelola Data</span>
                    <span class="ml-1 group-hover:translate-x-1 transition-transform">→</span>
                </div>
            </a>

            <!-- Card Admin 2: Master Data Akademik -->
            <a href="{{ route('erapor.siswa') }}" class="relative block p-6 bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-lg hover:border-blue-200 transition-all duration-300 overflow-hidden group">
                <div class="absolute -right-6 -top-6 w-28 h-28 bg-gradient-to-br from-blue-50 to-blue-100 rounded-full opacity-50 group-hover:scale-125 transition-transform duration-500"></div>
                <div class="relative flex justify-between items-start">
                    <div class="flex-1 pr-4">
                        <h3 class="text-[15px] font-extrabold text-gray-900 group-hover:text-blue-600 transition-colors">Siswa & Kelas</h3>
                        <p class="text-[11px] text-gray-500 mt-1 font-medium">Pantau data rombongan belajar.</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center border border-blue-100 group-hover:bg-blue-600 group-hover:text-white transition-all shadow-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                </div>
                <div class="relative mt-5 flex items-center text-xs font-bold text-blue-600">
                    <span>Lihat Siswa</span>
                    <span class="ml-1 group-hover:translate-x-1 transition-transform">→</span>
                </div>
            </a>

            <!-- Card Admin 3: Mata Pelajaran -->
            <a href="{{ route('erapor.mata_pelajaran') }}" class="relative block p-6 bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-lg hover:border-indigo-200 transition-all duration-300 overflow-hidden group">
                <div class="absolute -right-6 -top-6 w-28 h-28 bg-gradient-to-br from-indigo-50 to-indigo-100 rounded-full opacity-50 group-hover:scale-125 transition-transform duration-500"></div>
                <div class="relative flex justify-between items-start">
                    <div class="flex-1 pr-4">
                        <h3 class="text-[15px] font-extrabold text-gray-900 group-hover:text-indigo-600 transition-colors">Mata Pelajaran</h3>
                        <p class="text-[11px] text-gray-500 mt-1 font-medium">Sinkronisasi rapor & pengampu.</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center border border-indigo-100 group-hover:bg-indigo-600 group-hover:text-white transition-all shadow-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477-4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                </div>
                <div class="relative mt-5 flex items-center text-xs font-bold text-indigo-600">
                    <span>Mapping Guru</span>
                    <span class="ml-1 group-hover:translate-x-1 transition-transform">→</span>
                </div>
            </a>

            <!-- Card Admin 4: Cetak Rapor -->
            <a href="{{ route('erapor.cetakrapor') }}" class="relative block p-6 bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-lg hover:border-emerald-200 transition-all duration-300 overflow-hidden group">
                <div class="absolute -right-6 -top-6 w-28 h-28 bg-gradient-to-br from-emerald-50 to-emerald-100 rounded-full opacity-50 group-hover:scale-125 transition-transform duration-500"></div>
                <div class="relative flex justify-between items-start">
                    <div class="flex-1 pr-4">
                        <h3 class="text-[15px] font-extrabold text-gray-900 group-hover:text-emerald-600 transition-colors">Cetak Rapor</h3>
                        <p class="text-[11px] text-gray-500 mt-1 font-medium">Akses cetak seluruh kelas.</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center border border-emerald-100 group-hover:bg-emerald-600 group-hover:text-white transition-all shadow-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4h10z"></path></svg>
                    </div>
                </div>
                <div class="relative mt-5 flex items-center text-xs font-bold text-emerald-600">
                    <span>Akses Cetak</span>
                    <span class="ml-1 group-hover:translate-x-1 transition-transform">→</span>
                </div>
            </a>
        </div>
    @endif


    <!-- ========================================================================= -->
    <!-- 🌟 AREA DASHBOARD KHUSUS GURU MATA PELAJARAN                            -->
    <!-- ========================================================================= -->
    @if($role == 'guru')
        <div class="mb-5">
            <h2 class="text-base font-bold text-gray-800 uppercase tracking-wide">Tugas Mengajar</h2>
            <p class="text-xs text-gray-500 mt-1 font-medium">Kelola Tujuan Pembelajaran (TP) dan input Nilai Akademik kelas Anda.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-12 max-w-4xl">
            <!-- Card Guru 1: Tujuan Pembelajaran -->
            <a href="#" class="relative block p-6 bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-lg hover:border-indigo-200 transition-all duration-300 overflow-hidden group">
                <div class="absolute -right-6 -top-6 w-32 h-32 bg-gradient-to-br from-indigo-50 to-indigo-100 rounded-full opacity-50 group-hover:scale-125 transition-transform duration-500"></div>
                <div class="relative flex justify-between items-start">
                    <div class="flex-1 pr-4">
                        <h3 class="text-lg font-extrabold text-gray-900 group-hover:text-indigo-600 transition-colors">Tujuan Pembelajaran</h3>
                        <p class="text-xs text-gray-500 mt-1.5 leading-relaxed font-medium">Tentukan dan kelola Lingkup Materi / TP sebelum melakukan penilaian.</p>
                    </div>
                    <div class="w-14 h-14 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center border border-indigo-100 group-hover:bg-indigo-600 group-hover:text-white transition-all shadow-sm">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                    </div>
                </div>
                <div class="relative mt-6 flex items-center text-sm font-bold text-indigo-600">
                    <span>Kelola TP</span>
                    <span class="ml-1.5 group-hover:translate-x-1.5 transition-transform">→</span>
                </div>
            </a>

            <!-- Card Guru 2: Penilaian Akhir -->
            <a href="#" class="relative block p-6 bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-lg hover:border-blue-200 transition-all duration-300 overflow-hidden group">
                <div class="absolute -right-6 -top-6 w-32 h-32 bg-gradient-to-br from-blue-50 to-blue-100 rounded-full opacity-50 group-hover:scale-125 transition-transform duration-500"></div>
                <div class="relative flex justify-between items-start">
                    <div class="flex-1 pr-4">
                        <h3 class="text-lg font-extrabold text-gray-900 group-hover:text-blue-600 transition-colors">Penilaian Akhir</h3>
                        <p class="text-xs text-gray-500 mt-1.5 leading-relaxed font-medium">Input nilai sumatif dan nilai akhir siswa untuk dicetak ke rapor.</p>
                    </div>
                    <div class="w-14 h-14 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center border border-blue-100 group-hover:bg-blue-600 group-hover:text-white transition-all shadow-sm">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>
                <div class="relative mt-6 flex items-center text-sm font-bold text-blue-600">
                    <span>Input Nilai</span>
                    <span class="ml-1.5 group-hover:translate-x-1.5 transition-transform">→</span>
                </div>
            </a>
        </div>
    @endif

    <!-- ========================================================================= -->
    <!-- 🌟 AREA MENU KHUSUS WALI KELAS (Hanya Muncul Jika Status Wali Kelas TRUE) -->
    <!-- ========================================================================= -->
    @if($role == 'guru' && $is_walikelas)
        <div class="pt-8 border-t border-gray-200 border-dashed mb-5">
            <h2 class="text-base font-bold text-emerald-800 uppercase tracking-wide">Tugas Khusus Wali Kelas</h2>
            <p class="text-xs text-gray-500 mt-1 font-medium">Kelola data perwalian, kehadiran, karakter, hingga cetak rapor kelas.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Card Wali 1: Kehadiran -->
            <a href="{{ route('erapor.kehadiran') }}" class="relative block p-5 bg-gradient-to-b from-white to-emerald-50/30 border border-emerald-100 rounded-2xl shadow-sm hover:shadow-md hover:border-emerald-300 transition-all duration-300 overflow-hidden group">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-10 h-10 rounded-xl bg-white text-emerald-600 flex items-center justify-center border border-emerald-100 shadow-sm group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                    </div>
                    <span class="text-[10px] font-extrabold text-emerald-600 bg-white px-2.5 py-1 rounded-lg border border-emerald-100 uppercase tracking-wider">Absensi</span>
                </div>
                <h3 class="text-[15px] font-extrabold text-gray-900 group-hover:text-emerald-700 transition-colors">Kehadiran Siswa</h3>
                <p class="text-[11px] text-gray-500 mt-1 font-medium">Rekap Sakit, Izin, Alpha.</p>
            </a>

            <!-- Card Wali 2: Ekstrakurikuler -->
            <a href="#" class="relative block p-5 bg-gradient-to-b from-white to-teal-50/30 border border-teal-100 rounded-2xl shadow-sm hover:shadow-md hover:border-teal-300 transition-all duration-300 overflow-hidden group">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-10 h-10 rounded-xl bg-white text-teal-600 flex items-center justify-center border border-teal-100 shadow-sm group-hover:bg-teal-600 group-hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <span class="text-[10px] font-extrabold text-teal-600 bg-white px-2.5 py-1 rounded-lg border border-teal-100 uppercase tracking-wider">Ekskul</span>
                </div>
                <h3 class="text-[15px] font-extrabold text-gray-900 group-hover:text-teal-700 transition-colors">Ekstrakurikuler</h3>
                <p class="text-[11px] text-gray-500 mt-1 font-medium">Input predikat ekskul siswa.</p>
            </a>

            <!-- Card Wali 3: Catatan -->
            <a href="#" class="relative block p-5 bg-gradient-to-b from-white to-cyan-50/30 border border-cyan-100 rounded-2xl shadow-sm hover:shadow-md hover:border-cyan-300 transition-all duration-300 overflow-hidden group">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-10 h-10 rounded-xl bg-white text-cyan-600 flex items-center justify-center border border-cyan-100 shadow-sm group-hover:bg-cyan-600 group-hover:text-white transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    </div>
                    <span class="text-[10px] font-extrabold text-cyan-600 bg-white px-2.5 py-1 rounded-lg border border-cyan-100 uppercase tracking-wider">Evaluasi</span>
                </div>
                <h3 class="text-[15px] font-extrabold text-gray-900 group-hover:text-cyan-700 transition-colors">Catatan Wali Kelas</h3>
                <p class="text-[11px] text-gray-500 mt-1 font-medium">Motivasi & evaluasi siswa.</p>
            </a>

            <!-- Card Wali 4: Cetak Rapor (Spesial Highlight) -->
            <a href="{{ route('erapor.cetakrapor') }}" class="relative block p-5 bg-emerald-600 border border-emerald-700 rounded-2xl shadow-md hover:shadow-lg hover:bg-emerald-700 transition-all duration-300 overflow-hidden group">
                <!-- Aksen Cahaya Putih Transparan -->
                <div class="absolute -right-8 -top-8 w-32 h-32 bg-white/10 rounded-full group-hover:scale-125 transition-transform duration-500"></div>
                <div class="relative flex items-center justify-between mb-4">
                    <div class="w-10 h-10 rounded-xl bg-emerald-500 text-white flex items-center justify-center border border-emerald-400 shadow-inner group-hover:bg-white group-hover:text-emerald-700 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4h10z"></path></svg>
                    </div>
                    <span class="text-[10px] font-extrabold text-emerald-900 bg-emerald-300 px-2.5 py-1 rounded-lg uppercase tracking-wider">Finalisasi</span>
                </div>
                <div class="relative">
                    <h3 class="text-[15px] font-extrabold text-white">Cetak Leger & Rapor</h3>
                    <p class="text-[11px] text-emerald-100 mt-1 font-medium">Generate dokumen akhir kelas.</p>
                </div>
            </a>
        </div>
    @endif

    <!-- INFORMASI TAMBAHAN / PENGUMUMAN -->
    <div class="mt-12 bg-amber-50 border border-amber-100 rounded-2xl p-5 sm:p-6 flex items-start gap-4">
        <div class="w-12 h-12 shrink-0 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center border border-amber-200">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        </div>
        <div>
            <h3 class="text-sm font-extrabold text-amber-900">Informasi Pengisian E-Rapor</h3>
            <p class="text-[13px] text-amber-800 mt-1.5 leading-relaxed font-medium">
                Batas akhir pengisian nilai akademik dan deskripsi ketercapaian kompetensi menyesuaikan dengan kalender akademik. Pastikan seluruh nilai telah diinput sebelum wali kelas melakukan finalisasi dan cetak rapor.
            </p>
        </div>
    </div>
@endsection