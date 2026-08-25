@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Ikhtisar Akademi</h1>
        <p class="text-sm text-gray-500 font-medium mt-1">Pantau, prioritaskan, dan kelola administrasi sekolah dengan mudah.</p>
    </div>

    <!-- Bento Layout Grid (FULL - 7 KOTAK) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        
       <!-- Kotak 1 (Total Siswa Aktif - Warna Asli maarif-800 & Sejajar) -->
        @php
            // Mengambil data langsung dari tabel Siswa
            $totalSiswa = \App\Models\Siswa::count();
            $siswaL = \App\Models\Siswa::where('jenis_kelamin', 'L')->count();
            $siswaP = \App\Models\Siswa::where('jenis_kelamin', 'P')->count();
        @endphp
        <div class="bg-maarif-800 rounded-3xl p-6 text-white flex flex-col justify-between relative overflow-hidden shadow-sm hover:shadow-md transition">
            
            <div class="flex justify-between items-start relative z-10">
                <h3 class="font-medium text-maarif-100">Total Siswa Aktif</h3>
                <!-- Elemen ghaib penyeimbang tinggi (pengganti icon panah agar tidak anjlok) -->
                <div class="w-8 h-8"></div>
            </div>
            
            <div class="mt-4 relative z-10">
                <h2 class="text-5xl font-extrabold tracking-tight">{{ number_format($totalSiswa, 0, ',', '.') }}</h2>
                <div class="flex items-center gap-2 mt-2 text-xs font-semibold text-maarif-100 bg-black/10 w-fit px-2.5 py-1.5 rounded-full backdrop-blur-sm">
                    <svg class="w-3.5 h-3.5 text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg> 
                    L: {{ $siswaL }} siswa &bull; P: {{ $siswaP }} siswa
                </div>
            </div>

            <!-- Efek blur cahaya di pojok khas desain aslimu -->
            <div class="absolute -bottom-8 -right-8 w-40 h-40 bg-maarif-600 rounded-full blur-2xl opacity-50 z-0"></div>
        </div>

        <!-- Kotak 2 (Guru & Staf - Data Otomatis & Sejajar) -->
        @php
            // Mengambil data total langsung dari tabel Guru
            $totalGuru = \App\Models\Guru::count();
        @endphp
        <div class="bg-white rounded-[1.5rem] p-6 border border-gray-100 flex flex-col justify-between shadow-sm hover:shadow-md transition">
            <div class="flex justify-between items-start">
                <h3 class="font-bold text-gray-500">Guru & Staf</h3>
                <!-- Elemen ghaib penyeimbang tinggi (pengganti icon panah) -->
                <div class="w-8 h-8"></div>
            </div>
            <div class="mt-4">
                <h2 class="text-5xl font-extrabold text-gray-900 tracking-tight">{{ number_format($totalGuru, 0, ',', '.') }}</h2>
                <div class="flex items-center gap-2 mt-2 text-xs font-semibold text-gray-500">
                    Semua formasi terpenuhi
                </div>
            </div>
        </div>

        <!-- Kotak 3 (Rata-rata Hadir - Data Otomatis & Sejajar) -->
        @php
            // Menghitung persentase kehadiran khusus minggu ini
            $awalMinggu = \Carbon\Carbon::now()->startOfWeek();
            $akhirMinggu = \Carbon\Carbon::now()->endOfWeek();
            
            // Ambil total seluruh rekapan absen minggu ini (pakai parameter created_at atau tanggal)
            $totalAbsenMingguIni = \App\Models\Kehadiran::whereBetween('created_at', [$awalMinggu, $akhirMinggu])->count();
            
            // Ambil hanya yang statusnya "Hadir" atau "H"
            $totalHadirMingguIni = \App\Models\Kehadiran::whereBetween('created_at', [$awalMinggu, $akhirMinggu])
                ->where(function($query) {
                    $query->where('status', 'Hadir')
                          ->orWhere('status', 'H');
                })->count();
                
            // Hitung persen (Pencegahan error pembagian dengan nol)
            $persentaseHadir = $totalAbsenMingguIni > 0 ? round(($totalHadirMingguIni / $totalAbsenMingguIni) * 100) : 0;
        @endphp
        <div class="bg-white rounded-[1.5rem] p-6 border border-gray-100 flex flex-col justify-between shadow-sm hover:shadow-md transition">
            <div class="flex justify-between items-start">
                <h3 class="font-bold text-gray-500">Rata-rata Hadir</h3>
                <!-- Elemen ghaib penyeimbang tinggi (pengganti icon panah) -->
                <div class="w-8 h-8"></div>
            </div>
            <div class="mt-4">
                <h2 class="text-5xl font-extrabold text-gray-900 tracking-tight">{{ $persentaseHadir }}<span class="text-3xl font-bold text-gray-400 ml-1">%</span></h2>
                <div class="flex items-center gap-2 mt-2 text-xs font-semibold text-gray-500">
                    Minggu ini (Senin - Jumat)
                </div>
            </div>
        </div>

       <!-- Kotak 4 (Absen Hari Ini - Data Otomatis & Sejajar) -->
        @php
            $hariIni = \Carbon\Carbon::today();
            
            // 1. Hitung total anak yang TIDAK HADIR hari ini (Sakit, Izin, Alpa)
            $absenHariIni = \App\Models\Kehadiran::whereDate('created_at', $hariIni)
                ->where(function($q) {
                    $q->whereIn('status', ['S', 'I', 'A', 'Sakit', 'Izin', 'Alpa']);
                })->count();

            // 2. Hitung khusus anak yang Izin / Sakit (karena butuh validasi surat)
            $perluValidasi = \App\Models\Kehadiran::whereDate('created_at', $hariIni)
                ->where(function($q) {
                    $q->whereIn('status', ['S', 'I', 'Sakit', 'Izin']);
                })->count();
        @endphp
        <div class="bg-white rounded-[1.5rem] p-6 border border-gray-100 flex flex-col justify-between shadow-sm hover:shadow-md transition">
            <div class="flex justify-between items-start">
                <h3 class="font-bold text-gray-500">Absen Hari Ini</h3>
                <!-- Elemen ghaib penyeimbang tinggi (pengganti icon panah) -->
                <div class="w-8 h-8"></div>
            </div>
            <div class="mt-4">
                <h2 class="text-5xl font-extrabold text-gray-900 tracking-tight">{{ $absenHariIni }}</h2>
                <div class="flex items-center gap-2 mt-2 text-[11px] font-bold text-orange-600 bg-orange-50 w-fit px-3 py-1.5 rounded-full border border-orange-100">
                    @if($perluValidasi > 0)
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        {{ $perluValidasi }} Perlu validasi surat
                    @else
                        <svg class="w-3.5 h-3.5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                        <span class="text-green-600">Semua surat tervalidasi</span>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Kotak 5 (Grafik Tren Kehadiran Mingguan) -->
        @php
            $now = \Carbon\Carbon::now();
            $startOfWeek = $now->copy()->startOfWeek(\Carbon\Carbon::MONDAY);
            
            $namaHari = ['S', 'S', 'R', 'K', 'J']; // Senin s/d Jumat
            $chartData = [];
            
            for ($i = 0; $i < 5; $i++) {
                $dateLoop = $startOfWeek->copy()->addDays($i);
                
                // 1. Ambil total seluruh rekapan absen pada tanggal tersebut
                $totalAbsen = \App\Models\Kehadiran::whereDate('created_at', $dateLoop)->count();
                
                // 2. Ambil total anak yang berstatus "Hadir" pada tanggal tersebut
                $totalHadir = \App\Models\Kehadiran::whereDate('created_at', $dateLoop)
                    ->where(function($q) {
                        $q->whereIn('status', ['H', 'Hadir']);
                    })->count();
                
                // 3. Hitung Persentase
                $persen = $totalAbsen > 0 ? round(($totalHadir / $totalAbsen) * 100) : 0;
                
                // 4. Cek Status Waktu (Masa Lalu, Hari Ini, atau Masa Depan)
                $isFuture = $dateLoop->isAfter($now->startOfDay()) && !$dateLoop->isSameDay($now);
                $isToday = $dateLoop->isSameDay($now);
                
                $chartData[] = [
                    'label' => $namaHari[$i],
                    'persen' => $persen,
                    'isFuture' => $isFuture,
                    'isToday' => $isToday
                ];
            }
        @endphp

        <div class="bg-white rounded-[1.5rem] p-6 border border-gray-100 shadow-sm md:col-span-2 hover:shadow-md transition flex flex-col justify-between">
            <h3 class="font-bold text-gray-900 mb-6">Tren Kehadiran (Mingguan)</h3>
            
            <!-- Area Grafik Bar -->
            <div class="flex items-end justify-between h-40 gap-3 sm:gap-6 mt-auto">
                @foreach($chartData as $data)
                    <div class="w-full flex flex-col items-center gap-3 group relative h-full justify-end">
                        
                        <!-- Tooltip Hover & Today -->
                        <div class="absolute -top-10 bg-gray-900 text-white text-[10px] font-bold px-2.5 py-1 rounded-lg transition-opacity duration-300 pointer-events-none z-10 {{ $data['isToday'] ? 'opacity-100 shadow-md' : 'opacity-0 group-hover:opacity-100' }}">
                            {{ $data['isFuture'] ? '-' : $data['persen'] . '%' }}
                        </div>
                        
                        <!-- Tiang Grafik -->
                        <div class="w-full bg-maarif-50/50 rounded-t-lg h-[120px] flex items-end relative overflow-hidden">
                            @if($data['isFuture'])
                                <!-- Desain Hari Esok (Kosong bergaris) -->
                                <div class="w-full rounded-t-lg h-full border-2 border-gray-200" style="background-image: repeating-linear-gradient(45deg, transparent, transparent 4px, #f3f4f6 4px, #f3f4f6 5px);"></div>
                            @else
                                <!-- Desain Hari Ini & Masa Lalu (Terisi) -->
                                <div class="w-full {{ $data['isToday'] ? 'bg-maarif-500 shadow-[0_-5px_15px_rgba(22,101,52,0.2)]' : 'bg-maarif-700' }} rounded-t-lg transition-all duration-1000 ease-out" 
                                     style="height: {{ $data['persen'] }}%;"></div>
                            @endif
                        </div>
                        
                        <!-- Label Nama Hari -->
                        <span class="text-xs font-black {{ $data['isToday'] ? 'text-gray-900' : 'text-gray-400' }}">
                            {{ $data['label'] }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>

       <!-- Kotak 6 (Riwayat Akses / Login Terakhir & GPS Tracker) -->
        @php
            // Deteksi Role
            $userRoles = auth()->check() && is_array(auth()->user()->role) ? auth()->user()->role : (is_string(auth()->user()->role) ? json_decode(auth()->user()->role, true) : []);
            $isAdmin = in_array('Admin', $userRoles ?? []) || in_array('Guru', $userRoles ?? []);
            
            // Mengambil 6 user yang terakhir kali aktif/login
            $recentLogins = \App\Models\User::orderBy('updated_at', 'desc')->limit(6)->get();
        @endphp

        @if($isAdmin)
        <div class="bg-white rounded-[1.5rem] p-6 border border-gray-100 shadow-sm md:col-span-2 hover:shadow-md transition flex flex-col h-full">
            <div class="flex justify-between items-center mb-5 shrink-0">
                <h3 class="font-bold text-gray-900">Riwayat Akses Terakhir</h3>
                <span class="flex items-center gap-1.5 text-[10px] font-bold text-green-700 bg-green-50 border border-green-200 px-2 py-1 rounded-md uppercase tracking-wider">
                    <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span> Live
                </span>
            </div>
            
            <div class="space-y-4 overflow-y-auto custom-scrollbar pr-2 flex-1 max-h-[180px]">
                @forelse($recentLogins as $user)
                    @php
                        // Ambil role pertama untuk pewarnaan Badge
                        $roleArr = is_array($user->role) ? $user->role : json_decode($user->role, true) ?? ['User'];
                        $primaryRole = $roleArr[0] ?? 'User';
                        
                        // Dinamika Warna Badge Role
                        $roleColor = match($primaryRole) {
                            'Admin' => 'bg-red-50 text-red-600 border-red-100',
                            'Guru' => 'bg-blue-50 text-blue-600 border-blue-100',
                            'Sekretaris' => 'bg-purple-50 text-purple-600 border-purple-100',
                            'Siswa' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
                            default => 'bg-gray-50 text-gray-600 border-gray-100'
                        };

                        // 🌟 LOGIKA LACAK LOKASI (Hanya cari data jika rolenya Siswa)
                        $siswaData = null;
                        if($primaryRole === 'Siswa') {
                            // Mencari kecocokan antara Akun Login dan Biodata Siswa (Nama / NIS)
                            $siswaData = \App\Models\Siswa::where('nama_lengkap', $user->name)
                                        ->orWhere('nis', $user->email)
                                        ->first();
                        }
                    @endphp
                    <div class="flex items-center justify-between group border-b border-gray-50 pb-3 last:border-0 last:pb-0">
                        <div class="flex items-center gap-3 w-1/2 overflow-hidden">
                            <div class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center font-extrabold text-slate-600 text-sm border border-slate-100 group-hover:bg-maarif-50 group-hover:text-maarif-600 group-hover:border-maarif-100 transition-colors shrink-0">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <div class="truncate">
                                <h4 class="text-sm font-bold text-gray-800 group-hover:text-maarif-600 transition-colors truncate">{{ $user->name }}</h4>
                                <div class="text-[11px] text-gray-500 font-medium mt-0.5 truncate">{{ $user->email ?? 'ID: '.$user->id }}</div>
                            </div>
                        </div>
                        
                        <!-- Area Aksi & Status (Kanan) -->
                        <div class="flex items-center gap-3 sm:gap-4 shrink-0">
                            
                            <!-- 🌟 TOMBOL TRACKER GPS (Muncul jika Siswa punya koordinat GPS) -->
                            @if($siswaData && $siswaData->latitude && $siswaData->longitude)
                                <a href="https://www.google.com/maps/search/?api=1&query={{ $siswaData->latitude }},{{ $siswaData->longitude }}" target="_blank" class="hidden sm:flex items-center gap-1.5 bg-teal-50 hover:bg-teal-100 text-teal-700 border border-teal-200 px-2.5 py-1.5 rounded-lg transition" title="Buka Titik GPS Siswa">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    <span class="text-[10px] font-extrabold tracking-wide uppercase">Lacak</span>
                                </a>
                            @elseif($primaryRole === 'Siswa')
                                <span class="hidden sm:inline-block text-[10px] font-medium text-gray-400 italic">GPS Nonaktif</span>
                            @endif

                            <div class="text-right flex flex-col items-end gap-1">
                                <span class="text-[10px] font-extrabold px-2 py-0.5 rounded-md border {{ $roleColor }}">
                                    {{ $primaryRole }}
                                </span>
                                <span class="text-[11px] font-semibold text-gray-400">
                                    {{ $user->updated_at ? $user->updated_at->diffForHumans() : 'Baru saja' }}
                                </span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-6 text-sm text-gray-500 font-medium italic">Belum ada aktivitas terekam.</div>
                @endforelse
            </div>
        </div>
        @else
        <!-- Tampilan pengganti untuk Siswa/Sekretaris -->
        <div class="bg-gradient-to-br from-indigo-50 to-blue-50 rounded-[1.5rem] p-6 border border-indigo-100/50 shadow-sm md:col-span-2 flex flex-col items-center justify-center text-center h-full">
            <div class="w-14 h-14 bg-white shadow-sm text-indigo-500 rounded-2xl flex items-center justify-center mb-4 transform -rotate-6">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
            </div>
            <h3 class="font-extrabold text-indigo-900 text-lg mb-1">Si-Mandaka Workspace</h3>
            <p class="text-[13px] font-medium text-indigo-600/70 max-w-xs">Area statistik lanjutan dibatasi. Selamat beraktivitas dan gunakan sistem akademik dengan bijak.</p>
        </div>
        @endif
    </div>

    <!-- ======================================================= -->
    <!-- SISTEM POP-UP PENGUMUMAN (STYLE NOTIFICATION MODERN)    -->
    <!-- ======================================================= -->
    @php
        $popupData = ['is_active' => false];
        if(file_exists(storage_path('app/popup_dashboard.json'))) {
            $popupData = json_decode(file_get_contents(storage_path('app/popup_dashboard.json')), true);
        }
    @endphp

    @if($popupData['is_active'])
        <style>
            /* Trik SVG Inline untuk membuat garis bergelombang persis seperti di gambar */
            .bg-wavy-horizontal {
                background-image: url("data:image/svg+xml,%3Csvg width='24' height='12' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M0 6 Q 6 12 12 6 T 24 6' fill='none' stroke='%23e5e7eb' stroke-width='1'/%3E%3C/svg%3E");
                background-repeat: repeat-x;
                background-position: bottom;
                padding-bottom: 12px; /* Memberi ruang untuk gelombang */
            }
            .bg-wavy-vertical {
                background-image: url("data:image/svg+xml,%3Csvg width='12' height='24' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M6 0 Q 12 6 6 12 T 6 24' fill='none' stroke='%23e5e7eb' stroke-width='1.5'/%3E%3C/svg%3E");
                background-repeat: repeat-y;
                background-position: center;
            }
        </style>
        
        <div id="dashboard-popup" class="fixed inset-0 z-[200] flex items-center justify-center bg-gray-900/10 backdrop-blur-[2px] transition-opacity duration-300 opacity-0 hidden">
            
            <div class="relative bg-white w-full max-w-[32rem] mx-4 rounded-xl shadow-[0_8px_30px_rgb(0,0,0,0.08)] border border-gray-200 transform scale-95 transition-transform duration-300 popup-content">
                
                <!-- HEADER (Judul & Subjudul) -->
                <div class="px-6 pt-5 bg-wavy-horizontal relative">
                    <h3 class="text-[17px] font-bold text-gray-900 leading-tight">{{ $popupData['judul'] }}</h3>
                    @php
                        // Memecah teks dari textarea berdasarkan enter (baris baru)
                        $lines = array_filter(array_map('trim', explode("\n", $popupData['isi'])));
                        $count = count($lines);
                    @endphp
                    <p class="text-sm text-gray-500 mt-1 pb-2">Anda memiliki {{ $count }} pembaruan baru.</p>
                    
                    <!-- Icon Inbox (Sekaligus tombol Close) -->
                    <button onclick="closeDashboardPopup()" class="absolute top-5 right-5 p-1 text-slate-500 hover:text-slate-800 transition-colors" title="Tutup Notifikasi">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                    </button>
                </div>
                
                <!-- KONTEN TIMELINE NOTIFIKASI -->
                <div class="px-6 py-6 max-h-[60vh] overflow-y-auto custom-scrollbar relative bg-white rounded-b-xl">
                    <!-- Garis Vertikal Bergelombang di Belakang -->
                    <div class="absolute left-[41px] top-10 bottom-12 w-3 bg-wavy-vertical z-0"></div>
                    
                    <div class="space-y-6">
                        @php
                            // Format Icon sesuai gambar referensi
                            $icons = [
                                ['text' => 'text-orange-500', 'border' => 'border-orange-200', 'svg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>'],
                                ['text' => 'text-blue-500', 'border' => 'border-blue-200', 'svg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>'],
                                ['text' => 'text-green-500', 'border' => 'border-green-300', 'svg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>'],
                                ['text' => 'text-yellow-500', 'border' => 'border-yellow-300', 'svg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>']
                            ];
                            $timeLabels = ['Baru saja', '2 jam yang lalu', '1 hari yang lalu', '3 hari yang lalu', '1 minggu yang lalu'];
                        @endphp
                        
                        @foreach($lines as $index => $line)
                            @php 
                                $icon = $icons[$index % 4];
                                $time = $timeLabels[$index % 5] ?? 'Baru saja';
                                
                                // Memisahkan Judul & Deskripsi
                                $parts = explode(':', $line, 2);
                                $itemTitle = count($parts) > 1 ? $parts[0] : 'Pembaruan Fitur';
                                $itemDesc = count($parts) > 1 ? $parts[1] : $line;
                            @endphp
                            
                            <div class="relative flex items-start gap-5 bg-white">
                                <!-- Lingkaran Icon -->
                                <div class="w-10 h-10 rounded-full bg-white border {{ $icon['border'] }} {{ $icon['text'] }} flex items-center justify-center shrink-0 z-10">
                                    <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $icon['svg'] !!}</svg>
                                </div>
                                <!-- Teks Konten -->
                                <div class="flex-1 pt-0.5">
                                    <div class="flex justify-between items-start gap-2">
                                        <h4 class="text-[15px] font-semibold text-slate-900 leading-tight">{{ trim($itemTitle) }}</h4>
                                        <span class="text-[13px] text-slate-500 whitespace-nowrap">{{ $time }}</span>
                                    </div>
                                    <p class="text-[14px] text-slate-500 mt-1 leading-snug">{{ trim($itemDesc) }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const pop = document.getElementById('dashboard-popup');
                const popContent = pop.querySelector('.popup-content');
                
                if (pop) {
                    pop.classList.remove('hidden');
                    // Munculkan dengan animasi CSS
                    setTimeout(() => {
                        pop.classList.remove('opacity-0');
                        popContent.classList.remove('scale-95');
                        popContent.classList.add('scale-100');
                    }, 50);
                }

                // Logika Timer Menutup Otomatis
                @if($popupData['durasi'] > 0)
                    let timeLeft = {{ $popupData['durasi'] }};
                    const countdown = setInterval(() => {
                        timeLeft--;
                        if(timeLeft <= 0) {
                            clearInterval(countdown);
                            closeDashboardPopup();
                        }
                    }, 1000); 
                @endif
            });

            function closeDashboardPopup() {
                const pop = document.getElementById('dashboard-popup');
                const popContent = pop.querySelector('.popup-content');
                if(pop) {
                    pop.classList.add('opacity-0');
                    popContent.classList.remove('scale-100');
                    popContent.classList.add('scale-95');
                    setTimeout(() => {
                        pop.classList.add('hidden');
                    }, 300);
                }
            }
        </script>
    @endif
@endsection