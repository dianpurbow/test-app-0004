<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate; // Pastikan ini ada
use App\Models\User;                   // Pastikan ini ada
use Illuminate\Support\ServiceProvider;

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
        // Pastikan Anda hanya menambahkan blok kode ini:
        Gate::define('isAdmin', function(User $user) {
            return $user->role == 'admin';
        });
        // Pastikan kurung kurawal di atas (}) adalah penutup Gate::define, 
        // dan bukan penutup function boot()
    }
}