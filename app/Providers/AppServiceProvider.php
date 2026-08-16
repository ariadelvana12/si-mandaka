<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View; // Tambahkan ini
use App\Models\TahunAjaran; // Tambahkan ini

class AppServiceProvider extends ServiceProvider
{
    public function register(): void { }

    public function boot(): void
    {
        // Bagikan data Tahun Ajaran Aktif ke semua tampilan (View)
        // Gunakan try-catch agar tidak error saat database masih kosong / baru di-migrate
        try {
            $tahunAktif = TahunAjaran::where('is_active', true)->first();
            View::share('tahunAktif', $tahunAktif);
        } catch (\Exception $e) {
            View::share('tahunAktif', null);
        }
    }
}