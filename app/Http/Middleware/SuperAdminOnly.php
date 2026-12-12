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

        abort_unless(
            $user && $user->ecole_id === null,
            403,
            'Acces reserve au Super Administrateur SaaS.'
        );

        $registrar = app(PermissionRegistrar::class);

        $ancienneEquipe = $registrar->getPermissionsTeamId();

        try {

            $registrar->setPermissionsTeamId(0);

            $user->unsetRelation('roles');
            $user->unsetRelation('permissions');

            abort_unless(
                $user->hasRole('Super Administrateur SaaS'),
                403,
                'Acces reserve au Super Administrateur SaaS.'
            );

            return $next($request);

        } finally {

            $registrar->setPermissionsTeamId($ancienneEquipe);

            $user->unsetRelation('roles');
            $user->unsetRelation('permissions');
        }
    }
}