@extends('layouts.erapor')

@section('title', 'Dashboard E-Rapor')

@section('content')
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Ikhtisar Penilaian Akademik</h1>
        <p class="text-sm text-gray-500 font-medium mt-1">Pantau, prioritaskan, dan kelola administrasi e-rapor sekolah dengan mudah.</p>
    </div>

    <!-- 🌟 BENTO LAYOUT GRID KHUSUS E-RAPOR -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        
       <!-- Kotak 1 (Total Rapor Dicetak - Warna Emerald) -->
        <div class="bg-emerald-700 rounded-3xl p-6 text-white flex flex-col justify-between relative overflow-hidden shadow-sm hover:shadow-md transition">
            <div class="flex justify-between items-start relative z-10">
                <h3 class="font-medium text-emerald-100">Progres Input Nilai</h3>
                <div class="w-8 h-8"></div>
            </div>
            
            <div class="mt-4 relative z-10">
                <h2 class="text-5xl font-extrabold tracking-tight">85<span class="text-3xl font-bold text-emerald-300 ml-1">%</span></h2>
                <div class="flex items-center gap-2 mt-2 text-[11px] font-semibold text-emerald-100 bg-black/20 w-fit px-2.5 py-1.5 rounded-full backdrop-blur-sm border border-emerald-500/50">
                    <svg class="w-3.5 h-3.5 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> 
                    34 dari 40 Guru Selesai
                </div>
            </div>

            <!-- Efek blur cahaya -->
            <div class="absolute -bottom-8 -right-8 w-40 h-40 bg-emerald-500 rounded-full blur-2xl opacity-50 z-0"></div>
        </div>

        <!-- Kotak 2 (Total Mata Pelajaran) -->
        <div class="bg-white rounded-[1.5rem] p-6 border border-gray-100 flex flex-col justify-between shadow-sm hover:shadow-md transition">
            <div class="flex justify-between items-start">
                <h3 class="font-bold text-gray-500">Mata Pelajaran</h3>
            </div>
            <div class="mt-4">
                <h2 class="text-5xl font-extrabold text-gray-900 tracking-tight">28</h2>
                <div class="flex items-center gap-2 mt-2 text-xs font-semibold text-gray-500">
                    Aktif Semester Ini
                </div>
            </div>
        </div>

        <!-- Kotak 3 (Siswa Dievaluasi) -->
        <div class="bg-white rounded-[1.5rem] p-6 border border-gray-100 flex flex-col justify-between shadow-sm hover:shadow-md transition">
            <div class="flex justify-between items-start">
                <h3 class="font-bold text-gray-500">Rata-rata KKM</h3>
            </div>
            <div class="mt-4">
                <h2 class="text-5xl font-extrabold text-gray-900 tracking-tight">78<span class="text-3xl font-bold text-gray-400 ml-1">.5</span></h2>
                <div class="flex items-center gap-2 mt-2 text-[11px] font-bold text-green-700 bg-green-50 w-fit px-3 py-1.5 rounded-full border border-green-200">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                    Naik 2.4 Poin
                </div>
            </div>
        </div>

       <!-- Kotak 4 (Perlu Tindakan) -->
        <div class="bg-white rounded-[1.5rem] p-6 border border-gray-100 flex flex-col justify-between shadow-sm hover:shadow-md transition">
            <div class="flex justify-between items-start">
                <h3 class="font-bold text-gray-500">Perlu Tindakan</h3>
            </div>
            <div class="mt-4">
                <h2 class="text-5xl font-extrabold text-gray-900 tracking-tight">6</h2>
                <div class="flex items-center gap-2 mt-2 text-[11px] font-bold text-orange-600 bg-orange-50 w-fit px-3 py-1.5 rounded-full border border-orange-100">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    Guru Belum Input Nilai
                </div>
            </div>
        </div>
        
        <!-- Kotak 5 (Aktivitas Login & Input) -->
        <div class="bg-white rounded-[1.5rem] p-6 border border-gray-100 shadow-sm md:col-span-4 hover:shadow-md transition">
            <div class="flex justify-between items-center mb-5 border-b border-gray-100 pb-4">
                <h3 class="font-bold text-gray-900">Aktivitas Input Nilai Terkini</h3>
                <span class="flex items-center gap-1.5 text-[10px] font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2 py-1 rounded-md uppercase tracking-wider">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Live Sync
                </span>
            </div>
            
            <div class="text-center py-10 text-sm text-gray-500 font-medium">
                <!-- Nanti di sini kita pasang tabel/log riwayat guru yang baru saja menyimpan nilai -->
                <div class="w-16 h-16 bg-slate-50 text-slate-300 rounded-full flex items-center justify-center mx-auto mb-3">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
                Belum ada aktivitas input rapor hari ini.
            </div>
        </div>
    </div>
@endsection