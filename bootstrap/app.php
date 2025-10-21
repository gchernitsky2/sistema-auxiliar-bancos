<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Console\Scheduling\Schedule;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        //
    })
    ->withSchedule(function (Schedule $schedule) {
        // Generar rentas automáticamente el día 1 de cada mes a las 12:00 AM
        $schedule->command('rentas:generar-mensuales')
            ->monthlyOn(1, '00:00')
            ->timezone('America/Mexico_City');
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
