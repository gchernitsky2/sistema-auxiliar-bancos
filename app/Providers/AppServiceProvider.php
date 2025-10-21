<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\ConfiguracionLista;
use App\Models\Movimiento;
use App\Observers\ConfiguracionListaObserver;
use App\Observers\MovimientoObserver;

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
        // Configurar Carbon en español
        \Carbon\Carbon::setLocale('es');
        setlocale(LC_TIME, 'es_ES.UTF-8', 'es_ES', 'Spanish');

        // Registrar Observer para sincronización de tipos de movimiento
        ConfiguracionLista::observe(ConfiguracionListaObserver::class);

        // Registrar Observer para generación automática de honorarios
        Movimiento::observe(MovimientoObserver::class);
    }
}
