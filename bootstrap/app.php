<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'captain' => \App\Http\Middleware\Captain::class,
            'staff' => \App\Http\Middleware\Staff::class,
            'resident' => \App\Http\Middleware\Resident::class
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
