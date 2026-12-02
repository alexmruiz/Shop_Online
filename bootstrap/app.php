<?php

use App\Http\Middleware\CheckRole;
use App\Http\Middleware\SetLocale;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->trustProxies(at: '*');
        $middleware->alias([
            'role' => CheckRole::class,
            'locale' => SetLocale::class,
        ]);
        $middleware->validateCsrfTokens(except: [
            'stripe/*',
            'internal/schedule',
            'internal/schedule/shop',
            'internal/schedule/currencies',
        ]);
    })

    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
