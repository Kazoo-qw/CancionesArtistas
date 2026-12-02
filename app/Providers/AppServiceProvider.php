<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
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
        // El nombre visible de la app sale de config/app.php (APP_NAME del .env).
        // Se comparte con TODAS las vistas para que layouts y partials lo lean
        // desde un solo origen, sin repetir el texto a mano (View::share, PDF 2.5).
        View::share('appName', config('app.name'));

        // Las páginas usan AdminLTE 3 (Bootstrap 4), así que la paginación
        // debe generar las clases .page-item / .page-link de Bootstrap.
        Paginator::useBootstrapFour();
    }
}
