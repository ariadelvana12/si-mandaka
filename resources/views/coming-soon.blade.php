@extends('layouts.app')

@section('title', 'Dalam Pengembangan')

@section('content')
    <div class="flex flex-col items-center justify-center min-h-[75vh] px-4 text-center">
        <!-- Ilustrasi Animasi (Heroicons Gear/Wrench) -->
        <div class="relative w-32 h-32 mb-8">
            <div class="absolute inset-0 bg-blue-100 rounded-full animate-pulse"></div>
            <div class="absolute inset-0 flex items-center justify-center text-blue-600">
                <svg class="w-16 h-16 animate-[spin_4s_linear_infinite]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 1 1 0-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 0 1-1.44-4.282m3.102.069a18.03 18.03 0 0 1-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 0 1 8.835 2.535M10.34 6.66a23.847 23.847 0 0 0 8.835-2.535m0 0A23.74 23.74 0 0 0 18.795 3m.38 1.125a23.91 23.91 0 0 1 1.014 5.395m-1.014-8.81c-2.28 3.097-2.28 7.421 0 10.518m1.014-8.81c.21.65.378 1.314.504 1.99M16.5 12a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0Z" />
                </svg>
            </div>
        </div>

        <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 mb-3 tracking-tight">Segera Hadir!</h1>
        <p class="text-base sm:text-lg text-gray-500 font-medium max-w-lg mx-auto leading-relaxed">
            Mohon maaf, menu ini sedang dalam tahap pengembangan lebih lanjut. Kami sedang bekerja keras menyiapkan fitur terbaik untuk Anda.
        </p>

        <a href="javascript:history.back()" class="mt-8 inline-flex items-center gap-2 bg-gray-900 hover:bg-gray-800 text-white font-bold py-3 px-6 rounded-xl shadow-md transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 15L3 9m0 0l6-6M3 9h12a6 6 0 010 12h-3" /></svg>
            Kembali ke Halaman Sebelumnya
        </a>
    </div>
@endsection