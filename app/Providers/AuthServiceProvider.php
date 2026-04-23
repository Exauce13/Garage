<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        #C'est la gate qui gère le superAdmin
        Gate::define('superAdmin', function (User $user) {
            return $user->statut === 'superAdmin';
        });
        #c'est la gate qui gère les employés
        Gate::define('employes', function (User $user) {
            return $user->statut === 'employes' || $user->role === 'superAdmin';
        });
    }
}
