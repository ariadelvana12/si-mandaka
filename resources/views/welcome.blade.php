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
    <!-- Font Inter untuk tampilan yang lebih clean dan modern -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-900 antialiased selection:bg-maarif-600 selection:text-white relative">

    <!-- Navbar Minimalis dengan Logika Pintar -->
    <nav class="w-full py-6 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto flex justify-between items-center">
        <div class="flex items-center gap-2 font-bold text-xl tracking-tight text-gray-900">
            <div class="w-8 h-8 bg-maarif-700 rounded-lg flex items-center justify-center">
                <span class="text-white text-sm">SM</span>
            </div>
            Si-Mandaka
        </div>
        <div class="flex items-center gap-4">
            @auth
                <!-- Jika Pengguna Sudah Login -->
                <a href="/dashboard" class="text-sm font-semibold bg-maarif-700 text-white px-5 py-2.5 rounded-full hover:bg-maarif-800 transition shadow-sm">Ke Dashboard</a>
            @else
                <!-- Jika Pengguna Belum Login (Tamu) -->
                <a href="/login" class="text-sm font-semibold text-gray-600 hover:text-gray-900 transition">Masuk</a>
                <a href="/register" class="text-sm font-semibold bg-gray-900 text-white px-5 py-2.5 rounded-full hover:bg-gray-800 transition shadow-sm">Daftar</a>
            @endauth
        </div>
    </nav>

    <!-- Bento Grid Section -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-20">
        
        <!-- Header Sederhana (No AI Slop) -->
        <div class="mb-12 max-w-3xl">
            <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight text-gray-900 mb-6 leading-tight">
                Manajemen data sekolah, <br>
                <span class="text-gray-400">sekarang jauh lebih rapi.</span>
            </h1>
            <p class="text-lg text-gray-600 font-medium">
                Sistem informasi satu pintu untuk SMK Ma'arif Cicalengka. Dirancang untuk memudahkan pekerjaan Tata Usaha, Guru, dan memantau perkembangan Siswa.
            </p>
        </div>

        <!-- BENTO LAYOUT GRID -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 auto-rows-[minmax(180px,auto)]">
            
            <!-- Card 1: Main Highlight (Lebar & Tinggi) -->
            <div class="lg:col-span-2 lg:row-span-2 bg-maarif-800 rounded-[2rem] p-8 sm:p-10 flex flex-col justify-between relative overflow-hidden group">
                <div class="relative z-10">
                    <div class="bg-white/10 w-12 h-12 rounded-xl flex items-center justify-center backdrop-blur-md mb-6 border border-white/20">
                        <!-- Icon Minimalis -->
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    </div>
                    <h2 class="text-3xl font-bold text-white mb-4 leading-tight">Semua data <br>dalam satu sistem.</h2>
                    <p class="text-maarif-100 text-lg font-medium max-w-md">
                        Tidak ada lagi data yang tersebar di banyak file Excel. Mulai dari data induk siswa, mutasi, hingga kepegawaian ada di sini.
                    </p>
                </div>
                <!-- Dekorasi Background -->
                <div class="absolute -bottom-24 -right-24 w-80 h-80 bg-maarif-600 rounded-full blur-3xl opacity-50 group-hover:opacity-70 transition duration-700"></div>
            </div>

            <!-- Card 2: Presensi (Lebar) -->
            <div class="lg:col-span-2 bg-white rounded-[2rem] p-8 border border-gray-200 hover:border-gray-300 transition">
                <div class="flex items-start justify-between">
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Presensi Harian</h3>
                        <p class="text-gray-500 font-medium text-sm max-w-sm">
                            Rekap kehadiran siswa dan guru ter-update setiap hari. Mempermudah pelaporan ke wali kelas.
                        </p>
                    </div>
                    <div class="bg-gray-100 p-3 rounded-xl">
                        <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>
                <!-- Dummy Mini Chart/Stats -->
                <div class="mt-8 flex gap-2">
                    <div class="h-2 w-full bg-maarif-600 rounded-full"></div>
                    <div class="h-2 w-1/4 bg-gray-200 rounded-full"></div>
                    <div class="h-2 w-1/12 bg-red-400 rounded-full"></div>
                </div>
                <div class="mt-2 flex text-xs font-semibold text-gray-400 gap-4">
                    <span class="text-maarif-600">Hadir 85%</span>
                    <span>Izin 10%</span>
                    <span class="text-red-400">Alpa 5%</span>
                </div>
            </div>

            <!-- 🌟 Card 3: Nilai (Kotak) - TANPA TRANSISI, LANGSUNG KE LOGIN -->
            <a href="/e-rapor/login" class="bg-gray-100 rounded-[2rem] p-8 flex flex-col justify-between group hover:bg-emerald-50 hover:shadow-xl transition-all duration-300 cursor-pointer border border-transparent hover:border-emerald-200 relative overflow-hidden">
                <!-- Efek cahaya saat di-hover -->
                <div class="absolute -top-10 -right-10 w-32 h-32 bg-emerald-400 rounded-full blur-3xl opacity-0 group-hover:opacity-20 transition duration-500"></div>
                
                <div class="bg-white w-10 h-10 rounded-full flex items-center justify-center shadow-sm mb-6 group-hover:scale-110 group-hover:bg-emerald-600 transition-transform duration-300 relative z-10">
                    <svg class="w-5 h-5 text-gray-700 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                </div>
                <div class="relative z-10">
                    <h3 class="text-lg font-bold text-gray-900 mb-1 group-hover:text-emerald-700 transition-colors">E-Rapor</h3>
                    <p class="text-gray-500 font-medium text-sm group-hover:text-gray-700 transition-colors">Input nilai dari guru mapel langsung terkapitulasi.</p>
                </div>
            </a>

            <!-- Card 4: Keuangan/SPP (Kotak) -->
            <div class="bg-gray-900 text-white rounded-[2rem] p-8 flex flex-col justify-between">
                <div class="bg-gray-800 w-10 h-10 rounded-full flex items-center justify-center mb-6">
                    <svg class="w-5 h-5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-white mb-1">Administrasi</h3>
                    <p class="text-gray-400 font-medium text-sm">Pencatatan pembayaran SPP dan keuangan sekolah.</p>
                </div>
            </div>

        </div>
    </main>

    <!-- Footer Simple -->
    <footer class="border-t border-gray-200 mt-12 py-8 text-center">
        <p class="text-sm font-semibold text-gray-400">&copy; 2026 SMK Ma'arif Cicalengka. Dikembangkan secara internal.</p>
    </footer>

</body>
</html>