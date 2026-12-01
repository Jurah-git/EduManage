<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        // Faire confiance au proxy HTTPS de Render
        $middleware->trustProxies(at: '*');

        // Alias des middlewares personnalisés
        $middleware->alias([
            'admin.only'         => \App\Http\Middleware\AdminOnly::class,
            'permission.globale' => \App\Http\Middleware\VerifierPermissionGlobale::class,
            'parent'             => \App\Http\Middleware\ParentOnly::class,
            'eleve'              => \App\Http\Middleware\EleveOnly::class,
            'non.eleve'          => \App\Http\Middleware\NonEleve::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();