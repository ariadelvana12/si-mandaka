<header class="h-20 bg-white/80 backdrop-blur-md border-b border-gray-200 flex items-center justify-between px-6 lg:px-10 z-10 sticky top-0 shrink-0">
    <div class="flex items-center gap-4">
        <button onclick="toggleSidebar()" class="lg:hidden p-2 -ml-2 text-gray-500 hover:text-gray-900 focus:outline-none bg-gray-50 rounded-lg">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path></svg>
        </button>
        
        <nav class="hidden sm:flex items-center text-sm font-medium text-gray-500 gap-2">
            <a href="#" class="hover:text-gray-900">Menu Utama</a>
            <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            <!-- Judul breadcrumb mengikuti halaman aktif -->
            <span class="text-gray-900 font-bold">@yield('title')</span>
        </nav>
    </div>

    <div class="flex items-center gap-4 sm:gap-6 shrink-0">
        
        <!-- INDIKATOR TAHUN AJARAN AKTIF -->
        @if(isset($tahunAktif) && $tahunAktif)
            <div class="hidden md:flex items-center gap-2 px-3 py-1.5 bg-green-50 border border-green-200 rounded-lg">
                <span class="relative flex h-2.5 w-2.5">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-green-500"></span>
                </span>
                <span class="text-xs font-bold text-green-700">TA: {{ $tahunAktif->nama_tahun }} ({{ $tahunAktif->semester }})</span>
            </div>
        @else
            <div class="hidden md:flex items-center gap-2 px-3 py-1.5 bg-red-50 border border-red-200 rounded-lg">
                <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                <span class="text-xs font-bold text-red-700">Tidak ada TA Aktif!</span>
            </div>
        @endif

        <button class="relative p-2 text-gray-400 hover:text-gray-600 bg-gray-50 rounded-full">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
            <span class="absolute top-1 right-1.5 w-2.5 h-2.5 bg-red-500 rounded-full border-2 border-white"></span>
        </button>
        
        <div class="h-8 w-px bg-gray-200 hidden sm:block"></div>
        
        <!-- PROFIL USER & TOMBOL LOGOUT -->
        @php
            $userName = auth()->check() ? auth()->user()->name : 'Admin';
            $userEmail = auth()->check() ? auth()->user()->email : 'admin@simandaka.app';
            
            // Ambil maksimal 2 huruf depan sebagai inisial
            $initials = collect(explode(' ', $userName))
                        ->map(fn($w) => strtoupper(substr($w, 0, 1)))
                        ->take(2)->implode('');
        @endphp
        
        <div class="flex items-center gap-2">
            <!-- Info Profil -->
            <div class="flex items-center gap-3 p-1.5 pr-3 rounded-full transition border border-transparent hover:bg-gray-50">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-bold text-gray-900 leading-tight">{{ $userName }}</p>
                    <p class="text-xs font-semibold text-gray-500">{{ $userEmail }}</p>
                </div>
                <div class="w-10 h-10 bg-maarif-700 rounded-full flex items-center justify-center shadow-sm border-2 border-white shrink-0">
                    <span class="text-white text-sm font-bold">{{ $initials }}</span>
                </div>
            </div>

            <div class="h-6 w-px bg-gray-200 hidden sm:block"></div>

            <!-- Form Tombol Logout -->
            <form action="{{ route('logout') }}" method="POST" class="inline m-0 p-0">
                @csrf
                <button type="submit" onclick="return confirm('Apakah Anda yakin ingin keluar dari sistem?');" class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-full transition-colors" title="Keluar">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                </button>
            </form>
        </div>
        
    </div>
</header>