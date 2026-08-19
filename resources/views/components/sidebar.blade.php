<aside id="sidebar" class="bg-white w-[17rem] h-full border-r border-gray-200 flex flex-col absolute lg:relative z-30 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out shrink-0">
    <div class="h-20 flex items-center px-6 border-b border-gray-100 shrink-0">
        <div class="flex items-center gap-3 font-extrabold text-xl tracking-tight text-gray-900">
            <div class="w-9 h-9 bg-maarif-700 rounded-xl flex items-center justify-center shadow-sm">
                <span class="text-white text-sm">SM</span>
            </div>
            Si-Mandaka
        </div>
    </div>

    <nav class="flex-1 overflow-y-auto custom-scrollbar py-4 px-4 space-y-0.5 text-[13px] font-semibold text-gray-500 pb-10">
        
        @php
            // 🌟 DETEKSI PERAN (ROLE) USER YANG LOGIN
            $userRoles = auth()->check() && is_array(auth()->user()->role) ? auth()->user()->role : [];
            $isAdminOrGuru = in_array('Admin', $userRoles) || in_array('Guru', $userRoles);
            $isSekretaris = in_array('Sekretaris', $userRoles);
            $isSiswa = in_array('Siswa', $userRoles); // Tambahan deteksi Siswa
        @endphp

        <!-- ======================= -->
        <!-- MENU UTAMA (BISA DILIHAT SEMUA) -->
        <!-- ======================= -->
        <p class="px-3 text-[11px] font-extrabold text-gray-400 uppercase tracking-widest mb-2 mt-2">Menu Utama</p>
        
        <a href="/dashboard" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ Request::is('dashboard') || Request::is('/') ? 'bg-maarif-50 text-maarif-700' : 'hover:bg-gray-50 hover:text-gray-900' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg> Dashboard
        </a>

        <!-- ======================= -->
        <!-- HANYA ADMIN & GURU -->
        <!-- ======================= -->
        @if($isAdminOrGuru)
            <a href="/users" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ Request::is('users') ? 'bg-maarif-50 text-maarif-700' : 'hover:bg-gray-50 hover:text-gray-900' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg> Data Pengguna
            </a>

            <p class="px-3 text-[11px] font-extrabold text-gray-400 uppercase tracking-widest mb-2 mt-6">Menu Umum</p>
            
            <a href="/tahun-ajaran" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ Request::is('tahun-ajaran') ? 'bg-maarif-50 text-maarif-700' : 'hover:bg-gray-50 hover:text-gray-900' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg> Data Tahun Ajaran
            </a>
            
            <a href="/mata-pelajaran" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ Request::is('mata-pelajaran') ? 'bg-maarif-50 text-maarif-700' : 'hover:bg-gray-50 hover:text-gray-900' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg> Data Mata Pelajaran
            </a>
            
            <a href="/kelas" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ Request::is('kelas*') ? 'bg-maarif-50 text-maarif-700' : 'hover:bg-gray-50 hover:text-gray-900' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg> Data Kelas
            </a>
            <a href="/guru" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ Request::is('guru*') ? 'bg-maarif-50 text-maarif-700' : 'hover:bg-gray-50 hover:text-gray-900' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg> Data Guru
            </a>
        @endif

        <!-- ======================= -->
        <!-- MENU SISWA (BISA DILIHAT SEMUA) -->
        <!-- ======================= -->
        @if(!$isAdminOrGuru)
            <p class="px-3 text-[11px] font-extrabold text-gray-400 uppercase tracking-widest mb-2 mt-6">Menu Siswa</p>
        @endif

        <a href="/siswa" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ Request::is('siswa*') ? 'bg-maarif-50 text-maarif-700' : 'hover:bg-gray-50 hover:text-gray-900' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg> Data Siswa
        </a>

        <!-- 🌟 HANYA MUNCUL JIKA ADMIN, GURU, ATAU SEKRETARIS KELAS -->
        @if($isAdminOrGuru || $isSekretaris)
            <a href="/kehadiran" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ Request::is('kehadiran*') ? 'bg-maarif-50 text-maarif-700' : 'hover:bg-gray-50 hover:text-gray-900' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11.35 3.836c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m8.9-4.414c.376.023.75.05 1.124.08 1.131.094 1.976 1.057 1.976 2.192V16.5A2.25 2.25 0 0 1 18 18.75h-2.25m-7.5-10.5H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V18.75m-7.5-10.5h6.375c.621 0 1.125.504 1.125 1.125v9.375c0 .621-.504 1.125-1.125 1.125H6.375c-.621 0-1.125-.504-1.125-1.125V9.375c0-.621.504-1.125 1.125-1.125Z" /></svg> Data Kehadiran
            </a>
        @endif

        <!-- ======================= -->
        <!-- 🌟 HANYA SISWA & SEKRETARIS -->
        <!-- ======================= -->
        @if($isSiswa || $isSekretaris)
            <p class="px-3 text-[11px] font-extrabold text-gray-400 uppercase tracking-widest mb-2 mt-6">Akademik & Karir</p>
            
            <a href="/coming-soon" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition hover:bg-gray-50 hover:text-gray-900">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg> Data PKL
            </a>

            <a href="/coming-soon" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition hover:bg-gray-50 hover:text-gray-900">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg> Data US-1
            </a>

            <!-- Submenu AGIT/SNPMB untuk Siswa -->
            <div>
                <button onclick="toggleSubmenu('submenu-agit-siswa', 'icon-agit-siswa')" class="w-full flex items-center justify-between px-3 py-2.5 hover:bg-gray-50 hover:text-gray-900 rounded-xl transition focus:outline-none">
                    <div class="flex items-center gap-3"><svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"></path></svg> AGIT/SNPMB</div>
                    <svg id="icon-agit-siswa" class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div id="submenu-agit-siswa" class="hidden flex-col pl-11 pr-3 py-1 space-y-1">
                    <a href="/coming-soon" class="flex items-center gap-2 py-2 transition font-medium text-gray-500 hover:text-gray-900">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg> KIP
                    </a>
                    <a href="/coming-soon" class="flex items-center gap-2 py-2 transition font-medium text-gray-500 hover:text-gray-900">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"></path></svg> SNBP
                    </a>
                    <a href="/coming-soon" class="flex items-center gap-2 py-2 transition font-medium text-gray-500 hover:text-gray-900">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg> SNBT
                    </a>
                </div>
            </div>
        @endif

        <!-- ======================= -->
        <!-- HANYA ADMIN & GURU -->
        <!-- ======================= -->
        @if($isAdminOrGuru)
            <p class="px-3 text-[11px] font-extrabold text-gray-400 uppercase tracking-widest mb-2 mt-6">Menu Khusus</p>
            
            <a href="/alumni" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ Request::is('alumni*') ? 'bg-maarif-50 text-maarif-700' : 'hover:bg-gray-50 hover:text-gray-900' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg> Data Alumni
            </a>
            <a href="/pkl" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ Request::is('pkl*') ? 'bg-maarif-50 text-maarif-700' : 'hover:bg-gray-50 hover:text-gray-900' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg> Data PKL
            </a>
            <a href="/us-1" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ Request::is('us-1*') ? 'bg-maarif-50 text-maarif-700' : 'hover:bg-gray-50 hover:text-gray-900' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg> Data US-1
            </a>
            
            <div>
                <button onclick="toggleSubmenu('submenu-lms', 'icon-lms')" class="w-full flex items-center justify-between px-3 py-2.5 hover:bg-gray-50 hover:text-gray-900 rounded-xl transition focus:outline-none {{ Request::is('lms*') ? 'bg-gray-50 text-gray-900' : '' }}">
                    <div class="flex items-center gap-3"><svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg> LMS</div>
                    <svg id="icon-lms" class="w-4 h-4 transition-transform duration-200 {{ Request::is('lms*') ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div id="submenu-lms" class="flex-col pl-11 pr-3 py-1 space-y-1 {{ Request::is('lms*') ? 'flex' : 'hidden' }}">
                    <a href="/lms/portofolio" class="flex items-center gap-2 py-2 transition font-medium {{ Request::is('lms/portofolio') ? 'text-maarif-600 font-bold' : 'text-gray-500 hover:text-gray-900' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg> Portofolio & Penugasan
                    </a>
                </div>
            </div>

            <div>
                <button onclick="toggleSubmenu('submenu-agit', 'icon-agit')" class="w-full flex items-center justify-between px-3 py-2.5 hover:bg-gray-50 hover:text-gray-900 rounded-xl transition focus:outline-none {{ Request::is('agit*') ? 'bg-gray-50 text-gray-900' : '' }}">
                    <div class="flex items-center gap-3"><svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"></path></svg> AGIT/SNPMB</div>
                    <svg id="icon-agit" class="w-4 h-4 transition-transform duration-200 {{ Request::is('agit*') ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div id="submenu-agit" class="flex-col pl-11 pr-3 py-1 space-y-1 {{ Request::is('agit*') ? 'flex' : 'hidden' }}">
                    <a href="/agit/kip" class="flex items-center gap-2 py-2 transition font-medium {{ Request::is('agit/kip') ? 'text-maarif-600 font-bold' : 'text-gray-500 hover:text-gray-900' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg> KIP
                    </a>
                    <a href="/agit/snbp" class="flex items-center gap-2 py-2 transition font-medium {{ Request::is('agit/snbp') ? 'text-maarif-600 font-bold' : 'text-gray-500 hover:text-gray-900' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"></path></svg> SNBP
                    </a>
                    <a href="/agit/snbt" class="flex items-center gap-2 py-2 transition font-medium {{ Request::is('agit/snbt') ? 'text-maarif-600 font-bold' : 'text-gray-500 hover:text-gray-900' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg> SNBT
                    </a>
                </div>
            </div>

            <p class="px-3 text-[11px] font-extrabold text-gray-400 uppercase tracking-widest mb-2 mt-6">Menu Lanjutan</p>
            
            <a href="/pembagian-kelas" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ Request::is('pembagian-kelas') ? 'bg-maarif-50 text-maarif-700' : 'hover:bg-gray-50 hover:text-gray-900' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 14v6m-3-3h6M6 10h2a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v2a2 2 0 002 2zm10 0h2a2 2 0 002-2V6a2 2 0 00-2-2h-2a2 2 0 00-2 2v2a2 2 0 002 2zM6 20h2a2 2 0 002-2v-2a2 2 0 00-2-2H6a2 2 0 00-2 2v2a2 2 0 002 2z"></path></svg> Pembagian Kelas
            </a>
            <a href="/kelulusan" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ Request::is('kelulusan') ? 'bg-maarif-50 text-maarif-700' : 'hover:bg-gray-50 hover:text-gray-900' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg> Pengumuman Kelulusan
            </a>
            <a href="/perangkat-ajar" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition mb-4 {{ Request::is('perangkat-ajar') ? 'bg-maarif-50 text-maarif-700' : 'hover:bg-gray-50 hover:text-gray-900' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path></svg> Perangkat Ajar Guru
            </a>
        @endif
    </nav>

    <!-- BAGIAN BAWAH -->
    <div class="p-4 border-t border-gray-100 space-y-1 bg-gray-50/50 shrink-0">
        <!-- 1. Tombol Pengaturan -->
        <a href="/pengaturan" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition font-semibold text-[13px] {{ Request::is('pengaturan*') ? 'bg-maarif-50 text-maarif-700 font-bold' : 'text-gray-500 hover:bg-gray-100 hover:text-gray-900' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg> 
            Pengaturan
        </a>
        
        <!-- 2. Tombol Keluar / Logout -->
        <form method="POST" action="/logout">
            @csrf
            <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 text-red-500 hover:bg-red-50 hover:text-red-600 rounded-xl transition font-bold text-[13px]">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg> 
                Keluar Sistem
            </button>
        </form>
    </div>
</aside>