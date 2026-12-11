<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Spatie\Permission\PermissionRegistrar;
use Symfony\Component\HttpFoundation\Response;

class SuperAdminOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        abort_unless($user, 403, 'Accès réservé au Super Administrateur SaaS.');

        $registrar = app(PermissionRegistrar::class);

        // Contexte réservé à la plateforme SaaS.
        $registrar->setPermissionsTeamId(0);

        try {
            abort_unless(
                $user->hasRole('Super Administrateur SaaS'),
                403,
                'Accès réservé au Super Administrateur SaaS.'
            );

            return $next($request);
        } finally {
            $registrar->setPermissionsTeamId(null);
        }
    }
}