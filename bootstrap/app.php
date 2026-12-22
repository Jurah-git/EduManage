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

        // Contrôle des comptes démo sur toutes les routes web, même hors du groupe ecole.
        $middleware->web(append: [\App\Http\Middleware\VerifierCompteDemo::class]);

        // Alias des middlewares personnalisés
        $middleware->alias([
            'super.admin' => \App\Http\Middleware\SuperAdminOnly::class,
            'admin.only'         => \App\Http\Middleware\AdminOnly::class,
            'permission.globale' => \App\Http\Middleware\VerifierPermissionGlobale::class,
            'parent'             => \App\Http\Middleware\ParentOnly::class,
            'eleve'              => \App\Http\Middleware\EleveOnly::class,
            'non.eleve'          => \App\Http\Middleware\NonEleve::class,
            'ecole' => \App\Http\Middleware\VerifierEcole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();