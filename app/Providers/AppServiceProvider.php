<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate; 
use App\Models\User; 

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Una sola definición que cubra ambos casos
        Gate::define('admin-access', function (User $user) {
            return $user->role === 'admin' 
                || $user->email === 'admin@gymbyte.com' 
                || $user->email === 'chrisadmin@gmail.com';
        });
    }
}