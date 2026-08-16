<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Si-Mandaka SMK Ma'arif Cicalengka</title>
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
        <!-- Header Brand -->
        <div class="bg-maarif-700 p-8 text-center text-white relative">
            <div class="w-16 h-16 bg-white/10 rounded-2xl flex items-center justify-center mx-auto mb-3 backdrop-blur-md border border-white/20">
                <span class="text-2xl font-extrabold tracking-wider">SMK</span>
            </div>
            <h2 class="text-2xl font-extrabold">Si-Mandaka</h2>
            <p class="text-xs text-green-100 font-medium mt-1">Sistem Informasi SMK Ma'arif Cicalengka</p>
        </div>

        <!-- Form Login -->
        <div class="p-8">
            @if(session('success'))
                <div class="mb-4 p-3 bg-green-50 border border-green-200 text-green-700 text-xs font-bold rounded-xl">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-600 text-xs font-bold rounded-xl">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="/login" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Email / Username</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="contoh: 84920@simandaka.app" class="w-full px-4 py-3 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-maarif-700 focus:ring-1 focus:ring-maarif-700 transition" required autofocus>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Password</label>
                    <input type="password" name="password" placeholder="••••••••" class="w-full px-4 py-3 rounded-xl border border-gray-200 text-sm focus:outline-none focus:border-maarif-700 focus:ring-1 focus:ring-maarif-700 transition" required>
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="w-4 h-4 text-maarif-700 rounded border-gray-300">
                        <span class="text-xs font-semibold text-gray-600">Ingat Saya</span>
                    </label>
                </div>

                <button type="submit" class="w-full py-3.5 bg-maarif-700 hover:bg-maarif-800 text-white font-bold rounded-xl text-sm transition shadow-lg shadow-maarif-700/30">
                    Masuk ke Sistem
                </button>
            </form>
        </div>
        
        <div class="px-8 py-4 bg-gray-50 border-t border-gray-100 text-center">
            <p class="text-[11px] text-gray-400 font-semibold">&copy; 2026 SMK Ma'arif Cicalengka</p>
        </div>
    </div>

</body>
</html>