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
                    <div class="w-12 h-12 rounded-xl bg-red-50 text-red-600 flex items-center justify-center font-black text-xl border border-red-100 group-hover:bg-red-600 group-hover:text-white transition-all shadow-sm">
                        U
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
                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-black text-xl border border-blue-100 group-hover:bg-blue-600 group-hover:text-white transition-all shadow-sm">
                        S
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
                    <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-black text-xl border border-indigo-100 group-hover:bg-indigo-600 group-hover:text-white transition-all shadow-sm">
                        M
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
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-black text-xl border border-emerald-100 group-hover:bg-emerald-600 group-hover:text-white transition-all shadow-sm">
                        R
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
            <h2 class="text-base font-bold text-gray-800 uppercase tracking-wide">Tugas Mata Pelajaran</h2>
            <p class="text-xs text-gray-500 mt-1 font-medium">Kelola nilai akademik untuk kelas yang Anda ampu.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
            <!-- Card Guru 1: Input Nilai -->
            <a href="#" class="relative block p-6 bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-lg hover:border-indigo-200 transition-all duration-300 overflow-hidden group">
                <div class="absolute -right-6 -top-6 w-32 h-32 bg-gradient-to-br from-indigo-50 to-indigo-100 rounded-full opacity-50 group-hover:scale-125 transition-transform duration-500"></div>
                <div class="relative flex justify-between items-start">
                    <div class="flex-1 pr-4">
                        <h3 class="text-lg font-extrabold text-gray-900 group-hover:text-indigo-600 transition-colors">Nilai Akademik</h3>
                        <p class="text-xs text-gray-500 mt-1.5 leading-relaxed font-medium">Input nilai formatif, sumatif, dan nilai akhir siswa berdasarkan mapel.</p>
                    </div>
                    <div class="w-14 h-14 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-black text-2xl border border-indigo-100 group-hover:bg-indigo-600 group-hover:text-white transition-all shadow-sm">
                        N
                    </div>
                </div>
                <div class="relative mt-6 flex items-center text-sm font-bold text-indigo-600">
                    <span>Input Nilai Sekarang</span>
                    <span class="ml-1.5 group-hover:translate-x-1.5 transition-transform">→</span>
                </div>
            </a>

            <!-- Card Guru 2: Penilaian P5 -->
            <a href="#" class="relative block p-6 bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-lg hover:border-purple-200 transition-all duration-300 overflow-hidden group">
                <div class="absolute -right-6 -top-6 w-32 h-32 bg-gradient-to-br from-purple-50 to-purple-100 rounded-full opacity-50 group-hover:scale-125 transition-transform duration-500"></div>
                <div class="relative flex justify-between items-start">
                    <div class="flex-1 pr-4">
                        <h3 class="text-lg font-extrabold text-gray-900 group-hover:text-purple-600 transition-colors">Penilaian P5</h3>
                        <p class="text-xs text-gray-500 mt-1.5 leading-relaxed font-medium">Input capaian dimensi Profil Pelajar Pancasila (Fasilitator).</p>
                    </div>
                    <div class="w-14 h-14 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center font-black text-2xl border border-purple-100 group-hover:bg-purple-600 group-hover:text-white transition-all shadow-sm">
                        P
                    </div>
                </div>
                <div class="relative mt-6 flex items-center text-sm font-bold text-purple-600">
                    <span>Kelola Projek</span>
                    <span class="ml-1.5 group-hover:translate-x-1.5 transition-transform">→</span>
                </div>
            </a>

            <!-- Card Guru 3: Data Mapel -->
            <a href="{{ route('erapor.mata_pelajaran') }}" class="relative block p-6 bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-lg hover:border-slate-300 transition-all duration-300 overflow-hidden group">
                <div class="absolute -right-6 -top-6 w-32 h-32 bg-gradient-to-br from-slate-50 to-slate-100 rounded-full opacity-50 group-hover:scale-125 transition-transform duration-500"></div>
                <div class="relative flex justify-between items-start">
                    <div class="flex-1 pr-4">
                        <h3 class="text-lg font-extrabold text-gray-900 group-hover:text-slate-700 transition-colors">Mapping Mapel</h3>
                        <p class="text-xs text-gray-500 mt-1.5 leading-relaxed font-medium">Lihat daftar mata pelajaran dan rombongan belajar Anda.</p>
                    </div>
                    <div class="w-14 h-14 rounded-2xl bg-slate-50 text-slate-600 flex items-center justify-center font-black text-2xl border border-slate-200 group-hover:bg-slate-700 group-hover:text-white transition-all shadow-sm">
                        M
                    </div>
                </div>
                <div class="relative mt-6 flex items-center text-sm font-bold text-slate-600">
                    <span>Lihat Rincian</span>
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
                    <div class="w-10 h-10 rounded-xl bg-white text-emerald-600 flex items-center justify-center font-bold text-lg border border-emerald-100 shadow-sm group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                        A
                    </div>
                    <span class="text-[10px] font-extrabold text-emerald-600 bg-white px-2.5 py-1 rounded-lg border border-emerald-100 uppercase tracking-wider">Absensi</span>
                </div>
                <h3 class="text-[15px] font-extrabold text-gray-900 group-hover:text-emerald-700 transition-colors">Kehadiran Siswa</h3>
                <p class="text-[11px] text-gray-500 mt-1 font-medium">Rekap Sakit, Izin, Alpha.</p>
            </a>

            <!-- Card Wali 2: Ekstrakurikuler -->
            <a href="#" class="relative block p-5 bg-gradient-to-b from-white to-teal-50/30 border border-teal-100 rounded-2xl shadow-sm hover:shadow-md hover:border-teal-300 transition-all duration-300 overflow-hidden group">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-10 h-10 rounded-xl bg-white text-teal-600 flex items-center justify-center font-bold text-lg border border-teal-100 shadow-sm group-hover:bg-teal-600 group-hover:text-white transition-colors">
                        E
                    </div>
                    <span class="text-[10px] font-extrabold text-teal-600 bg-white px-2.5 py-1 rounded-lg border border-teal-100 uppercase tracking-wider">Ekskul</span>
                </div>
                <h3 class="text-[15px] font-extrabold text-gray-900 group-hover:text-teal-700 transition-colors">Ekstrakurikuler</h3>
                <p class="text-[11px] text-gray-500 mt-1 font-medium">Input predikat ekskul siswa.</p>
            </a>

            <!-- Card Wali 3: Catatan -->
            <a href="#" class="relative block p-5 bg-gradient-to-b from-white to-cyan-50/30 border border-cyan-100 rounded-2xl shadow-sm hover:shadow-md hover:border-cyan-300 transition-all duration-300 overflow-hidden group">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-10 h-10 rounded-xl bg-white text-cyan-600 flex items-center justify-center font-bold text-lg border border-cyan-100 shadow-sm group-hover:bg-cyan-600 group-hover:text-white transition-colors">
                        C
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
                    <div class="w-10 h-10 rounded-xl bg-emerald-500 text-white flex items-center justify-center font-bold text-lg border border-emerald-400 shadow-inner group-hover:bg-white group-hover:text-emerald-700 transition-colors">
                        R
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
        <div class="w-12 h-12 shrink-0 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center font-black text-xl border border-amber-200">
            !
        </div>
        <div>
            <h3 class="text-sm font-extrabold text-amber-900">Informasi Pengisian E-Rapor</h3>
            <p class="text-[13px] text-amber-800 mt-1.5 leading-relaxed font-medium">
                Batas akhir pengisian nilai akademik dan deskripsi ketercapaian kompetensi menyesuaikan dengan kalender akademik. Pastikan seluruh nilai telah diinput sebelum wali kelas melakukan finalisasi dan cetak rapor.
            </p>
        </div>
    </div>
@endsection