<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Filament\Facades\Filament;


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

    public function boot()
    {
        URL::forceRootUrl(config('app.url'));

        // Opcional: fuerza el esquema si usas HTTPS en producción
        if (app()->environment('production')) {
            URL::forceScheme('https'); // o 'https' si tienes certificado válido
        }
    }
}
