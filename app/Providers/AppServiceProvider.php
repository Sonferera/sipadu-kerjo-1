<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
// use Illuminate\Support\Facades\URL; // <--- 1. TAMBAHKAN INI

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // --- 2. TAMBAHKAN BARIS INI ---
        // Memaksa Laravel men-generate link HTTPS (Cocok untuk Ngrok)
        // URL::forceScheme('https');
    }
}