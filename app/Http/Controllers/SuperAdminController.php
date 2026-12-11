<?php

namespace App\Http\Controllers;

use App\Models\Ecole;
use Illuminate\Http\Request;

class SuperAdminController extends Controller
{
    /**
     * Vérifier l'accès Super Administrateur SaaS.
     */
    private function verifierSuperAdmin(Request $request): void
    {
        $user = $request->user();

        abort_unless(
            $user && $user->hasRole('Super Administrateur SaaS'),
            403,
            'Accès réservé au Super Administrateur SaaS.'
        );
    }

    /**
     * Tableau de bord global SaaS.
     */
    public function index(Request $request)
    {
        $this->verifierSuperAdmin($request);

        $totalEcoles = Ecole::count();

        $ecolesActives = Ecole::where('statut', 'active')->count();

        $ecolesSuspendues = Ecole::where('statut', 'suspendue')->count();

        $totalUtilisateurs = Ecole::withCount('users')
            ->get()
            ->sum('users_count');

        $etablissements = Ecole::withCount('users')
            ->latest()
            ->take(5)
            ->get();

        return view('super-admin.dashboard', [
            'superAdmin' => $request->user(),
            'totalEcoles' => $totalEcoles,
            'ecolesActives' => $ecolesActives,
            'ecolesSuspendues' => $ecolesSuspendues,
            'totalUtilisateurs' => $totalUtilisateurs,
            'etablissements' => $etablissements,
        ]);
    }
}