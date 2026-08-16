<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar - Si-Mandaka</title>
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

    <!-- Konten Utama Register -->
    <div class="max-w-4xl w-full bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden flex flex-col md:flex-row flex-col-reverse min-h-[500px]">
        
        <!-- Bagian Branding (Kiri) -->
        <div class="w-full md:w-1/2 bg-gray-900 p-8 sm:p-12 text-white flex flex-col justify-between relative overflow-hidden hidden md:flex">
            <div class="relative z-10">
                <a href="/" class="flex items-center gap-2 font-bold text-lg w-fit text-white">
                    <div class="w-8 h-8 bg-maarif-600 rounded-lg flex items-center justify-center text-white text-xs">SM</div>
                    Si-Mandaka
                </a>
            </div>
            
            <div class="relative z-10 mt-auto">
                <h3 class="text-2xl font-bold mb-3 leading-snug">Mari bergabung bersama <br>ekosistem digital kami.</h3>
                <p class="text-gray-400 text-sm">Pembuatan akun baru akan melalui proses verifikasi otomatis untuk memastikan validitas data.</p>
            </div>

            <div class="absolute bottom-0 right-0 -mr-16 -mb-16 w-64 h-64 bg-maarif-800 rounded-full blur-3xl opacity-40"></div>
        </div>

        <!-- Bagian Form (Kanan) -->
        <div class="w-full md:w-1/2 p-8 sm:p-12 flex flex-col justify-center">
            
            <a href="/" class="flex md:hidden items-center gap-2 font-bold text-lg mb-8 w-fit">
                <div class="w-8 h-8 bg-maarif-700 rounded-lg flex items-center justify-center text-white text-xs">SM</div>
                Si-Mandaka
            </a>

            <h2 class="text-2xl font-bold text-gray-900 mb-2">Buat Akun</h2>
            <p class="text-gray-500 text-sm mb-6">Lengkapi data di bawah ini untuk pendaftaran.</p>

            <form id="registerForm" class="space-y-4">
                
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="name">Nama Lengkap</label>
                    <input type="text" id="name" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-maarif-600 focus:ring-2 focus:ring-maarif-100 outline-none transition bg-gray-50 focus:bg-white" placeholder="Contoh: Budi Santoso" required autocomplete="off">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="email">Alamat Email Akses</label>
                    <input type="email" id="email" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-gray-100 text-gray-500 cursor-not-allowed outline-none" placeholder="Otomatis terisi" readonly required>
                    <p class="text-xs text-gray-400 mt-1">*Email ini akan digunakan untuk login sistem.</p>
                </div>

                <!-- Kata Sandi -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="password">Kata Sandi</label>
                    <div class="relative">
                        <input type="password" id="password" class="w-full px-4 py-2.5 pr-12 rounded-xl border border-gray-200 focus:border-maarif-600 focus:ring-2 focus:ring-maarif-100 outline-none transition bg-gray-50 focus:bg-white" placeholder="••••••••" required>
                        <button type="button" onclick="togglePassword('password', 'eyePass', 'eyeOffPass')" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 focus:outline-none">
                            <svg id="eyePass" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            <svg id="eyeOffPass" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a10.05 10.05 0 015.458-5.98M19.728 9.272C20.842 10.119 21.733 11.163 22.542 12c-1.274 4.057-5.064 7-9.542 7a10.063 10.063 0 01-3.417-.59m-5.83-5.83a3 3 0 004.243 4.243m-4.243-4.243A3.001 3.001 0 0115.257 9.743m-4.243 4.243L19 19m-4.243-4.243l-4.243-4.243m4.243 4.243L8.5 7.5m5.5 2.5a3 3 0 00-4.243 4.243"></path></svg>
                        </button>
                    </div>
                </div>

                <!-- Ulangi Sandi -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="password_confirmation">Ulangi Sandi</label>
                    <div class="relative">
                        <input type="password" id="password_confirmation" class="w-full px-4 py-2.5 pr-12 rounded-xl border border-gray-200 focus:border-maarif-600 focus:ring-2 focus:ring-maarif-100 outline-none transition bg-gray-50 focus:bg-white" placeholder="••••••••" required>
                        <button type="button" onclick="togglePassword('password_confirmation', 'eyeConf', 'eyeOffConf')" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 focus:outline-none">
                            <svg id="eyeConf" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            <svg id="eyeOffConf" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a10.05 10.05 0 015.458-5.98M19.728 9.272C20.842 10.119 21.733 11.163 22.542 12c-1.274 4.057-5.064 7-9.542 7a10.063 10.063 0 01-3.417-.59m-5.83-5.83a3 3 0 004.243 4.243m-4.243-4.243A3.001 3.001 0 0115.257 9.743m-4.243-4.243L19 19m-4.243-4.243l-4.243-4.243m4.243 4.243L8.5 7.5m5.5 2.5a3 3 0 00-4.243 4.243"></path></svg>
                        </button>
                    </div>
                </div>

                <button type="submit" id="submitBtn" class="w-full bg-maarif-600 text-white font-semibold py-3 rounded-xl hover:bg-maarif-700 transition mt-4 flex items-center justify-center gap-2 relative">
                    <span id="btnText">Daftar Sekarang</span>
                    <svg id="btnSpinner" class="animate-spin h-5 w-5 text-white hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </button>
            </form>

            <p class="text-center text-sm text-gray-500 mt-6 font-medium">
                Sudah punya akun? <a href="/login" class="text-gray-900 hover:underline font-bold">Masuk di sini</a>
            </p>
        </div>
    </div>

    <!-- CUSTOM POP-UP MODAL BERHASIL DAFTAR -->
    <div id="successModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-gray-900/60 backdrop-blur-sm px-4">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-sm p-6 transform transition-all relative text-center">
            
            <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100 mb-4">
                <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            
            <h3 class="text-2xl font-bold text-gray-900 mb-2">Pendaftaran Berhasil!</h3>
            <p class="text-sm text-gray-500 font-medium mb-6">
                Akun Anda telah tersimpan. Silakan simpan dan gunakan email <br> <span id="registeredEmail" class="font-bold text-maarif-700 mt-1 inline-block"></span> <br> untuk melakukan login ke dalam sistem.
            </p>
            
            <button onclick="closeModal('successModal')" class="w-full bg-maarif-600 hover:bg-maarif-700 text-white font-semibold py-3 rounded-xl transition duration-200">
                Tutup
            </button>
        </div>
    </div>

    <!-- SCRIPT LOGIKA FORM -->
    <script>
        // --- 1. Fungsi Toggle Show/Hide Password ---
        // Dibuat lebih dinamis agar bisa dipakai di banyak input sekaligus
        function togglePassword(inputId, eyeIconId, eyeOffIconId) {
            const input = document.getElementById(inputId);
            const eyeIcon = document.getElementById(eyeIconId);
            const eyeOffIcon = document.getElementById(eyeOffIconId);

            if (input.type === 'password') {
                input.type = 'text';
                eyeIcon.classList.add('hidden');
                eyeOffIcon.classList.remove('hidden');
            } else {
                input.type = 'password';
                eyeIcon.classList.remove('hidden');
                eyeOffIcon.classList.add('hidden');
            }
        }

        // --- 2. Script Auto-Generate Email ---
        const nameInput = document.getElementById('name');
        const emailInput = document.getElementById('email');
        const registeredEmailDisplay = document.getElementById('registeredEmail');
        
        let currentRandomNumber = ''; 

        nameInput.addEventListener('input', function() {
            if(this.value.trim().length > 0) {
                if(!currentRandomNumber) {
                    currentRandomNumber = Math.floor(10000 + Math.random() * 90000); 
                }
                emailInput.value = `${currentRandomNumber}@simandaka.app`;
            } else {
                emailInput.value = '';
                currentRandomNumber = '';
            }
        });

        // --- 3. Script Submit & Pop-Up ---
        const registerForm = document.getElementById('registerForm');
        const submitBtn = document.getElementById('submitBtn');
        const btnText = document.getElementById('btnText');
        const btnSpinner = document.getElementById('btnSpinner');

        registerForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const pass = document.getElementById('password').value;
            const passConf = document.getElementById('password_confirmation').value;
            if(pass !== passConf) {
                alert("Kata sandi dan ulangi sandi tidak cocok!");
                return;
            }

            submitBtn.disabled = true;
            submitBtn.classList.add('opacity-80', 'cursor-not-allowed');
            btnText.innerText = 'Memproses...';
            btnSpinner.classList.remove('hidden');

            setTimeout(() => {
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-80', 'cursor-not-allowed');
                btnText.innerText = 'Daftar Sekarang';
                btnSpinner.classList.add('hidden');
                
                registeredEmailDisplay.innerText = emailInput.value;

                document.getElementById('successModal').classList.remove('hidden');
                
                // Pastikan tipe input kembali ke password setelah reset
                document.getElementById('password').type = 'password';
                document.getElementById('password_confirmation').type = 'password';
                // Kembalikan ikon mata ke semula
                document.getElementById('eyePass').classList.remove('hidden');
                document.getElementById('eyeOffPass').classList.add('hidden');
                document.getElementById('eyeConf').classList.remove('hidden');
                document.getElementById('eyeOffConf').classList.add('hidden');

                registerForm.reset();
                emailInput.value = '';
                currentRandomNumber = ''; 
            }, 2000);
        });

        function closeModal(modalID) {
            document.getElementById(modalID).classList.add('hidden');
        }
    </script>
</body>
</html>