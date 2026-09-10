<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login E-Rapor - SMK Ma'arif Cicalengka</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { maarif: { 600: '#16a34a', 700: '#15803d', 800: '#166534' } },
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-50 font-sans antialiased min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
        <!-- Header Brand Khusus E-Rapor -->
        <div class="bg-maarif-700 p-8 text-center text-white relative">
            <div class="w-16 h-16 bg-white/10 rounded-2xl flex items-center justify-center mx-auto mb-3 backdrop-blur-md border border-white/20">
                <!-- Ikon Buku/Pendidikan -->
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477-4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
            </div>
            <h2 class="text-2xl font-extrabold tracking-wide">E-RAPOR</h2>
            <p class="text-xs text-green-100 font-medium mt-1">Sistem Penilaian SMK Ma'arif Cicalengka</p>
        </div>

        <!-- Form Login -->
        <div class="p-8">
            
            @if(session('error'))
                <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-600 text-xs font-bold rounded-xl text-center">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Action mengarah ke rute khusus E-Rapor -->
            <form action="/e-rapor/login" method="POST" class="space-y-5">
                @csrf
                
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Tahun Ajaran</label>
                    <select name="tahun_ajaran" class="w-full px-4 py-3 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-maarif-700 focus:ring-1 focus:ring-maarif-700 transition appearance-none bg-white cursor-pointer">
                        <!-- 🌟 Looping data Tahun Ajaran dari Database -->
                        @foreach($tahun_ajaran as $ta)
                            <option value="{{ $ta->id }}" {{ $ta->status == 'Aktif' ? 'selected' : '' }}>
                                {{ $ta->tahun }} - {{ $ta->semester }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <!-- 🌟 Label dan Placeholder sudah disesuaikan -->
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Email / Username</label>
                    <input type="text" name="identitas" placeholder="contoh: 84920@simandaka.app" class="w-full px-4 py-3 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-maarif-700 focus:ring-1 focus:ring-maarif-700 transition" required autofocus>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Password</label>
                    <input type="password" name="password" placeholder="••••••••" class="w-full px-4 py-3 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-maarif-700 focus:ring-1 focus:ring-maarif-700 transition" required>
                </div>

                <button type="submit" class="w-full py-3.5 bg-maarif-700 hover:bg-maarif-800 text-white font-bold rounded-xl text-sm transition shadow-lg shadow-maarif-700/30">
                    Masuk E-Rapor
                </button>
            </form>
            
            <div class="mt-6 text-center">
                <a href="/" class="text-xs font-bold text-maarif-700 hover:text-maarif-800 transition flex items-center justify-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Kembali ke Halaman Utama
                </a>
            </div>
        </div>
        
        <div class="px-8 py-4 bg-gray-50 border-t border-gray-100 text-center">
            <p class="text-[11px] text-gray-400 font-semibold">&copy; 2026 SMK Ma'arif Cicalengka</p>
        </div>
    </div>

</body>
</html>