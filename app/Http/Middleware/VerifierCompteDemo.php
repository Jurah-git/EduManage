<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class VerifierCompteDemo
{
    public function handle(Request $request, Closure $next): Response
    {
        $ecole = $request->user()?->ecole;
        if (!$ecole || !$ecole->isDemo()) {
            return $next($request);
        }

        $route = $request->route()?->getName();
        if (in_array($route, ['logout', 'pwa.start.logout'], true)) {
            return $next($request);
        }
        if ($ecole->statut !== 'active' || $ecole->abonnementExpire()) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('demo.expired');
        }
        if ($route && str_starts_with($route, 'super-admin.')) {
            abort(403);
        }

        // Liste fermée : ouvrir de nouveaux modules après audit de leur isolation.
        // Aucun envoi externe, gestion des comptes, import ou dépôt de fichier.
        $read = ['dashboard', 'classes.index', 'classes.create', 'classes.show', 'classes.edit',
            'eleves.index', 'eleves.show', 'inscriptions.index', 'inscriptions.show',
            'livres.index', 'livres.show', 'biblio.index', 'biblio.emprunt'];
        $write = ['classes.store', 'classes.update', 'classes.destroy'];

        if ($request->isMethodSafe() && ($route === 'pwa.start' || $request->path() === '/')) {
            return redirect()->route('dashboard');
        }
        $allowed = $request->isMethodSafe() ? in_array($route, $read, true) : in_array($route, $write, true);
        if (!$allowed || $request->allFiles()) {
            return response()->view('demo.restricted', [], 403);
        }

        // Les contrôleurs conservent leurs vérifications habituelles ; garde supplémentaire.
        foreach ($request->route()->parameters() as $parameter) {
            if ($parameter instanceof \Illuminate\Database\Eloquent\Model &&
                (int) $parameter->getAttribute('ecole_id') !== (int) $ecole->id) {
                abort(404);
            }
        }
        if ($route === 'classes.store' && \App\Models\Classe::where('ecole_id', $ecole->id)->count() >= 30) {
            return back()->withErrors(['nom' => 'Limite de 30 classes de test atteinte.']);
        }
        if (in_array($route, $write, true)) {
            $key = 'demo-write:'.$ecole->id;
            abort_if(\Illuminate\Support\Facades\RateLimiter::tooManyAttempts($key, 20), 429,
                'Veuillez patienter avant de poursuivre les tests.');
            \Illuminate\Support\Facades\RateLimiter::hit($key, 60);
            // Empêcher les champs d'appartenance forgés ; le contrôleur choisit l'école.
            $request->request->remove('ecole_id');
            $request->query->remove('ecole_id');
            if ($request->isJson()) {
                $request->json()->remove('ecole_id');
            }
        }
        return $next($request);
    }
}
