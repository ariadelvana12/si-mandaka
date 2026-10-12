<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Ruang MACA | Si-Mandaka</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen antialiased selection:bg-gray-900 selection:text-white">

    <div class="w-full max-w-md px-6">
        
        <!-- Tombol Kembali -->
        <a href="/" class="inline-flex items-center gap-2 text-sm font-medium text-gray-500 hover:text-gray-900 transition-colors mb-8">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Portal
        </a>

        <div class="bg-white rounded-3xl p-8 border border-gray-200 shadow-sm">
            
            <!-- Header Login -->
            <div class="text-center mb-8">
                <div class="w-14 h-14 bg-gray-900 rounded-2xl flex items-center justify-center mx-auto mb-5 shadow-md">
                    <!-- Icon Bel / Ruang MACA -->
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5 10v4a2 2 0 002 2h2l4 4V4L9 8H7a2 2 0 00-2 2z"></path></svg>
                </div>
                <h1 class="text-2xl font-extrabold text-gray-900 mb-1">Ruang MACA</h1>
                <p class="text-sm font-medium text-gray-500">Pusat kendali bel dan jadwal otomatis.</p>
            </div>

            <!-- Pesan Error (Jika gagal login) -->
            @if(session('error'))
                <div class="mb-6 p-3 bg-red-50 border border-red-100 text-red-600 rounded-xl text-sm font-medium text-center">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Form Login -->
            <form action="{{ url('/ruang-maca/proses-login') }}" method="POST" class="space-y-5">
                @csrf
                
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Email atau Username</label>
                    <input type="text" name="identitas" placeholder="Masukkan identitas..." required autofocus
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-300 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-gray-900 focus:border-gray-900 outline-none transition-all text-sm">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Kata Sandi</label>
                    <input type="password" name="password" placeholder="••••••••" required 
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-300 bg-gray-50 focus:bg-white focus:ring-2 focus:ring-gray-900 focus:border-gray-900 outline-none transition-all text-sm">
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full bg-gray-900 text-white font-bold py-3 rounded-xl hover:bg-gray-800 active:scale-[0.98] transition-all flex justify-center items-center gap-2">
                        Masuk Sistem
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </button>
                </div>
            </form>

        </div>

        <!-- Footer Bawah Login -->
        <p class="text-center text-xs font-medium text-gray-400 mt-8">
            &copy; 2026 SMK Ma'arif Cicalengka
        </p>

    </div>

</body>
</html>