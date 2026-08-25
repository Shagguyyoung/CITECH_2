<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\RedirectIfNotAuthenticated;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: [
            __DIR__.'/../routes/web.php',
            __DIR__.'/../routes/dashboard.php',
            __DIR__.'/../routes/auditeur.php',
        ],
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
         $middleware->alias([
        'auth.custom' => RedirectIfNotAuthenticated::class,
        'auditeur.auth' => \App\Http\Middleware\AuditeurAuth::class,
        'auditeur.session' => \App\Http\Middleware\CheckAuditeurSession::class,
         // 🔥 AJOUT ICI
        'check.session' => \App\Http\Middleware\CheckSessionValidity::class,

    ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();


