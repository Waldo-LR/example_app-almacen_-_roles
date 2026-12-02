<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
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
        // Sesiones 08-09: la regla en un solo lugar.
        // Vale para el componente Livewire y para el API.
        Gate::define('es-admin', function (User $user) {
            return $user->rol === 'admin';
        });
    }
}
