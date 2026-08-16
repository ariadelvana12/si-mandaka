<!DOCTYPE html>
<html lang="id" class="{{ session('tema') === 'dark' ? 'dark' : '' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Si-Mandaka') - SMK Ma'arif Cicalengka</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            darkMode: 'class', // Wajib ada agar Tailwind mendeteksi kelas 'dark' di tag HTML
            theme: {
                extend: {
                    colors: { maarif: { 50: '#f0fdf4', 100: '#dcfce7', 600: '#16a34a', 700: '#15803d', 800: '#166534', 900: '#14532d' } },
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] }
                }
            }
        }
    </script>
    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 5px; height: 5px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        .rotate-180 { transform: rotate(180deg); }
    </style>
</head>
<!-- Tambahkan warna latar gelap (dark:bg-gray-900) agar berubah saat saklar ditekan -->
<body class="bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-gray-200 antialiased overflow-hidden flex h-screen transition-colors duration-300">

    <!-- Overlay Mobile -->
    <div id="sidebarOverlay" onclick="toggleSidebar()" class="fixed inset-0 bg-gray-900/50 z-20 hidden lg:hidden backdrop-blur-sm transition-opacity"></div>

    <!-- Panggil File Sidebar -->
    @include('components.sidebar')

    <!-- Wrapper Konten Utama -->
    <main class="flex-1 flex flex-col h-screen overflow-hidden relative bg-gray-50/50 dark:bg-gray-800/50 transition-colors duration-300">
        
        <!-- Panggil File Navbar/Header -->
        @include('components.navbar')

        <!-- Area Konten Dinamis -->
        <div class="flex-1 overflow-y-auto custom-scrollbar p-4 sm:p-6 lg:p-8">
            
            @yield('content')

            <footer class="mt-10 mb-4 text-center">
                <p class="text-xs font-semibold text-gray-400">&copy; 2026 SMK Ma'arif Cicalengka. Dikembangkan oleh Tim IT internal.</p>
            </footer>
        </div>
    </main>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('-translate-x-full');
            document.getElementById('sidebarOverlay').classList.toggle('hidden');
        }
        function toggleSubmenu(submenuId, iconId) {
            document.getElementById(submenuId).classList.toggle('hidden');
            document.getElementById(iconId).classList.toggle('rotate-180');
        }
    </script>
</body>
</html>