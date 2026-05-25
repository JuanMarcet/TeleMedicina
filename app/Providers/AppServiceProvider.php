<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Cache\RateLimiting\Limit;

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
        // Paginación con Bootstrap 4
        Paginator::defaultView('vendor.pagination.bootstrap-4');

        // Rate Limiting Global (60 peticiones por minuto por IP)
        RateLimiter::for('global', function ($request) {
            return Limit::perMinute(60)->by($request->ip());
        });

        // Ejemplo: limites distintos para usuarios autenticados (opcional)
        RateLimiter::for('user', function ($request) {
            return Limit::perMinute(30)->by(optional($request->user())->id ?: $request->ip());
        });

        RateLimiter::for('admin', function ($request) {
            return Limit::perMinute(100)->by(optional($request->user())->id ?: $request->ip());
        });
    }
}
