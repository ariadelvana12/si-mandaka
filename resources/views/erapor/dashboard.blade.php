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
    <!-- 🌟 AREA DASHBOARD KHUSUS ADMINISTRATOR                                    -->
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

<!-- ======================================================= -->
    <!-- 🌟 WIDGET PROGRES RAPOR & RANKING (SEMUA KELAS) -->
    <!-- ======================================================= -->
    @if (!empty($data_ranking_kelas))
    <div class="mt-10 mb-8">
        <!-- Sleek Header with Dropdown -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gray-900 text-white flex items-center justify-center shadow-md">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                </div>
                <div>
                    <h2 class="text-lg font-extrabold text-gray-900 tracking-tight uppercase">Progres & Peringkat Sekolah</h2>
                    <p class="text-xs text-gray-500 font-medium">Pantau persentase input rapor seluruh kelas secara live.</p>
                </div>
            </div>

            <!-- DROPDOWN NAVIGATOR PINDAH KELAS -->
            <div class="relative min-w-[260px]">
                <select id="pilih_kelas_ranking" onchange="gantiKelasRanking()" class="w-full appearance-none pl-4 pr-10 py-2.5 bg-white border border-gray-200 text-sm font-bold text-gray-800 rounded-xl shadow-sm focus:ring-emerald-500 focus:border-emerald-500 transition-colors cursor-pointer outline-none">
                    @foreach ($data_ranking_kelas as $data)
                        <option value="{{ $data->kelas->id }}">
                            Kelas {{ $data->kelas->nama_kelas }} 
                            {{ $data->is_my_class ? ' (Kelas Anda)' : '' }}
                        </option>
                    @endforeach
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </div>
            </div>
        </div>
        
        <!-- CARD CONTAINER -->
        <div id="container_ranking_kelas" class="relative">
            @foreach ($data_ranking_kelas as $index => $data)
                @php 
                    $persentase =$data->total_siswa > 0 ? round(($data->jumlah_sudah_dinilai / $data->total_siswa) * 100) : 0;
                @endphp
                
                <!-- Horizontal Card Item (Yang index 0 langsung tampil, sisanya disembunyikan pakai 'hidden') -->
                <div id="card_ranking_{{ $data->kelas->id }}" class="card-ranking-item bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow duration-300 {{ $index == 0 ? 'flex flex-col lg:flex-row' : 'hidden' }}">
                    
                    <!-- BAGIAN KIRI: Info Kelas & Progres -->
                    <div class="lg:w-1/3 p-6 lg:p-8 bg-gradient-to-br from-slate-50 to-white border-b lg:border-b-0 lg:border-r border-gray-100 flex flex-col justify-between relative overflow-hidden w-full">
                        <div class="absolute -right-10 -top-10 w-32 h-32 bg-emerald-50 rounded-full opacity-50"></div>
                        <div class="relative">
                            <div class="flex items-center gap-3 mb-1">
                                <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                </div>
                                <h3 class="text-xl font-extrabold text-gray-900 truncate">Kelas {{ $data->kelas->nama_kelas }}</h3>
                            </div>
                            <p class="text-sm text-gray-500 font-medium ml-11">Total {{ $data->total_siswa }} Siswa</p>
                        </div>

                        <div class="mt-8 relative">
                            <div class="flex justify-between items-end mb-2">
                                <span class="text-sm font-bold text-gray-700">Progres Input</span>
                                <span class="text-2xl font-black text-emerald-600">{{ $persentase }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2.5 overflow-hidden">
                                <div class="bg-emerald-500 h-2.5 rounded-full transition-all duration-1000" style="width: {{ $persentase }}%"></div>
                            </div>
                            <p class="text-[11px] text-gray-400 mt-2">{{ $data->jumlah_sudah_dinilai }} dari {{$data->total_siswa }} siswa telah dinilai</p>
                        </div>
                    </div>

                    <!-- BAGIAN KANAN: Tabel Ranking -->
                    <div class="lg:w-2/3 p-6 flex flex-col w-full">
                        <div class="flex flex-wrap gap-3 justify-between items-center mb-4 pb-4 border-b border-gray-50">
                            <div class="relative">
                                <select id="select_limit_{{ $data->kelas->id }}" onchange="ubahLimit('{{ $data->kelas->id }}')" class="appearance-none pl-4 pr-10 py-2.5 bg-gray-50 border border-gray-200 text-sm font-bold text-gray-700 rounded-xl focus:ring-emerald-500 focus:border-emerald-500 transition-colors cursor-pointer outline-none">
                                    <option value="5">Tampilkan Top 5</option>
                                    <option value="10">Tampilkan Top 10</option>
                                    <option value="20">Tampilkan Top 20</option>
                                    <option value="semua">Tampilkan Semua</option>
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </div>
                            </div>
                            
                            <button onclick="shareWA('{{ $data->kelas->id }}', '{{$data->kelas->nama_kelas }}')" class="flex items-center gap-2 px-4 py-2.5 bg-gray-900 text-white text-sm font-bold rounded-xl hover:bg-emerald-600 transition-colors shadow-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"></path></svg>
                                Share ke WA
                            </button>
                        </div>

                        <div class="overflow-y-auto pr-2" style="max-height: 240px;">
                            <table class="w-full text-sm text-left">
                                <thead class="text-[11px] text-gray-400 uppercase tracking-wider sticky top-0 bg-white z-10">
                                    <tr>
                                        <th class="py-2 px-2 font-extrabold w-16 text-center">Rank</th>
                                        <th class="py-2 px-2 font-extrabold">Nama Siswa</th>
                                        <th class="py-2 px-2 font-extrabold text-right">Skor Akhir</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    @foreach ($data->ranking as $index =>$siswa)
                                        <tr class="row-siswa-{{ $data->kelas->id }} hover:bg-slate-50 transition-colors group" 
                                            style="{{ $index >= 5 ? 'display: none;' : '' }}"
                                            data-rank="{{ $siswa->ranking }}" 
                                            data-nama="{{ $siswa->nama_lengkap ?? $siswa->nama }}" 
                                            data-nilai="{{ $siswa->total_nilai }}">
                                            
                                            <td class="py-3 px-2 text-center">
                                                @if ($siswa->ranking == 1) 
                                                    <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-amber-100 text-amber-600 font-black text-xs border border-amber-200 shadow-sm">1</span>
                                                @elseif ($siswa->ranking == 2) 
                                                    <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-slate-100 text-slate-500 font-black text-xs border border-slate-200 shadow-sm">2</span>
                                                @elseif ($siswa->ranking == 3) 
                                                    <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-orange-50 text-orange-600 font-black text-xs border border-orange-100 shadow-sm">3</span>
                                                @else 
                                                    <span class="font-bold text-gray-400">{{ $siswa->ranking }}</span>
                                                @endif
                                            </td>
                                            <td class="py-3 px-2 font-bold text-gray-800">{{ $siswa->nama_lengkap ?? $siswa->nama }}</td>
                                            <td class="py-3 px-2 text-right">
                                                <span class="font-black text-gray-900 bg-gray-100 px-3 py-1 rounded-lg group-hover:bg-emerald-100 group-hover:text-emerald-700 transition-colors">
                                                    {{ $siswa->total_nilai > 0 ?$siswa->total_nilai : '-' }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- SCRIPT PENGATUR PINDAH KELAS, FILTER & WA -->
    <script>
        function gantiKelasRanking() {
            let kelasId = document.getElementById('pilih_kelas_ranking').value;
            
            // 1. Sembunyikan semua card
            let allCards = document.querySelectorAll('.card-ranking-item');
            allCards.forEach(card => {
                card.classList.add('hidden');
                card.classList.remove('flex', 'flex-col', 'lg:flex-row'); // Cabut class flex
            });

            // 2. Tampilkan card yang dipilih
            let selectedCard = document.getElementById('card_ranking_' + kelasId);
            if(selectedCard) {
                selectedCard.classList.remove('hidden');
                selectedCard.classList.add('flex', 'flex-col', 'lg:flex-row');
            }
        }

        function ubahLimit(kelasId) {
            let limit = document.getElementById('select_limit_' + kelasId).value;
            let rows = document.querySelectorAll('.row-siswa-' + kelasId);
            
            rows.forEach((row, index) => {
                if (limit === 'semua' || index < parseInt(limit)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        function shareWA(kelasId, namaKelas) {
            let limit = document.getElementById('select_limit_' + kelasId).value;
            let rows = document.querySelectorAll('.row-siswa-' + kelasId);
            
            let teks = `*RANKING SEMENTARA KELAS ${namaKelas.toUpperCase()}*\n\n`;
            
            rows.forEach((row, index) => {
                if (limit === 'semua' || index < parseInt(limit)) {
                    let rank = row.getAttribute('data-rank');
                    let nama = row.getAttribute('data-nama');
                    let nilai = row.getAttribute('data-nilai');
                    
                    if (parseInt(nilai) > 0) {
                        teks += `${rank}. ${nama} - Total: ${nilai}\n`;
                    }
                }
            });
            
            teks += `\n_Digenerate otomatis dari E-Rapor Si-Mandaka_`;
            window.open(`https://api.whatsapp.com/send?text=${encodeURIComponent(teks)}`, '_blank');
        }
    </script>
    @endif
    <!-- ======================================================= -->
@endsection