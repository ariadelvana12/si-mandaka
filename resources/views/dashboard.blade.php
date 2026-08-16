@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Ikhtisar Akademi</h1>
        <p class="text-sm text-gray-500 font-medium mt-1">Pantau, prioritaskan, dan kelola administrasi sekolah dengan mudah.</p>
    </div>

    <!-- Bento Layout Grid (FULL - 7 KOTAK) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        
        <!-- Kotak 1 -->
        <div class="bg-maarif-800 rounded-3xl p-6 text-white flex flex-col justify-between relative overflow-hidden shadow-sm hover:shadow-md transition">
            <div class="flex justify-between items-start relative z-10">
                <h3 class="font-medium text-maarif-100">Total Siswa Aktif</h3>
                <div class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center backdrop-blur-sm cursor-pointer hover:bg-white/30 transition">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </div>
            </div>
            <div class="mt-4 relative z-10">
                <h2 class="text-5xl font-extrabold tracking-tight">842</h2>
                <div class="flex items-center gap-2 mt-2 text-xs font-semibold text-maarif-100 bg-black/10 w-fit px-2.5 py-1 rounded-full">
                    <svg class="w-3 h-3 text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg> Meningkat 12 dari tahun lalu
                </div>
            </div>
            <div class="absolute -bottom-8 -right-8 w-40 h-40 bg-maarif-600 rounded-full blur-2xl opacity-50"></div>
        </div>

        <!-- Kotak 2 -->
        <div class="bg-white rounded-3xl p-6 border border-gray-100 flex flex-col justify-between shadow-sm hover:shadow-md transition">
            <div class="flex justify-between items-start">
                <h3 class="font-bold text-gray-500">Guru & Staf</h3>
                <div class="w-8 h-8 rounded-full border border-gray-200 flex items-center justify-center cursor-pointer hover:bg-gray-50 transition">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </div>
            </div>
            <div class="mt-4"><h2 class="text-5xl font-extrabold text-gray-900 tracking-tight">64</h2><div class="flex items-center gap-2 mt-2 text-xs font-semibold text-gray-500">Semua formasi terpenuhi</div></div>
        </div>

        <!-- Kotak 3 -->
        <div class="bg-white rounded-3xl p-6 border border-gray-100 flex flex-col justify-between shadow-sm hover:shadow-md transition">
            <div class="flex justify-between items-start">
                <h3 class="font-bold text-gray-500">Rata-rata Hadir</h3>
                <div class="w-8 h-8 rounded-full border border-gray-200 flex items-center justify-center cursor-pointer hover:bg-gray-50 transition">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </div>
            </div>
            <div class="mt-4"><h2 class="text-5xl font-extrabold text-gray-900 tracking-tight">96<span class="text-2xl text-gray-400">%</span></h2><div class="flex items-center gap-2 mt-2 text-xs font-semibold text-gray-500">Minggu ini (Senin - Jumat)</div></div>
        </div>

        <!-- Kotak 4 -->
        <div class="bg-white rounded-3xl p-6 border border-gray-100 flex flex-col justify-between shadow-sm hover:shadow-md transition">
            <div class="flex justify-between items-start">
                <h3 class="font-bold text-gray-500">Absen Hari Ini</h3>
                <div class="w-8 h-8 rounded-full border border-gray-200 flex items-center justify-center cursor-pointer hover:bg-gray-50 transition">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </div>
            </div>
            <div class="mt-4"><h2 class="text-5xl font-extrabold text-gray-900 tracking-tight">12</h2><div class="flex items-center gap-2 mt-2 text-xs font-semibold text-orange-500 bg-orange-50 w-fit px-2.5 py-1 rounded-full">Perlu validasi surat izin</div></div>
        </div>
        
        <!-- Kotak 5 (Grafik Tren) -->
        <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm md:col-span-2 hover:shadow-md transition">
            <h3 class="font-bold text-gray-900 mb-6">Tren Kehadiran (Mingguan)</h3>
            <div class="flex items-end justify-between h-40 gap-2">
                <div class="w-full flex flex-col items-center gap-2"><div class="w-full bg-maarif-100 rounded-t-lg h-[60%] flex items-end"><div class="w-full bg-maarif-600 rounded-t-lg h-full"></div></div><span class="text-xs font-bold text-gray-400">S</span></div>
                <div class="w-full flex flex-col items-center gap-2"><div class="w-full bg-maarif-100 rounded-t-lg h-[80%] flex items-end"><div class="w-full bg-maarif-700 rounded-t-lg h-full"></div></div><span class="text-xs font-bold text-gray-400">S</span></div>
                <div class="w-full flex flex-col items-center gap-2 relative"><div class="absolute -top-10 bg-gray-900 text-white text-[10px] font-bold px-2 py-1 rounded-lg">98%</div><div class="w-full bg-maarif-100 rounded-t-lg h-[95%] flex items-end"><div class="w-full bg-maarif-500 rounded-t-lg h-full"></div></div><span class="text-xs font-bold text-gray-900">R</span></div>
                <div class="w-full flex flex-col items-center gap-2"><div class="w-full bg-maarif-100 rounded-t-lg h-[70%] flex items-end"><div class="w-full rounded-t-lg h-full border-2 border-maarif-800" style="background-image: repeating-linear-gradient(45deg, transparent, transparent 4px, #166534 4px, #166534 5px);"></div></div><span class="text-xs font-bold text-gray-400">K</span></div>
                <div class="w-full flex flex-col items-center gap-2"><div class="w-full bg-maarif-100 rounded-t-lg h-[85%] flex items-end"><div class="w-full rounded-t-lg h-full border-2 border-gray-400" style="background-image: repeating-linear-gradient(45deg, transparent, transparent 4px, #9ca3af 4px, #9ca3af 5px);"></div></div><span class="text-xs font-bold text-gray-400">J</span></div>
            </div>
        </div>

        <!-- Kotak 6 (Pengingat) -->
        <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm flex flex-col justify-between hover:shadow-md transition">
            <div>
                <h3 class="font-bold text-gray-900 mb-1">Pengingat Terdekat</h3>
                <p class="text-xs font-medium text-gray-500 mb-6">Agenda akademik sekolah</p>
                <div class="mb-4"><h4 class="text-base font-extrabold text-gray-900 leading-tight">Rapat Evaluasi <br>Ujian Semester</h4><p class="text-sm font-semibold text-gray-500 mt-1">10:00 - 12:00 WIB</p></div>
            </div>
            <button class="w-full bg-maarif-800 text-white font-bold py-3 rounded-xl flex items-center justify-center gap-2 hover:bg-maarif-900 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg> Join Zoom
            </button>
        </div>

        <!-- Kotak 7 (Progress) -->
        <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm flex flex-col items-center hover:shadow-md transition">
            <h3 class="font-bold text-gray-900 mb-4 w-full text-left">Progress E-Rapor</h3>
            <div class="relative w-40 h-20 overflow-hidden mb-2 mt-4"><div class="absolute w-40 h-40 border-[24px] border-gray-100 rounded-full border-t-maarif-600 border-l-maarif-800 border-r-gray-100 border-b-gray-100 transform -rotate-45"></div></div>
            <div class="text-center -mt-8 bg-white px-4"><h2 class="text-4xl font-extrabold text-gray-900">74<span class="text-xl text-gray-500">%</span></h2><p class="text-xs font-semibold text-gray-500 mt-1">Kelas terselesaikan</p></div>
            <div class="flex gap-4 mt-8 w-full justify-center">
                <div class="flex items-center gap-1.5 text-xs font-bold text-gray-600"><div class="w-3 h-3 rounded-full bg-maarif-800"></div> Selesai</div>
                <div class="flex items-center gap-1.5 text-xs font-bold text-gray-600"><div class="w-3 h-3 rounded-full bg-maarif-600"></div> Proses</div>
            </div>
        </div>

    </div>
@endsection