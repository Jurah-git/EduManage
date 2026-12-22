<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\PermissionRegistrar;
use Symfony\Component\HttpFoundation\Response;

class VerifierEcole
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return $next($request);
        }

        $registrar = app(PermissionRegistrar::class);
        $ancienneEquipe = $registrar->getPermissionsTeamId();

        if (! $user->ecole_id) {

            $registrar->setPermissionsTeamId(0);

            try {
                abort_unless(
                    $user->hasRole('Super Administrateur SaaS'),
                    403,
                    'Aucun établissement associé à votre compte.'
                );

                return $next($request);

            } finally {
                $registrar->setPermissionsTeamId($ancienneEquipe);
            }
        }

        $registrar->setPermissionsTeamId((int) $user->ecole_id);

        try {

            $ecole = $user->ecole;

            if (! $ecole || $ecole->statut !== 'active') {

                Auth::guard('web')->logout();

                $request->session()->invalidate();
                $request->session()->regenerateToken();

                if ($ecole?->isDemo()) {
                    return redirect()->route('demo.expired');
                }

                return redirect()->route('login')->withErrors([
                    'email' => 'Votre établissement est inactif ou indisponible.',
                ]);
            }

            if ($ecole->abonnementExpire()) {

                Auth::guard('web')->logout();

                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()
                    ->route($ecole->isDemo() ? 'demo.expired' : 'abonnement.expire');
            }

            return $next($request);

        } finally {
            $registrar->setPermissionsTeamId($ancienneEquipe);
        }
    }
}