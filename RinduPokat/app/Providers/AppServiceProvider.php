<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate; 
use App\Models\User;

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
        // 2. Definisikan siapa yang boleh akses Admin
        Gate::define('access-admin', function (User $user) {
            return $user->role === 'admin';
        });

        // 3. Definisikan siapa yang boleh akses Kasir
        Gate::define('access-kasir', function (User $user) {
            return $user->role === 'kasir' || $user->role === 'admin';
        });
    }
}
