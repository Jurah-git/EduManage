<?php
namespace App\Http\Controllers;

use App\Models\ActiviteParascolaire;
use App\Models\AnneeScolaire;
use App\Models\Classe;
use App\Models\Eleve;
use App\Models\Enseignant;
use App\Models\Inscription;
use App\Models\Paiement;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    /**
     * Récupérer l'établissement de l'utilisateur connecté.
     */
    private function ecoleId(): int
    {
        $ecoleId = auth()->user()?->ecole_id;

        abort_if(
            ! $ecoleId,
            403,
            'Aucun établissement associé à ce compte.'
        );

        return (int) $ecoleId;
    }

    /**
     * Tableau de bord principal.
     */
    public function index()
    {
        $user = auth()->user();

        abort_unless($user, 401);

        /*
        |--------------------------------------------------------------------------
        | ESPACE PARENT
        |--------------------------------------------------------------------------
        */

        if ($user->hasRole('Parent')) {

            $ecoleId = $this->ecoleId();

            $parent = $user->parentEleve()
                ->where('ecole_id', $ecoleId)
                ->with([
                    'eleves' => function ($query) use ($ecoleId) {
                        $query->where('eleves.ecole_id', $ecoleId)
                            ->with([
                                'classe' => function ($classeQuery) use ($ecoleId) {
                                    $classeQuery->where(
                                        'classes.ecole_id',
                                        $ecoleId
                                    );
                                },
                            ]);
                    },
                ])
                ->first();

            if (! $parent) {
                abort(403, 'Aucun dossier parent associé à ce compte.');
            }

            $eleves = $parent->eleves;

            return view('parents.dashboard', compact(
                'parent',
                'eleves'
            ));
        }

        /*
        |--------------------------------------------------------------------------
        | ESPACE ÉLÈVE
        |--------------------------------------------------------------------------
        */

        if ($user->hasRole('eleve')) {
            return redirect()->route('eleve.dashboard');
        }

        /*
        |--------------------------------------------------------------------------
        | CONTEXTE DE L'ÉTABLISSEMENT
        |--------------------------------------------------------------------------
        */

        $ecoleId = $this->ecoleId();

        /*
        |--------------------------------------------------------------------------
        | STATISTIQUES GÉNÉRALES
        |--------------------------------------------------------------------------
        */

        $totalEleves = Eleve::where('ecole_id', $ecoleId)
            ->count();

        $totalClasses = Classe::where('ecole_id', $ecoleId)
            ->count();

        $totalUsers = User::where('ecole_id', $ecoleId)
            ->count();

        $totalEnseignants = Enseignant::where('ecole_id', $ecoleId)
            ->count();

        /*
        |--------------------------------------------------------------------------
        | ANNÉE SCOLAIRE ACTIVE
        |--------------------------------------------------------------------------
        */

        $anneeScolaireActive = AnneeScolaire::where('ecole_id', $ecoleId)
            ->where('active', true)
            ->first();

        /*
        |--------------------------------------------------------------------------
        | RÉPARTITION DES ÉLÈVES PAR CLASSE
        |--------------------------------------------------------------------------
        */

        $elevesParClasse = Eleve::where('ecole_id', $ecoleId)
            ->with([
                'classe' => function ($query) use ($ecoleId) {
                    $query->where('ecole_id', $ecoleId)
                        ->select('id', 'nom');
                },
            ])
            ->get()
            ->groupBy(function ($eleve) {
                return $eleve->classe?->nom ?? 'Sans classe';
            })
            ->map(function ($eleves, $nomClasse) {
                return [
                    'label' => $nomClasse,
                    'total' => $eleves->count(),
                ];
            })
            ->sortByDesc('total')
            ->values();

        /*
        |--------------------------------------------------------------------------
        | RÉPARTITION DES ÉLÈVES PAR SEXE
        |--------------------------------------------------------------------------
        */

        $elevesParSexe = [
            'Garçons'               => 0,
            'Filles'                => 0,
            'Non renseigné / Autre' => 0,
        ];

        $eleves = Eleve::where('ecole_id', $ecoleId)
            ->select('sexe')
            ->get();

        foreach ($eleves as $eleve) {
            $sexe = Str::ascii(
                mb_strtolower(trim($eleve->sexe ?? ''))
            );

            if (in_array($sexe, ['m', 'masculin', 'homme', 'garcon'])) {
                $elevesParSexe['Garçons']++;
            } elseif (in_array($sexe, ['f', 'feminin', 'femme', 'fille'])) {
                $elevesParSexe['Filles']++;
            } else {
                $elevesParSexe['Non renseigné / Autre']++;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | INSCRIPTIONS DE L'ANNÉE SCOLAIRE ACTIVE
        |--------------------------------------------------------------------------
        */

        $inscriptionsQuery = Inscription::where('ecole_id', $ecoleId);

        if ($anneeScolaireActive) {
            $inscriptionsQuery->where(
                'annee_scolaire_id',
                $anneeScolaireActive->id
            );
        }

        $totalInscriptions = (clone $inscriptionsQuery)->count();

        $inscriptionsEnAttente = (clone $inscriptionsQuery)
            ->where('statut', 'en_attente')
            ->count();

        $inscriptionsValidees = (clone $inscriptionsQuery)
            ->where('statut', 'validee')
            ->count();

        $inscriptionsAnnulees = (clone $inscriptionsQuery)
            ->where('statut', 'annulee')
            ->count();

        /*
        |--------------------------------------------------------------------------
        | STATISTIQUES FINANCIÈRES
        |--------------------------------------------------------------------------
        */

        $paiementsValidesQuery = Paiement::where('ecole_id', $ecoleId)
            ->where('statut', 'valide');

        $totalPaiementsValides = (clone $paiementsValidesQuery)
            ->count();

        $totalEncaisse = (clone $paiementsValidesQuery)
            ->sum('montant_total');

        $debutMois = now()->copy()->startOfMonth();
        $finMois   = now()->copy()->endOfMonth();

        $encaissementMois = (clone $paiementsValidesQuery)
            ->whereBetween('date_paiement', [$debutMois, $finMois])
            ->sum('montant_total');

        $nombrePaiementsMois = (clone $paiementsValidesQuery)
            ->whereBetween('date_paiement', [$debutMois, $finMois])
            ->count();

        /*
        |--------------------------------------------------------------------------
        | ÉVOLUTION DES ENCAISSEMENTS SUR 6 MOIS
        |--------------------------------------------------------------------------
        */

        $dateDebutGraphique = now()->copy()
            ->startOfMonth()
            ->subMonths(5);

        $paiementsRecents = (clone $paiementsValidesQuery)
            ->where('date_paiement', '>=', $dateDebutGraphique)
            ->get([
                'date_paiement',
                'montant_total',
            ]);

        $paiementsParMois = $paiementsRecents->groupBy(
            function ($paiement) {
                return Carbon::parse($paiement->date_paiement)
                    ->format('Y-m');
            }
        );

        $encaissementsParMois = collect(range(5, 0))
            ->map(function ($decalage) use ($paiementsParMois) {

                $date = now()->copy()
                    ->startOfMonth()
                    ->subMonths($decalage);

                $cle = $date->format('Y-m');

                $montant = $paiementsParMois
                    ->get($cle, collect())
                    ->sum('montant_total');

                return [
                    'label'   => $date->locale('fr')->translatedFormat('M Y'),
                    'montant' => (float) $montant,
                ];
            })
            ->values();

        /*
        |--------------------------------------------------------------------------
        | DONNÉES DE L'ANNÉE SCOLAIRE POUR LE CALENDRIER
        |--------------------------------------------------------------------------
        */

        $dateDebutAnnee = $anneeScolaireActive?->date_debut?->format('Y-m-d');

        $dateFinAnnee = $anneeScolaireActive?->date_fin?->format('Y-m-d');

        /*
        |--------------------------------------------------------------------------
        | ACTIVITÉS PARASCOLAIRES DE L'ÉTABLISSEMENT
        |--------------------------------------------------------------------------
        */

        $activitesParascolaires = ActiviteParascolaire::query()
            ->where('ecole_id', $ecoleId)
            ->where('actif', true)
            ->orderBy('nom')
            ->get([
                'id',
                'nom',
                'categorie',
                'description',
                'image',
                'actif',
            ]);

        /*
        |--------------------------------------------------------------------------
        | AFFICHAGE DU TABLEAU DE BORD
        |--------------------------------------------------------------------------
        */

        return view('dashboard', compact(
            'totalEleves',
            'totalClasses',
            'totalUsers',
            'totalEnseignants',
            'anneeScolaireActive',
            'dateDebutAnnee',
            'dateFinAnnee',
            'elevesParClasse',
            'elevesParSexe',
            'totalInscriptions',
            'inscriptionsEnAttente',
            'inscriptionsValidees',
            'inscriptionsAnnulees',
            'totalPaiementsValides',
            'totalEncaisse',
            'encaissementMois',
            'nombrePaiementsMois',
            'encaissementsParMois',
            'activitesParascolaires'
        ));
    }
}