<!-- Sidebar E-Rapor (Tema Terang / Light Mode Si-Mandaka) -->
<aside id="erapor-sidebar" class="w-64 bg-white flex flex-col transition-transform duration-300 ease-in-out fixed inset-y-0 left-0 z-50 md:relative md:translate-x-0 transform -translate-x-full border-r border-gray-200 h-full">
    
    <!-- Logo & Brand -->
    <div class="h-16 flex items-center px-6 border-b border-gray-100 shrink-0">
        <div class="w-8 h-8 bg-maarif-700 rounded-lg flex items-center justify-center text-white font-bold mr-3 shadow-sm">ER</div>
        <span class="font-extrabold text-lg tracking-tight text-gray-900">E-Rapor</span>
    </div>
    
    <!-- Daftar Menu -->
    <div class="p-4 flex-1 overflow-y-auto custom-scrollbar space-y-1">
        
        <!-- ============================================== -->
        <!-- 🌟 MENU KHUSUS ADMIN E-RAPOR -->
        <!-- ============================================== -->
        @if(isset($role) && $role == 'admin')
        
            <!-- MENU UTAMA -->
            <p class="px-3 text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2 mt-2">Menu Utama</p>
            
            <a href="/e-rapor/dashboard" class="flex items-center gap-3 px-3 py-2.5 rounded-xl mb-1 transition-colors {{ request()->is('e-rapor/dashboard') ? 'bg-maarif-50 text-maarif-700 font-semibold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 font-medium group' }}">
                <svg class="w-5 h-5 {{ request()->is('e-rapor/dashboard') ? '' : 'text-gray-400 group-hover:text-gray-900' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                <span class="text-sm">Dashboard</span>
            </a>
            
            <a href="/e-rapor/pengguna" class="flex items-center gap-3 px-3 py-2.5 rounded-xl mb-1 transition-colors {{ request()->is('e-rapor/pengguna') ? 'bg-maarif-50 text-maarif-700 font-semibold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 font-medium group' }}">
                <svg class="w-5 h-5 {{ request()->is('e-rapor/pengguna') ? '' : 'text-gray-400 group-hover:text-gray-900' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                <span class="text-sm">Data Pengguna</span>
            </a>

            <!-- MENU UMUM -->
            <p class="px-3 text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2 mt-6">Menu Umum</p>
            <a href="/e-rapor/tahun-ajaran" class="flex items-center gap-3 px-3 py-2.5 rounded-xl mb-1 transition-colors {{ request()->is('e-rapor/tahun-ajaran') ? 'bg-maarif-50 text-maarif-700 font-semibold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 font-medium group' }}">
                <svg class="w-5 h-5 {{ request()->is('e-rapor/tahun-ajaran') ? '' : 'text-gray-400 group-hover:text-gray-900' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                <span class="text-sm">Data Tahun Ajaran</span>
            </a>
            <a href="/e-rapor/mata-pelajaran" class="flex items-center gap-3 px-3 py-2.5 rounded-xl mb-1 transition-colors {{ request()->is('e-rapor/mata-pelajaran') ? 'bg-maarif-50 text-maarif-700 font-semibold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 font-medium group' }}">
                <svg class="w-5 h-5 {{ request()->is('e-rapor/mata-pelajaran') ? '' : 'text-gray-400 group-hover:text-gray-900' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477-4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                <span class="text-sm">Data Mata Pelajaran</span>
            </a>
            <a href="/e-rapor/ekstrakurikuler" class="flex items-center gap-3 px-3 py-2.5 rounded-xl mb-1 transition-colors {{ request()->is('e-rapor/ekstrakurikuler') ? 'bg-maarif-50 text-maarif-700 font-semibold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 font-medium group' }}">
                <svg class="w-5 h-5 {{ request()->is('e-rapor/ekstrakurikuler') ? '' : 'text-gray-400 group-hover:text-gray-900' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                <span class="text-sm">Data Ekstrakurikuler</span>
            </a>
            <a href="/e-rapor/kelas" class="flex items-center gap-3 px-3 py-2.5 rounded-xl mb-1 transition-colors {{ request()->is('e-rapor/kelas') ? 'bg-maarif-50 text-maarif-700 font-semibold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 font-medium group' }}">
                <svg class="w-5 h-5 {{ request()->is('e-rapor/kelas') ? '' : 'text-gray-400 group-hover:text-gray-900' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                <span class="text-sm">Data Kelas</span>
            </a>
            <a href="/e-rapor/guru" class="flex items-center gap-3 px-3 py-2.5 rounded-xl mb-1 transition-colors {{ request()->is('e-rapor/guru') ? 'bg-maarif-50 text-maarif-700 font-semibold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 font-medium group' }}">
                <svg class="w-5 h-5 {{ request()->is('e-rapor/guru') ? '' : 'text-gray-400 group-hover:text-gray-900' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path></svg>
                <span class="text-sm">Data Guru</span>
            </a>
            <a href="/e-rapor/siswa" class="flex items-center gap-3 px-3 py-2.5 rounded-xl mb-1 transition-colors {{ request()->is('e-rapor/siswa') ? 'bg-maarif-50 text-maarif-700 font-semibold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 font-medium group' }}">
                <svg class="w-5 h-5 {{ request()->is('e-rapor/siswa') ? '' : 'text-gray-400 group-hover:text-gray-900' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                <span class="text-sm">Data Siswa</span>
            </a>
            <a href="/e-rapor/kehadiran" class="flex items-center gap-3 px-3 py-2.5 rounded-xl mb-1 transition-colors {{ request()->is('e-rapor/kehadiran') ? 'bg-maarif-50 text-maarif-700 font-semibold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 font-medium group' }}">
                <svg class="w-5 h-5 {{ request()->is('e-rapor/kehadiran') ? '' : 'text-gray-400 group-hover:text-gray-900' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                <span class="text-sm">Data Kehadiran</span>
            </a>

            <!-- MENU KO-KURIKULER -->
            <p class="px-3 text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2 mt-6">Menu Ko-Kurikuler</p>
            <a href="/e-rapor/dimensi" class="flex items-center gap-3 px-3 py-2.5 rounded-xl mb-1 transition-colors {{ request()->is('e-rapor/dimensi') ? 'bg-maarif-50 text-maarif-700 font-semibold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 font-medium group' }}">
                <svg class="w-5 h-5 {{ request()->is('e-rapor/dimensi') ? '' : 'text-gray-400 group-hover:text-gray-900' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z"></path></svg>
                <span class="text-sm">Dimensi Profil</span>
            </a>
            <a href="/e-rapor/kegiatan" class="flex items-center gap-3 px-3 py-2.5 rounded-xl mb-1 transition-colors {{ request()->is('e-rapor/kegiatan') ? 'bg-maarif-50 text-maarif-700 font-semibold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 font-medium group' }}">
                <svg class="w-5 h-5 {{ request()->is('e-rapor/kegiatan') ? '' : 'text-gray-400 group-hover:text-gray-900' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                <span class="text-sm">Data Kegiatan</span>
            </a>
            <a href="/e-rapor/kelompok" class="flex items-center gap-3 px-3 py-2.5 rounded-xl mb-1 transition-colors {{ request()->is('e-rapor/kelompok*') ? 'bg-maarif-50 text-maarif-700 font-semibold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 font-medium group' }}">
                <svg class="w-5 h-5 text-gray-400 group-hover:text-gray-900 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                <span class="text-sm">Kelompok Kokurikuler</span>
            </a>

            <!-- MENU RAPOR -->
            <p class="px-3 text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2 mt-6">Menu Rapor</p>
            <a href="/e-rapor/leger" class="flex items-center gap-3 px-3 py-2.5 rounded-xl mb-1 transition-colors {{ request()->is('e-rapor/leger*') ? 'bg-maarif-50 text-maarif-700 font-semibold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 font-medium group' }}">
                <svg class="w-5 h-5 {{ request()->is('e-rapor/leger*') ? '' : 'text-gray-400 group-hover:text-gray-900' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                <span class="text-sm">Leger Nilai</span>
            </a>
            <a href="/e-rapor/cetakrapor" class="flex items-center gap-3 px-3 py-2.5 rounded-xl mb-1 transition-colors {{ request()->is('e-rapor/cetakrapor*') ? 'bg-maarif-50 text-maarif-700 font-semibold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 font-medium group' }}">
                <svg class="w-5 h-5 {{ request()->is('e-rapor/cetakrapor*') ? '' : 'text-gray-400 group-hover:text-gray-900' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4h10z"></path></svg>
                <span class="text-sm">Cetak Rapor</span>
            </a>
            
            <!-- MENU RAPOR PKL -->
            <a href="#" class="flex items-center gap-3 px-3 py-2.5 text-gray-300 cursor-not-allowed rounded-xl mb-1 mt-2 font-medium">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                <span class="text-sm">Rapor PKL</span>
                <span class="ml-auto bg-gray-100 text-[9px] font-bold px-2 py-0.5 rounded text-gray-400 border border-gray-200">SOON</span>
            </a>

            <!-- MENU PENGATURAN -->
           <p class="px-3 text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2 mt-6">Menu Pengaturan</p>
            <a href="{{ route('erapor.admin.pengaturan') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl mb-4 transition-colors {{ request()->routeIs('erapor.admin.pengaturan*') ? 'bg-maarif-50 text-maarif-700 font-semibold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 font-medium group' }}">
                <svg class="w-5 h-5 transition-colors {{ request()->routeIs('erapor.admin.pengaturan*') ? '' : 'text-gray-400 group-hover:text-gray-900' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                <span class="text-sm">Pengaturan</span>
            </a>
            
        @endif

        <!-- ============================================== -->
        <!-- 🌟 MENU KHUSUS GURU MATA PELAJARAN -->
        <!-- ============================================== -->
        @if(isset($role) && $role == 'guru')
            <p class="px-3 text-[10px] font-bold text-gray-400 uppercase tracking-wider mt-2 mb-2">Tugas Mengajar</p>
            
            <!-- Dashboard -->
            <a href="/e-rapor/dashboard" class="flex items-center gap-3 px-3 py-2.5 rounded-xl mb-1 transition-colors {{ request()->is('e-rapor/dashboard') ? 'bg-maarif-50 text-maarif-700 font-semibold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 font-medium group' }}">
                <svg class="w-5 h-5 {{ request()->is('e-rapor/dashboard') ? '' : 'text-gray-400 group-hover:text-gray-900' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                <span class="text-sm">Dashboard</span>
            </a>
            
            <!-- Tujuan Pembelajaran -->
            <a href="/e-rapor/tujuan-pembelajaran" class="flex items-center gap-3 px-3 py-2.5 rounded-xl mb-1 transition-colors {{ request()->is('e-rapor/tujuan-pembelajaran*') ? 'bg-maarif-50 text-maarif-700 font-semibold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 font-medium group' }}">
                <svg class="w-5 h-5 {{ request()->is('e-rapor/tujuan-pembelajaran*') ? '' : 'text-gray-400 group-hover:text-gray-900' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                <span class="text-sm">Tujuan Pembelajaran</span>
            </a>

            <!-- Penilaian Akhir -->
            <a href="/e-rapor/penilaian-akhir" class="flex items-center gap-3 px-3 py-2.5 rounded-xl mb-1 transition-colors {{ request()->is('e-rapor/penilaian-akhir*') ? 'bg-maarif-50 text-maarif-700 font-semibold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 font-medium group' }}">
                <svg class="w-5 h-5 {{ request()->is('e-rapor/penilaian-akhir*') ? '' : 'text-gray-400 group-hover:text-gray-900' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span class="text-sm">Penilaian Akhir</span>
            </a>
        @endif

        <!-- ============================================== -->
        <!-- 🌟 MENU KHUSUS WALI KELAS (DIPERBARUI) -->
        <!-- ============================================== -->
        @if(isset($is_walikelas) && $is_walikelas)
            <p class="px-3 text-[10px] font-bold text-gray-400 uppercase tracking-wider mt-6 mb-2">Tugas Wali Kelas</p>
            
            <!-- DROPDOWN KELOLA WALAS -->
            <div>
                @php
                    // 🌟 MODIFIKASI: DROPDOWN TETAP TERBUKA JIKA LAGI DI HALAMAN EKSKUL
                    $isWalasActive = request()->is('e-rapor/walas/*') || request()->routeIs('erapor.pembina.ekskul*');
                @endphp
                <button onclick="toggleSubmenu('submenu-walas', 'icon-walas')" class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl mb-1 transition-colors {{ $isWalasActive ? 'bg-maarif-50 text-maarif-700 font-semibold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 font-medium group' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 {{ $isWalasActive ? '' : 'text-gray-400 group-hover:text-gray-900' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        <span class="text-sm">Kelola Walas</span>
                    </div>
                    <!-- Ikon Panah -->
                    <svg id="icon-walas" class="w-4 h-4 transition-transform duration-200 {{ $isWalasActive ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
            
                <!-- Isi Submenu -->
                <ul id="submenu-walas" class="{{ $isWalasActive ? 'block' : 'hidden' }} overflow-hidden transition-all duration-300 mt-1 space-y-1 border-l-2 border-gray-100 ml-5 pl-2 mb-2">
                    <li><a href="/e-rapor/walas/kokurikuler" class="block px-3 py-2 text-xs rounded-lg {{ request()->is('e-rapor/walas/kokurikuler*') ? 'text-maarif-700 font-bold bg-maarif-50' : 'text-gray-500 font-medium hover:text-gray-900 hover:bg-gray-50' }} transition-colors">Kokurikuler</a></li>
                    
                    <!-- 🌟 1. LINK UNTUK WALI KELAS (MAPPING SISWA) -->
                    <li><a href="{{ route('erapor.walas.ekskul') }}" class="block px-3 py-2 text-xs rounded-lg {{ request()->routeIs('erapor.walas.ekskul*') ? 'text-maarif-700 font-bold bg-maarif-50' : 'text-gray-500 font-medium hover:text-gray-900 hover:bg-gray-50' }} transition-colors">Mapping Ekstrakurikuler</a></li>
                    
                    <!-- 🌟 2. LINK UNTUK PEMBINA (INPUT NILAI) -->
                    <li><a href="{{ route('erapor.pembina.ekskul') }}" class="block px-3 py-2 text-xs rounded-lg {{ request()->routeIs('erapor.pembina.ekskul*') ? 'text-maarif-700 font-bold bg-maarif-50' : 'text-gray-500 font-medium hover:text-gray-900 hover:bg-gray-50' }} transition-colors">Nilai Ekskul (Pembina)</a></li>
                    
                    <li><a href="/e-rapor/walas/siswa" class="block px-3 py-2 text-xs rounded-lg {{ request()->is('e-rapor/walas/siswa') ? 'text-maarif-700 font-bold bg-maarif-50' : 'text-gray-500 font-medium hover:text-gray-900 hover:bg-gray-50' }} transition-colors">Data Siswa</a></li>
                    <li><a href="/e-rapor/walas/ketidakhadiran" class="block px-3 py-2 text-xs rounded-lg {{ request()->is('e-rapor/walas/ketidakhadiran') ? 'text-maarif-700 font-bold bg-maarif-50' : 'text-gray-500 font-medium hover:text-gray-900 hover:bg-gray-50' }} transition-colors">Ketidakhadiran</a></li>
                    <li><a href="/e-rapor/walas/catatan" class="block px-3 py-2 text-xs rounded-lg {{ request()->is('e-rapor/walas/catatan') ? 'text-maarif-700 font-bold bg-maarif-50' : 'text-gray-500 font-medium hover:text-gray-900 hover:bg-gray-50' }} transition-colors">Catatan Kelas</a></li>
                </ul>
            </div>

        
            <!-- CETAK LEGER -->
            <a href="{{ route('erapor.walas.leger') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl mb-1 transition-colors {{ request()->routeIs('erapor.walas.leger*') ? 'bg-maarif-50 text-maarif-700 font-semibold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900 font-medium group' }}">
                <svg class="w-5 h-5 {{ request()->routeIs('erapor.walas.leger*') ? '' : 'text-gray-400 group-hover:text-gray-900' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                <span class="text-sm">Cetak Leger</span>
            </a>

            <!-- CETAK RAPOR -->
            <a href="/e-rapor/walas/cetak-rapor" class="flex items-center gap-3 px-3 py-2.5 text-gray-500 hover:bg-gray-50 hover:text-gray-900 rounded-xl mb-1 transition-colors font-medium group">
                <svg class="w-5 h-5 text-gray-400 group-hover:text-gray-900 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4h10z"></path></svg>
                <span class="text-sm">Cetak Rapor</span>
            </a>
        @endif

    </div>

    <!-- Tombol Keluar Sistem -->
    <div class="p-4 border-t border-gray-100 shrink-0 bg-white">
        <form action="/e-rapor/logout" method="POST">
            @csrf
            <button type="submit" class="flex items-center gap-3 w-full px-3 py-2 text-red-500 hover:bg-red-50 hover:text-red-600 font-semibold rounded-xl transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                <span class="text-sm">Keluar Sistem</span>
            </button>
        </form>
    </div>
</aside>

<!-- SCRIPT UNTUK DROPDOWN MENU WALI KELAS -->
<script>
    function toggleSubmenu(menuId, iconId) {
        const menu = document.getElementById(menuId);
        const icon = document.getElementById(iconId);
        
        if (menu.classList.contains('hidden')) {
            menu.classList.remove('hidden');
            icon.classList.add('rotate-180');
        } else {
            menu.classList.add('hidden');
            icon.classList.remove('rotate-180');
        }
    }
</script>