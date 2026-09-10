<!-- Navbar Atas E-Rapor -->
<header class="h-16 bg-white border-b border-gray-100 flex items-center justify-between px-4 sm:px-6 lg:px-8 sticky top-0 z-30 shrink-0">
    
    <!-- Bagian Kiri (Hamburger & Breadcrumb) -->
    <div class="flex items-center gap-4">
        <!-- Tombol Hamburger Menu -->
        <button id="mobile-menu-btn" class="md:hidden text-gray-500 hover:text-gray-900 transition-colors focus:outline-none">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
        </button>
        
        <div class="hidden sm:flex items-center text-sm">
            <span class="text-gray-400 font-medium">Menu Utama</span>
            <svg class="w-4 h-4 mx-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            <span class="font-bold text-gray-900">@yield('title', 'Dashboard')</span>
        </div>
        <h1 class="font-bold text-[15px] text-gray-900 tracking-tight sm:hidden">E-Rapor</h1>
    </div>

    <!-- Bagian Kanan (Badge, Profil, Logout) -->
    <div class="flex items-center gap-5">
        
        <!-- Label TA Aktif -->
        <div class="hidden sm:flex items-center gap-1.5 px-3 py-1.5 bg-green-50 border border-green-200 text-green-700 rounded-full text-xs font-bold">
            <div class="w-1.5 h-1.5 bg-green-500 rounded-full"></div>
            TA: (Ganjil)
        </div>

        <!-- Ikon Notifikasi -->
        <button class="relative text-gray-400 hover:text-gray-600 transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
            <span class="absolute top-0.5 right-0.5 w-2 h-2 bg-red-500 border border-white rounded-full"></span>
        </button>

        <div class="hidden sm:block h-6 w-px bg-gray-200"></div>

        <!-- Info User -->
        <div class="flex items-center gap-3">
            <div class="text-right hidden md:block">
                <p class="text-sm font-bold text-gray-900 leading-tight">
                    {{ auth()->user()->name ?? 'Pengguna' }}
                </p>
                <p class="text-[11px] text-gray-500 font-medium mt-0.5">{{ auth()->user()->email ?? auth()->user()->username ?? 'Terverifikasi' }}</p>
            </div>
            
            <!-- Avatar Bulat -->
            @php
                $inisial = auth()->check() && auth()->user()->name ? strtoupper(substr(auth()->user()->name, 0, 2)) : 'ER';
            @endphp
            <div class="w-9 h-9 rounded-full bg-maarif-700 text-white flex items-center justify-center font-bold text-xs shadow-sm">
                {{ $inisial }}
            </div>
        </div>
        
        <!-- Ikon Logout Sederhana -->
        <form action="/e-rapor/logout" method="POST" class="shrink-0 m-0 flex items-center">
            @csrf
            <button type="submit" class="text-gray-400 hover:text-gray-700 transition-colors" title="Keluar E-Rapor">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
            </button>
        </form>
    </div>
</header>