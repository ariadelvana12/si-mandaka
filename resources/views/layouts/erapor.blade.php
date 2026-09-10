<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') | E-Rapor Si-Mandaka</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        maarif: { 50: '#f0fdf4', 100: '#dcfce7', 500: '#22c55e', 600: '#16a34a', 700: '#15803d', 800: '#166534', 900: '#14532d' }
                    },
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] }
                }
            }
        }
    </script>
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-900 antialiased flex h-screen overflow-hidden">

    <!-- 🌟 LAYAR GELAP (MUNCUL SAAT MENU HP DIBUKA) -->
    <div id="sidebar-overlay" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-40 hidden transition-opacity md:hidden"></div>

    <!-- 🌟 INCLUDE SIDEBAR -->
    @include('layouts.erapor_sidebar')

    <!-- KONTEN KANAN WRAPPER -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden relative">
        
        <!-- 🌟 INCLUDE NAVBAR -->
        @include('layouts.erapor_navbar')

        <!-- Bagian Konten Scrollable -->
        <main class="flex-1 overflow-y-auto overflow-x-hidden bg-slate-50 relative">
            <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                @yield('content')
            </div>
        </main>
    </div>

    <!-- 🌟 SCRIPT HAMBURGER MENU -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const btn = document.getElementById('mobile-menu-btn');
            const sidebar = document.getElementById('erapor-sidebar');
            const overlay = document.getElementById('sidebar-overlay');

            function toggleSidebar() {
                // Geser menu masuk/keluar
                sidebar.classList.toggle('-translate-x-full');
                // Tampilkan/sembunyikan layar gelap
                overlay.classList.toggle('hidden');
            }

            // Jika tombol hamburger diklik
            if (btn) btn.addEventListener('click', toggleSidebar);
            
            // Jika area layar gelap diklik (untuk menutup menu)
            if (overlay) overlay.addEventListener('click', toggleSidebar);
        });
    </script>
</body>
</html>