<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Si-Mandaka | SMK Ma'arif Cicalengka</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        maarif: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            600: '#16a34a',
                            700: '#15803d',
                            800: '#166534',
                            900: '#14532d',
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui', '-apple-system', 'BlinkMacSystemFont', 'Segoe UI', 'Roboto', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gray-50 text-gray-900 antialiased flex flex-col min-h-screen">

    <nav class="w-full py-6 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto flex justify-between items-center">
        <div class="flex items-center gap-2 font-bold text-xl tracking-tight text-gray-900">
            <div class="w-8 h-8 bg-maarif-700 rounded flex items-center justify-center">
                <span class="text-white text-sm">SM</span>
            </div>
            Si-Mandaka
        </div>
        <div class="flex items-center gap-4">
            @auth
                <a href="/dashboard" class="text-sm font-medium bg-maarif-700 text-white px-5 py-2 rounded-full hover:bg-maarif-800 transition">Ke Dashboard</a>
            @else
                <a href="/login" class="text-sm font-medium text-gray-600 hover:text-gray-900 transition">Masuk</a>
                <a href="/register" class="text-sm font-medium bg-gray-900 text-white px-5 py-2 rounded-full hover:bg-gray-800 transition">Daftar</a>
            @endauth
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-20 flex-grow">
        
        <div class="mb-12 max-w-3xl">
            <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight text-gray-900 mb-6 leading-tight">
                Manajemen data sekolah, <br>
                <span class="text-gray-400">sekarang jauh lebih rapi.</span>
            </h1>
            <p class="text-lg text-gray-600 font-medium">
                Sistem informasi satu pintu untuk SMK Ma'arif Cicalengka. Dirancang untuk menyederhanakan pekerjaan administrasi dan akademik.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 auto-rows-[minmax(180px,auto)]">
            
            <!-- 🌟 Card 1: Si-Mandaka Utama -->
            <a href="{{ auth()->check() ? url('/dashboard') : url('/login') }}" class="lg:col-span-2 lg:row-span-2 bg-maarif-800 rounded-3xl p-8 sm:p-10 flex flex-col justify-between overflow-hidden group hover:bg-maarif-900 transition-colors cursor-pointer">
                <div>
                    <div class="bg-white/10 w-12 h-12 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    </div>
                    <h2 class="text-3xl font-bold text-white mb-4 leading-tight group-hover:text-gray-100 transition-colors">Satu sistem untuk <br>seluruh data.</h2>
                    <p class="text-maarif-100 text-base max-w-md opacity-90">
                        Integrasi data induk siswa, mutasi, hingga kepegawaian dalam satu platform.
                    </p>
                </div>
            </a>

            <!-- 🌟 Card 2: Presensi -->
            <a href="{{ auth()->check() ? url('/presensi') : url('/login') }}" class="lg:col-span-2 bg-white rounded-3xl p-8 border border-gray-200 hover:border-gray-300 hover:bg-gray-50 transition-colors cursor-pointer group">
                <div class="flex items-start justify-between">
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Presensi Harian</h3>
                        <p class="text-gray-500 text-sm max-w-sm">Pemantauan absensi siswa secara real-time.</p>
                    </div>
                    <div class="bg-gray-50 p-3 rounded-xl border border-gray-100 group-hover:bg-white transition-colors">
                        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>
                <div class="mt-8 flex gap-2">
                    <div class="h-2 w-full bg-maarif-600 rounded-full"></div>
                    <div class="h-2 w-1/4 bg-gray-200 rounded-full"></div>
                    <div class="h-2 w-1/12 bg-gray-300 rounded-full"></div>
                </div>
                <div class="mt-3 flex text-xs font-medium text-gray-500 gap-4">
                    <span class="text-gray-900">Hadir 85%</span>
                    <span>Izin 10%</span>
                    <span>Alpa 5%</span>
                </div>
            </a>

            <!-- 🌟 Card 3: E-Rapor -->
            <a href="{{ auth()->check() ? url('/e-rapor/dashboard') : url('/e-rapor/login') }}" class="bg-gray-50 rounded-3xl p-8 flex flex-col justify-between group hover:bg-gray-100 transition-colors border border-gray-200">
                <div class="bg-white w-10 h-10 rounded-full flex items-center justify-center mb-6 border border-gray-200 group-hover:border-gray-300 transition-colors">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-900 mb-1">E-Rapor</h3>
                    <p class="text-gray-500 text-sm">Pengelolaan nilai akademik siswa.</p>
                </div>
            </a>

            <!-- 🌟 Card 4: Ruang MACA -->
            <a href="{{ auth()->check() ? url('/ruang-maca') : url('/ruang-maca/login') }}" class="bg-gray-900 text-white rounded-3xl p-8 flex flex-col justify-between group hover:bg-gray-800 transition-colors border border-gray-800">
                <div class="bg-gray-800 w-10 h-10 rounded-full flex items-center justify-center mb-6 border border-gray-700">
                    <svg class="w-5 h-5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5 10v4a2 2 0 002 2h2l4 4V4L9 8H7a2 2 0 00-2 2z"></path></svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-white mb-1">Ruang MACA</h3>
                    <p class="text-gray-400 text-sm">Pengaturan bel dan jadwal otomatis.</p>
                </div>
            </a>

        </div>
    </main>

    <!-- Footer Minimalis -->
    <footer class="py-8 text-center">
        <p class="text-sm font-medium text-gray-500 mb-1">
            Dikembangkan oleh Mohammad Aria Delvana &bull; Powered by Gemini
        </p>
        <p class="text-xs text-gray-400">&copy; 2026 SMK Ma'arif Cicalengka.</p>
    </footer>

</body>
</html>