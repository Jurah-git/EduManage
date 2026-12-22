<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Spatie\Permission\PermissionRegistrar;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();

        $user = Auth::user();

        // Vérifier le rôle SaaS dans son contexte global.
        $registrar = app(PermissionRegistrar::class);
        $registrar->setPermissionsTeamId(0);

        try {
            $isSuperAdmin = $user->ecole_id === null && $user->hasRole('Super Administrateur SaaS');
        } finally {
            $registrar->setPermissionsTeamId(null);
        }

        // Super Administrateur SaaS.
        if ($isSuperAdmin) {
            return redirect()->route('super-admin.dashboard');
        }

        // Parent.

        if (\App\Models\Eleve::onlyTrashed()
            ->where('user_id', $user->id)
            ->where('ecole_id', $user->ecole_id)
            ->exists()) {

            Auth::guard('web')->logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'Votre dossier élève est archivé. Contactez votre établissement.',
            ]);
        }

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

            return redirect()->route($ecole->isDemo() ? 'demo.expired' : 'abonnement.expire');
        }

if ($user->parentEleve) {
            return redirect()->route('parent.dashboard');
        }

        // Autres utilisateurs.
        return redirect()->route('dashboard');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}