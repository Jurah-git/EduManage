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

        // Un utilisateur sans école doit être un Super Administrateur SaaS.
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
                $registrar->setPermissionsTeamId(null);
            }
        }

        // Définir le contexte de l'établissement avant les contrôles de rôles.
        $registrar->setPermissionsTeamId((int) $user->ecole_id);

        try {
            $ecole = $user->ecole;

            if (! $ecole || $ecole->statut !== 'active') {
                Auth::logout();

                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')->withErrors([
                    'email' => 'Votre établissement est inactif ou indisponible.',
                ]);
            }

            return $next($request);
        } finally {
            $registrar->setPermissionsTeamId(null);
        }
    }
}