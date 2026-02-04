<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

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
        Gate::define('admin', function($user){
            return $user->peran==='admin';
        });
        Gate::define('petugas', function($user){
            return $user->peran==='petugas';
        });
        Gate::define('owner', function($user){
            return $user->peran==='owner';
        });
    }
}
