<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\CheckActiveSession;
use App\Http\Middleware\CheckUserRole;
use App\Http\Middleware\EnsureUserExists;
use App\Http\Middleware\RateLimitByRole;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'check.session' => CheckActiveSession::class,
            'check.role' => CheckUserRole::class,
            'ensure.user' => EnsureUserExists::class,
            'rate.limit' => RateLimitByRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })
    ->create();
