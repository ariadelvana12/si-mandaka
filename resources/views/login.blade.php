<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - Si-Mandaka</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        maarif: { 50: '#f0fdf4', 100: '#dcfce7', 600: '#16a34a', 700: '#15803d', 800: '#166534', 900: '#14532d' }
                    },
                    fontFamily: { sans: ['Inter', 'sans-serif'] }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gray-50 text-gray-900 antialiased min-h-screen flex items-center justify-center p-4">

    <div class="max-w-4xl w-full bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden flex flex-col md:flex-row min-h-[500px]">
        
        <!-- Bagian Form (Kiri) -->
        <div class="w-full md:w-1/2 p-8 sm:p-12 flex flex-col justify-center">
            
            <a href="/" class="flex items-center gap-2 font-bold text-lg mb-10 w-fit">
                <div class="w-8 h-8 bg-maarif-700 rounded-lg flex items-center justify-center">
                    <span class="text-white text-xs">SM</span>
                </div>
                Si-Mandaka
            </a>

            <h2 class="text-2xl font-bold text-gray-900 mb-2">Selamat Datang</h2>
            <p class="text-gray-500 text-sm mb-8">Silakan masuk menggunakan akun yang telah terdaftar.</p>

            <!-- ID loginForm ditambahkan di sini, action dan method dihapus karena pakai JS -->
            <form id="loginForm" class="space-y-5">
                
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="email">Email / NIP / NISN</label>
                    <input type="text" id="email" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-maarif-600 focus:ring-2 focus:ring-maarif-100 outline-none transition bg-gray-50 focus:bg-white" placeholder="Masukkan ID Anda" required>
                </div>

                <div>
                    <div class="flex justify-between items-center mb-1.5">
                        <label class="block text-sm font-semibold text-gray-700" for="password">Kata Sandi</label>
                        <button type="button" onclick="toggleModal('forgotModal')" class="text-xs font-semibold text-maarif-600 hover:text-maarif-700 focus:outline-none">
                            Lupa sandi?
                        </button>
                    </div>
                    
                    <div class="relative">
                        <input type="password" id="password" class="w-full px-4 py-3 pr-12 rounded-xl border border-gray-200 focus:border-maarif-600 focus:ring-2 focus:ring-maarif-100 outline-none transition bg-gray-50 focus:bg-white" placeholder="••••••••" required>
                        <button type="button" id="togglePassword" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 focus:outline-none">
                            <svg id="eyeIcon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            <svg id="eyeOffIcon" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a10.05 10.05 0 015.458-5.98M19.728 9.272C20.842 10.119 21.733 11.163 22.542 12c-1.274 4.057-5.064 7-9.542 7a10.063 10.063 0 01-3.417-.59m-5.83-5.83a3 3 0 004.243 4.243m-4.243-4.243A3.001 3.001 0 0115.257 9.743m-4.243 4.243L19 19m-4.243-4.243l-4.243-4.243m4.243 4.243L8.5 7.5m5.5 2.5a3 3 0 00-4.243 4.243"></path></svg>
                        </button>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" id="remember" class="w-4 h-4 text-maarif-600 rounded border-gray-300 focus:ring-maarif-600">
                    <label for="remember" class="text-sm text-gray-600 font-medium cursor-pointer">Ingat saya</label>
                </div>

                <!-- Tombol Submit dengan Elemen Loading -->
                <button type="submit" id="submitBtn" class="w-full bg-gray-900 text-white font-semibold py-3 rounded-xl hover:bg-gray-800 transition mt-2 flex items-center justify-center gap-2 relative">
                    <span id="btnText">Masuk ke Sistem</span>
                    <svg id="btnSpinner" class="animate-spin h-5 w-5 text-white hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </button>
            </form>

            <p class="text-center text-sm text-gray-500 mt-8 font-medium">
                Belum punya akun? <a href="/register" class="text-maarif-600 hover:text-maarif-700 font-semibold">Daftar di sini</a>
            </p>
        </div>

        <!-- Bagian Branding (Kanan) -->
        <div class="w-full md:w-1/2 bg-maarif-800 p-8 sm:p-12 text-white flex flex-col justify-between relative overflow-hidden hidden md:flex">
            <div class="relative z-10">
                <span class="bg-white/20 px-3 py-1 rounded-full text-xs font-semibold backdrop-blur-sm">Portal Akademik</span>
            </div>
            <div class="relative z-10 mt-auto">
                <h3 class="text-2xl font-bold mb-3 leading-snug">Sistem terpusat untuk <br>kemudahan administrasi.</h3>
                <p class="text-maarif-100 text-sm">Pastikan Anda tidak membagikan detail login Anda kepada siapa pun demi keamanan data sekolah.</p>
            </div>
            <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 bg-maarif-600 rounded-full blur-3xl opacity-60"></div>
            <div class="absolute bottom-0 left-0 -ml-16 -mb-16 w-48 h-48 bg-maarif-900 rounded-full blur-2xl opacity-80"></div>
        </div>
    </div>

    <!-- CUSTOM POP-UP MODAL LUPA SANDI -->
    <div id="forgotModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-gray-900/60 backdrop-blur-sm px-4">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-sm p-6 transform transition-all relative">
            <div class="mx-auto flex items-center justify-center h-14 w-14 rounded-full bg-blue-50 mb-4">
                <svg class="h-8 w-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div class="text-center mb-6">
                <h3 class="text-xl font-bold text-gray-900 mb-2">Lupa Kata Sandi?</h3>
                <p class="text-sm text-gray-500 font-medium">Silakan hubungi Admin Sekolah (Tata Usaha) untuk melakukan reset kata sandi Anda demi menjaga keamanan data internal.</p>
            </div>
            <button onclick="toggleModal('forgotModal')" class="w-full bg-gray-900 hover:bg-gray-800 text-white font-semibold py-3 rounded-xl transition duration-200">
                Saya Mengerti
            </button>
            <button onclick="toggleModal('forgotModal')" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
    </div>

    <!-- Script JavaScript -->
    <script>
        // Script Mata
        const togglePasswordBtn = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');
        const eyeOffIcon = document.getElementById('eyeOffIcon');

        togglePasswordBtn.addEventListener('click', function () {
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            eyeIcon.classList.toggle('hidden');
            eyeOffIcon.classList.toggle('hidden');
        });

        // Script Modal
        function toggleModal(modalID) {
            const modal = document.getElementById(modalID);
            modal.classList.toggle('hidden');
        }

        // Script Simulasi Login dengan Loading
        const loginForm = document.getElementById('loginForm');
        const submitBtn = document.getElementById('submitBtn');
        const btnText = document.getElementById('btnText');
        const btnSpinner = document.getElementById('btnSpinner');

        loginForm.addEventListener('submit', function(e) {
            e.preventDefault(); // Mencegah form melakukan POST ke server

            // Memicu Efek Loading
            submitBtn.disabled = true;
            submitBtn.classList.add('opacity-80', 'cursor-not-allowed');
            btnText.innerText = 'Mengautentikasi...';
            btnSpinner.classList.remove('hidden');

            // Simulasi loading selama 1.5 detik lalu pindah ke halaman Dashboard
            setTimeout(() => {
                window.location.href = '/dashboard';
            }, 1500);
        });
    </script>
</body>
</html>