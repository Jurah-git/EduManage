<?php

namespace App\Http\Controllers;

use App\Models\AnneeScolaire;
use App\Models\Classe;
use App\Models\DetailPaiement;
use App\Models\EleveFrais;
use App\Models\Paiement;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RapportFinancierController extends Controller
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
    private function verifierPermission(): void
    {
        $user = auth()->user();

        abort_unless(
            $user && $user->aPermission('frais.rapports_voir'),
            403,
            'Vous n’avez pas la permission de consulter les rapports financiers.'
        );
    }

    /**
     * Appliquer les filtres sur les détails des paiements.
     */
    private function filtrerDetails(
        Builder $query,
        array $filtres,
        int $ecoleId
    ): Builder {
        return $query
            ->where('details_paiements.ecole_id', $ecoleId)

            ->whereHas('paiement', function ($q) use ($filtres, $ecoleId) {
                $q->where('paiements.ecole_id', $ecoleId)
                    ->where('statut', 'valide')
                    ->when($filtres['date_debut'], function ($q, $date) {
                        $q->whereDate('date_paiement', '>=', $date);
                    })
                    ->when($filtres['date_fin'], function ($q, $date) {
                        $q->whereDate('date_paiement', '<=', $date);
                    })
                    ->when($filtres['user_id'], function ($q, $id) use ($ecoleId) {
                        $q->where('user_id', $id)
                            ->whereHas('utilisateur', function ($userQuery) use ($ecoleId) {
                                $userQuery->where('ecole_id', $ecoleId);
                            });
                    });
            })

            ->whereHas('eleveFrais', function ($q) use ($filtres, $ecoleId) {
                $q->where('eleves_frais.ecole_id', $ecoleId)
                    ->whereHas('tarifFrais', function ($tarifQuery) use ($filtres, $ecoleId) {
                        $tarifQuery->where('tarifs_frais.ecole_id', $ecoleId)
                            ->when($filtres['annee_scolaire_id'], function ($q, $id) {
                                $q->where('annee_scolaire_id', $id);
                            })
                            ->when($filtres['classe_id'], function ($q, $id) {
                                $q->where('classe_id', $id);
                            });
                    });
            });
    }

    /**
     * Tableau de bord des rapports financiers.
     */
    public function index(Request $request)
    {
        $this->verifierPermission();

        $ecoleId = $this->ecoleId();

        /*
        |--------------------------------------------------------------------------
        | Validation des filtres
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([
            'date_debut' => [
                'nullable',
                'date',
            ],
            'date_fin' => [
                'nullable',
                'date',
                'after_or_equal:date_debut',
            ],
            'annee_scolaire_id' => [
                'nullable',
                'integer',
                Rule::exists('annees_scolaires', 'id')
                    ->where('ecole_id', $ecoleId),
            ],
            'classe_id' => [
                'nullable',
                'integer',
                Rule::exists('classes', 'id')
                    ->where('ecole_id', $ecoleId),
            ],
            'user_id' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')
                    ->where('ecole_id', $ecoleId),
            ],
        ]);

        $filtres = [
            'date_debut' => $validated['date_debut'] ?? null,
            'date_fin' => $validated['date_fin'] ?? null,
            'annee_scolaire_id' => $validated['annee_scolaire_id'] ?? null,
            'classe_id' => $validated['classe_id'] ?? null,
            'user_id' => $validated['user_id'] ?? null,
        ];

        /*
        |--------------------------------------------------------------------------
        | Informations des filtres
        |--------------------------------------------------------------------------
        */

        $anneesScolaires = AnneeScolaire::where('ecole_id', $ecoleId)
            ->orderByDesc('date_debut')
            ->get();

        $classes = Classe::where('ecole_id', $ecoleId)
            ->orderBy('nom')
            ->get();

        $caissiers = User::where('ecole_id', $ecoleId)
            ->whereIn(
                'id',
                Paiement::where('ecole_id', $ecoleId)
                    ->whereNotNull('user_id')
                    ->select('user_id')
                    ->distinct()
            )
            ->orderBy('name')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Base des détails des paiements validés
        |--------------------------------------------------------------------------
        */

        $details = $this->filtrerDetails(
            DetailPaiement::query(),
            $filtres,
            $ecoleId
        );

        /*
        |--------------------------------------------------------------------------
        | Total des encaissements
        |--------------------------------------------------------------------------
        */

        $totalEncaisse = (clone $details)->sum('montant_paye');

        $nombrePaiements = (clone $details)
            ->distinct()
            ->count('paiement_id');

        /*
        |--------------------------------------------------------------------------
        | Encaissements par jour
        |--------------------------------------------------------------------------
        */

        $encaissementsJournaliers = (clone $details)
            ->join('paiements', function ($join) use ($ecoleId) {
                $join->on(
                    'details_paiements.paiement_id',
                    '=',
                    'paiements.id'
                )
                ->where('paiements.ecole_id', $ecoleId);
            })
            ->selectRaw('
                DATE(paiements.date_paiement) as date,
                SUM(details_paiements.montant_paye) as total
            ')
            ->groupBy(DB::raw('DATE(paiements.date_paiement)'))
            ->orderByDesc('date')
            ->limit(15)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Encaissements par mois
        |--------------------------------------------------------------------------
        */

        $encaissementsMensuels = (clone $details)
            ->join('paiements', function ($join) use ($ecoleId) {
                $join->on(
                    'details_paiements.paiement_id',
                    '=',
                    'paiements.id'
                )
                ->where('paiements.ecole_id', $ecoleId);
            })
            ->selectRaw("
                DATE_FORMAT(paiements.date_paiement, '%Y-%m') as mois,
                SUM(details_paiements.montant_paye) as total
            ")
            ->groupBy(DB::raw("DATE_FORMAT(paiements.date_paiement, '%Y-%m')"))
            ->orderBy('mois')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Encaissements par classe
        |--------------------------------------------------------------------------
        */

        $encaissementsParClasse = (clone $details)
            ->join('eleves_frais', function ($join) use ($ecoleId) {
                $join->on(
                    'details_paiements.eleve_frais_id',
                    '=',
                    'eleves_frais.id'
                )
                ->where('eleves_frais.ecole_id', $ecoleId);
            })
            ->join('tarifs_frais', function ($join) use ($ecoleId) {
                $join->on(
                    'eleves_frais.tarif_frais_id',
                    '=',
                    'tarifs_frais.id'
                )
                ->where('tarifs_frais.ecole_id', $ecoleId);
            })
            ->join('classes', function ($join) use ($ecoleId) {
                $join->on(
                    'tarifs_frais.classe_id',
                    '=',
                    'classes.id'
                )
                ->where('classes.ecole_id', $ecoleId);
            })
            ->selectRaw('
                classes.id,
                classes.nom,
                SUM(details_paiements.montant_paye) as total
            ')
            ->groupBy('classes.id', 'classes.nom')
            ->orderByDesc('total')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Encaissements par caissier
        |--------------------------------------------------------------------------
        */

        $encaissementsParCaissier = (clone $details)
            ->join('paiements', function ($join) use ($ecoleId) {
                $join->on(
                    'details_paiements.paiement_id',
                    '=',
                    'paiements.id'
                )
                ->where('paiements.ecole_id', $ecoleId);
            })
            ->join('users', function ($join) use ($ecoleId) {
                $join->on(
                    'paiements.user_id',
                    '=',
                    'users.id'
                )
                ->where('users.ecole_id', $ecoleId);
            })
            ->selectRaw('
                users.id,
                users.name,
                SUM(details_paiements.montant_paye) as total
            ')
            ->groupBy('users.id', 'users.name')
            ->orderByDesc('total')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Frais impayés et partiellement payés
        |--------------------------------------------------------------------------
        */

        $fraisEnAttente = EleveFrais::with([
            'eleve' => function ($q) use ($ecoleId) {
                $q->where('ecole_id', $ecoleId)
                    ->with([
                        'classe' => function ($classeQuery) use ($ecoleId) {
                            $classeQuery->where('ecole_id', $ecoleId);
                        },
                    ]);
            },

            'tarifFrais' => function ($q) use ($ecoleId) {
                $q->where('ecole_id', $ecoleId)
                    ->with([
                        'anneeScolaire' => function ($anneeQuery) use ($ecoleId) {
                            $anneeQuery->where('ecole_id', $ecoleId);
                        },
                    ]);
            },

            'detailsPaiements' => function ($q) use ($ecoleId) {
                $q->where('ecole_id', $ecoleId)
                    ->with([
                        'paiement' => function ($paiementQuery) use ($ecoleId) {
                            $paiementQuery->where('ecole_id', $ecoleId);
                        },
                    ]);
            },
        ])
            ->where('ecole_id', $ecoleId)
            ->whereIn('statut', ['impaye', 'partiel'])
            ->whereHas('tarifFrais', function ($q) use ($filtres, $ecoleId) {
                $q->where('ecole_id', $ecoleId)
                    ->when($filtres['annee_scolaire_id'], function ($q, $id) {
                        $q->where('annee_scolaire_id', $id);
                    })
                    ->when($filtres['classe_id'], function ($q, $id) {
                        $q->where('classe_id', $id);
                    });
            })
            ->whereHas('eleve', function ($q) use ($ecoleId) {
                $q->where('ecole_id', $ecoleId);
            })
            ->get()
            ->map(function ($frais) {
                $montantRegle = $frais->detailsPaiements
                    ->filter(
                        fn ($detail) =>
                            $detail->paiement?->statut === 'valide'
                    )
                    ->sum('montant_paye');

                $frais->montant_regle = $montantRegle;

                $frais->reste_a_payer = max(
                    0,
                    (float) $frais->montant_du - $montantRegle
                );

                return $frais;
            })
            ->filter(fn ($frais) => $frais->reste_a_payer > 0)
            ->values();

        $totalImpayes = $fraisEnAttente->sum('reste_a_payer');

        $nombreFraisImpayes = $fraisEnAttente
            ->where('statut', 'impaye')
            ->count();

        $nombreFraisPartiels = $fraisEnAttente
            ->where('statut', 'partiel')
            ->count();

        /*
        |--------------------------------------------------------------------------
        | Paiements annulés
        |--------------------------------------------------------------------------
        */

        $paiementsAnnules = Paiement::with([
            'eleve' => function ($q) use ($ecoleId) {
                $q->where('ecole_id', $ecoleId)
                    ->with([
                        'classe' => function ($classeQuery) use ($ecoleId) {
                            $classeQuery->where('ecole_id', $ecoleId);
                        },
                    ]);
            },

            'utilisateur' => function ($q) use ($ecoleId) {
                $q->where('ecole_id', $ecoleId);
            },

            'annulation' => function ($q) use ($ecoleId) {
                $q->where('ecole_id', $ecoleId);
            },
        ])
            ->where('ecole_id', $ecoleId)
            ->where('statut', 'annule')

            ->when($filtres['date_debut'], function ($q, $date) {
                $q->whereDate('date_paiement', '>=', $date);
            })

            ->when($filtres['date_fin'], function ($q, $date) {
                $q->whereDate('date_paiement', '<=', $date);
            })

            ->when($filtres['user_id'], function ($q, $id) use ($ecoleId) {
                $q->where('user_id', $id)
                    ->whereHas('utilisateur', function ($userQuery) use ($ecoleId) {
                        $userQuery->where('ecole_id', $ecoleId);
                    });
            })

            ->whereHas('details', function ($detailsQuery) use ($filtres, $ecoleId) {
                $detailsQuery->where('ecole_id', $ecoleId)
                    ->whereHas('eleveFrais', function ($fraisQuery) use ($filtres, $ecoleId) {
                        $fraisQuery->where('ecole_id', $ecoleId)
                            ->whereHas('tarifFrais', function ($tarifQuery) use ($filtres, $ecoleId) {
                                $tarifQuery->where('ecole_id', $ecoleId)
                                    ->when($filtres['annee_scolaire_id'], function ($q, $id) {
                                        $q->where('annee_scolaire_id', $id);
                                    })
                                    ->when($filtres['classe_id'], function ($q, $id) {
                                        $q->where('classe_id', $id);
                                    });
                            });
                    });
            })

            ->latest('date_paiement')
            ->get();

        $totalAnnule = $paiementsAnnules->sum('montant_total');

        /*
        |--------------------------------------------------------------------------
        | Affichage
        |--------------------------------------------------------------------------
        */

        return view('frais.rapports.index', compact(
            'filtres',
            'anneesScolaires',
            'classes',
            'caissiers',
            'totalEncaisse',
            'nombrePaiements',
            'encaissementsJournaliers',
            'encaissementsMensuels',
            'encaissementsParClasse',
            'encaissementsParCaissier',
            'fraisEnAttente',
            'totalImpayes',
            'nombreFraisImpayes',
            'nombreFraisPartiels',
            'paiementsAnnules',
            'totalAnnule'
        ));
    }
}