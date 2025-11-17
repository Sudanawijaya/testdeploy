<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL; // Wajib: Tambahkan ini

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Logika untuk memaksa HTTPS saat menggunakan tunnel/proxy
        if (config('app.env') !== 'local') {
            // Kita juga bisa menggunakan APP_ENV di sini, tapi config() lebih disukai
            URL::forceScheme('https');
        }
        
        // Alternatif spesifik untuk Localtunnel/Ngrok
        // if (str_contains(config('app.url'), 'loca.lt') || str_contains(config('app.url'), 'ngrok')) {
        //     URL::forceScheme('https');
        // }
    }
}