<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate; // Importante
use App\Models\User; // Importante

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Definimos quién tiene acceso de administrador
        Gate::define('admin-access', function (User $user) {
            return $user->role === 'admin';
        });
    }
}

