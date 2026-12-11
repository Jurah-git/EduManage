<?php

namespace App\Http\Controllers;

use App\Models\Recu;
use Illuminate\Http\Request;

class RecuController extends Controller
{
    /**
     * Récupérer l'établissement de l'utilisateur connecté.
     */
    private function ecoleId(): int
    {
        $user = auth()->user();

        if (! $user || ! $user->ecole_id) {
            abort(403, 'Aucun établissement associé à votre compte.');
        }

        return (int) $user->ecole_id;
    }

    /**
     * Vérifier les permissions.
     */
    private function verifierPermission(string $permission): void
    {
        $user = auth()->user();

        abort_unless(
            $user && $user->aPermission($permission),
            403,
            'Vous n’avez pas la permission d’effectuer cette opération.'
        );
    }

    /**
     * Vérifier qu'un reçu appartient à l'établissement connecté.
     */
    private function verifierRecu(Recu $recu): void
    {
        abort_unless(
            (int) $recu->ecole_id === $this->ecoleId(),
            404
        );
    }

    /**
     * Liste des reçus.
     */
    public function index(Request $request)
    {
        $this->verifierPermission('frais.recus_voir');

        $ecoleId = $this->ecoleId();

        $query = Recu::query()
            ->where('ecole_id', $ecoleId)
            ->with([
                'paiement' => function ($q) use ($ecoleId) {
                    $q->where('ecole_id', $ecoleId)
                        ->with([
                            'eleve' => function ($eleveQuery) use ($ecoleId) {
                                $eleveQuery->where('ecole_id', $ecoleId);
                            },
                        ]);
                },
            ])
            ->whereHas('paiement', function ($q) use ($ecoleId) {
                $q->where('ecole_id', $ecoleId);
            });

        /*
        |--------------------------------------------------------------------------
        | Recherche
        |--------------------------------------------------------------------------
        */

        if ($request->filled('recherche')) {
            $recherche = trim($request->recherche);

            $query->where(function ($q) use ($recherche, $ecoleId) {
                $q->where('numero_recu', 'like', "%{$recherche}%")
                    ->orWhereHas('paiement', function ($p) use ($recherche, $ecoleId) {
                        $p->where('ecole_id', $ecoleId)
                            ->where(function ($paiementQuery) use ($recherche, $ecoleId) {
                                $paiementQuery
                                    ->where('numero_paiement', 'like', "%{$recherche}%")
                                    ->orWhereHas('eleve', function ($e) use ($recherche, $ecoleId) {
                                        $e->where('ecole_id', $ecoleId)
                                            ->where(function ($eleveQuery) use ($recherche) {
                                                $eleveQuery
                                                    ->where('nom', 'like', "%{$recherche}%")
                                                    ->orWhere('prenom', 'like', "%{$recherche}%")
                                                    ->orWhere('matricule', 'like', "%{$recherche}%");
                                            });
                                    });
                            });
                    });
            });
        }

        /*
        |--------------------------------------------------------------------------
        | Filtre par statut
        |--------------------------------------------------------------------------
        */

        if ($request->filled('statut')) {
            $query->whereHas('paiement', function ($p) use ($request, $ecoleId) {
                $p->where('ecole_id', $ecoleId)
                    ->where('statut', $request->statut);
            });
        }

        /*
        |--------------------------------------------------------------------------
        | Filtre par mode de paiement
        |--------------------------------------------------------------------------
        */

        if ($request->filled('mode_paiement')) {
            $query->whereHas('paiement', function ($p) use ($request, $ecoleId) {
                $p->where('ecole_id', $ecoleId)
                    ->where('mode_paiement', $request->mode_paiement);
            });
        }

        /*
        |--------------------------------------------------------------------------
        | Filtre par date de début
        |--------------------------------------------------------------------------
        */

        if ($request->filled('date_debut')) {
            $query->whereDate('date_emission', '>=', $request->date_debut);
        }

        /*
        |--------------------------------------------------------------------------
        | Filtre par date de fin
        |--------------------------------------------------------------------------
        */

        if ($request->filled('date_fin')) {
            $query->whereDate('date_emission', '<=', $request->date_fin);
        }

        $recus = $query
            ->latest('date_emission')
            ->paginate(15)
            ->withQueryString();

        return view('frais.recus.index', compact('recus'));
    }

    /**
     * Afficher un reçu prêt à imprimer.
     */
    public function imprimer(Recu $recu)
    {
        $this->verifierPermission('frais.recus_imprimer');

        $this->verifierRecu($recu);

        $ecoleId = $this->ecoleId();

        $recu->load([
            'paiement' => function ($q) use ($ecoleId) {
                $q->where('ecole_id', $ecoleId)
                    ->with([
                        'eleve' => function ($eleveQuery) use ($ecoleId) {
                            $eleveQuery->where('ecole_id', $ecoleId)
                                ->with([
                                    'classe' => function ($classeQuery) use ($ecoleId) {
                                        $classeQuery->where('ecole_id', $ecoleId);
                                    },
                                ]);
                        },

                        'utilisateur' => function ($userQuery) use ($ecoleId) {
                            $userQuery->where('ecole_id', $ecoleId);
                        },

                        'details' => function ($detailsQuery) use ($ecoleId) {
                            $detailsQuery->where('ecole_id', $ecoleId)
                                ->with([
                                    'eleveFrais' => function ($fraisQuery) use ($ecoleId) {
                                        $fraisQuery->where('ecole_id', $ecoleId)
                                            ->with([
                                                'tarifFrais' => function ($tarifQuery) use ($ecoleId) {
                                                    $tarifQuery->where('ecole_id', $ecoleId)
                                                        ->with('typeFrais');
                                                },
                                            ]);
                                    },
                                ]);
                        },

                        'annulation' => function ($annulationQuery) use ($ecoleId) {
                            $annulationQuery->where('ecole_id', $ecoleId);
                        },
                    ]);
            },
        ]);

        abort_unless(
            $recu->paiement,
            404,
            'Le paiement associé à ce reçu est introuvable.'
        );

        return view('frais.recus.imprimer', compact('recu'));
    }
}