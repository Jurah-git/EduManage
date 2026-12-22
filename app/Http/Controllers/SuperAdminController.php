<?php

namespace App\Http\Controllers;

use App\Models\Ecole;
use App\Models\User;
use App\Models\AbonnementSaas;
use Illuminate\Http\Request;

class SuperAdminController extends Controller
{
    private function verifierSuperAdmin(Request $request): void
    {
        $user = $request->user();

        abort_unless(
            $user && $user->hasRole('Super Administrateur SaaS'),
            403,
            'Accès réservé au Super Administrateur SaaS.'
        );
    }

    public function index(Request $request)
    {
        $this->verifierSuperAdmin($request);

        $today = today();
        $limite = today()->addDays(30);

        $totalEcoles = Ecole::clients()->count();

        $ecolesActives = Ecole::clients()->where('statut', 'active')
            ->where(function ($query) use ($today) {
                $query->whereNull('date_expiration')
                    ->orWhereDate('date_expiration', '>=', $today);
            })
            ->count();

        $ecolesSuspendues = Ecole::clients()->where('statut', 'suspendue')
            ->count();

        $abonnementsActifs = Ecole::clients()->where('statut', 'active')
            ->whereDate('date_expiration', '>', $limite)
            ->count();

        $abonnementsExpires = Ecole::clients()->where('statut', 'active')
            ->whereDate('date_expiration', '<', $today)
            ->count();

        $abonnementsBientotExpires = Ecole::clients()->where('statut', 'active')
            ->whereDate('date_expiration', '>=', $today)
            ->whereDate('date_expiration', '<=', $limite)
            ->count();

        $sansExpiration = Ecole::clients()->where('statut', 'active')
            ->whereNull('date_expiration')
            ->count();

        $totalUtilisateurs = User::whereHas('ecole', fn ($q) => $q->clients())->count();

        $revenusTotal = AbonnementSaas::sum('montant');

        $revenusMois = AbonnementSaas::where(
                'created_at',
                '>=',
                now()->startOfMonth()
            )
            ->where('created_at', '<', now()->startOfMonth()->addMonth())
            ->sum('montant');

        $totalRenouvellements = AbonnementSaas::count();

        $moisGraphique = [];
        $revenusGraphique = [];

        for ($i = 5; $i >= 0; $i--) {
            $debut = now()->startOfMonth()->subMonths($i);
            $fin = $debut->copy()->addMonth();

            $moisGraphique[] = ucfirst(
                $debut->locale('fr')->translatedFormat('M')
            );

            $revenusGraphique[] = (float) AbonnementSaas::where(
                    'created_at',
                    '>=',
                    $debut
                )
                ->where('created_at', '<', $fin)
                ->sum('montant');
        }

        $etablissements = Ecole::clients()->withCount('users')
            ->latest()
            ->take(5)
            ->get();

        $echeances = Ecole::clients()->where('statut', 'active')
            ->whereNotNull('date_expiration')
            ->whereDate('date_expiration', '<=', $limite)
            ->orderBy('date_expiration')
            ->take(6)
            ->get();

        $renouvellements = AbonnementSaas::with([
                'ecole' => fn ($query) => $query->withTrashed(),
                'superAdmin',
            ])
            ->latest()
            ->take(5)
            ->get();

        return view('super-admin.dashboard', [
            'superAdmin' => $request->user(),
            'totalEcoles' => $totalEcoles,
            'ecolesActives' => $ecolesActives,
            'ecolesSuspendues' => $ecolesSuspendues,
            'totalUtilisateurs' => $totalUtilisateurs,
            'abonnementsActifs' => $abonnementsActifs,
            'abonnementsExpires' => $abonnementsExpires,
            'abonnementsBientotExpires' => $abonnementsBientotExpires,
            'sansExpiration' => $sansExpiration,
            'revenusTotal' => $revenusTotal,
            'revenusMois' => $revenusMois,
            'totalRenouvellements' => $totalRenouvellements,
            'moisGraphique' => $moisGraphique,
            'revenusGraphique' => $revenusGraphique,
            'etablissements' => $etablissements,
            'echeances' => $echeances,
            'renouvellements' => $renouvellements,
        ]);
    }
}