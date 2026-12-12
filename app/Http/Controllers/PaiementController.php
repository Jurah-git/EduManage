<?php

namespace App\Http\Controllers;

use App\Models\AnnulationPaiement;
use App\Models\DetailPaiement;
use App\Models\Eleve;
use App\Models\EleveFrais;
use App\Models\Paiement;
use App\Models\Recu;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PaiementController extends Controller
{
    /**
     * Identifiant de l'établissement connecté.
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
     * Vérifier une permission.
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
     * Vérifier qu'un paiement appartient à l'établissement connecté.
     */
    private function verifierPaiement(Paiement $paiement): void
    {
        abort_unless(
            (int) $paiement->ecole_id === $this->ecoleId(),
            404
        );
    }

    /**
     * Calculer le montant déjà payé sur un frais.
     * Seuls les paiements validés du même établissement sont comptabilisés.
     */
    private function montantDejaPaye(EleveFrais $frais, int $ecoleId): float
    {
        return (float) $frais->detailsPaiements()
            ->where('ecole_id', $ecoleId)
            ->whereHas('paiement', function ($query) use ($ecoleId) {
                $query->where('ecole_id', $ecoleId)
                    ->where('statut', 'valide');
            })
            ->sum('montant_paye');
    }

    /**
     * Déterminer le statut réel d'un frais.
     */
    private function determinerStatut(
        float $montantDu,
        float $montantPaye
    ): string {
        $reste = round($montantDu - $montantPaye, 2);

        if ($reste <= 0.009) {
            return 'paye';
        }

        return $montantPaye > 0 ? 'partiel' : 'impaye';
    }

    /*
    |--------------------------------------------------------------------------
    | LISTE DES PAIEMENTS
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $this->verifierPermission('frais.paiements_voir');

        $ecoleId = $this->ecoleId();

        $query = Paiement::where('ecole_id', $ecoleId)
            ->with([
                'eleve' => function ($query) use ($ecoleId) {
                    $query->where('ecole_id', $ecoleId)
                        ->with([
                            'classe' => function ($query) use ($ecoleId) {
                                $query->where('ecole_id', $ecoleId);
                            },
                        ]);
                },
                'utilisateur' => function ($query) use ($ecoleId) {
                    $query->where('ecole_id', $ecoleId);
                },
                'recu' => function ($query) use ($ecoleId) {
                    $query->where('ecole_id', $ecoleId);
                },
                'annulation' => function ($query) use ($ecoleId) {
                    $query->where('ecole_id', $ecoleId);
                },
            ])
            ->latest('date_paiement');

        if ($request->filled('recherche')) {
            $recherche = trim($request->recherche);

            $query->where(function ($q) use ($recherche, $ecoleId) {
                $q->where('numero_paiement', 'like', "%{$recherche}%")
                    ->orWhereHas('eleve', function ($eleveQuery) use ($recherche, $ecoleId) {
                        $eleveQuery->where('ecole_id', $ecoleId)
                            ->where(function ($subQuery) use ($recherche) {
                                $subQuery->where('nom', 'like', "%{$recherche}%")
                                    ->orWhere('prenom', 'like', "%{$recherche}%")
                                    ->orWhere('matricule', 'like', "%{$recherche}%");
                            });
                    });
            });
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        $paiements = $query->paginate(15)->withQueryString();

        return view('frais.paiements.index', compact('paiements'));
    }

    /*
    |--------------------------------------------------------------------------
    | FORMULAIRE D'ENCAISSEMENT
    |--------------------------------------------------------------------------
    */

    public function create(Request $request)
    {
        $this->verifierPermission('frais.encaisser');

        $ecoleId = $this->ecoleId();

        $eleves = Eleve::where('ecole_id', $ecoleId)
            ->with([
                'classe' => function ($query) use ($ecoleId) {
                    $query->where('ecole_id', $ecoleId);
                },
            ])
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get();

        $eleveSelectionne = null;
        $frais = collect();

        if ($request->filled('eleve_id')) {
            $request->validate([
                'eleve_id' => [
                    'required',
                    'integer',
                    Rule::exists('eleves', 'id')
                        ->where(fn ($query) => $query->where('ecole_id', $ecoleId)),
                ],
            ]);

            $eleveSelectionne = Eleve::where('ecole_id', $ecoleId)
                ->with([
                    'classe' => function ($query) use ($ecoleId) {
                        $query->where('ecole_id', $ecoleId);
                    },
                ])
                ->findOrFail($request->eleve_id);

            $frais = EleveFrais::where('ecole_id', $ecoleId)
                ->where('eleve_id', $eleveSelectionne->id)
                ->where('statut', '!=', 'annule')
                ->with([
                    'tarifFrais' => function ($query) use ($ecoleId) {
                        $query->where('ecole_id', $ecoleId)
                            ->with([
                                'typeFrais' => function ($query) use ($ecoleId) {
                                    $query->where('ecole_id', $ecoleId);
                                },
                            ]);
                    },
                ])
                ->orderBy('date_echeance')
                ->get();

            foreach ($frais as $ligne) {
                $paye = $this->montantDejaPaye($ligne, $ecoleId);

                $ligne->setAttribute('montant_paye', $paye);

                $ligne->setAttribute(
                    'reste_a_payer',
                    max(0, round((float) $ligne->montant_du - $paye, 2))
                );
            }

            $frais = $frais->filter(function ($ligne) {
                return $ligne->reste_a_payer > 0;
            })->values();
        }

        return view('frais.paiements.create', compact(
            'eleves',
            'eleveSelectionne',
            'frais'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | ENREGISTRER UN PAIEMENT
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $this->verifierPermission('frais.encaisser');

        $ecoleId = $this->ecoleId();

        $donnees = $request->validate([
            'eleve_id' => [
                'required',
                'integer',
                Rule::exists('eleves', 'id')
                    ->where(fn ($query) => $query->where('ecole_id', $ecoleId)),
            ],
            'date_paiement' => [
                'required',
                'date',
            ],
            'observations' => [
                'nullable',
                'string',
                'max:2000',
            ],
            'cle_idempotence' => [
                'required',
                'uuid',
            ],
            'frais' => [
                'required',
                'array',
                'min:1',
            ],
            'frais.*' => [
                'nullable',
                'numeric',
                'min:0.01',
                'max:9999999999.99',
                'decimal:0,2',
            ],
        ], [
            'eleve_id.required' => 'Veuillez sélectionner un élève.',
            'date_paiement.required' => 'La date du paiement est obligatoire.',
            'frais.required' => 'Veuillez sélectionner au moins un frais.',
            'frais.min' => 'Veuillez saisir au moins un montant à payer.',
            'frais.*.numeric' => 'Chaque montant doit être numérique.',
            'frais.*.min' => 'Chaque montant doit être supérieur à zéro.',
        ]);

        // Vérifier que l'élève appartient bien à cet établissement.
        $eleve = Eleve::where('ecole_id', $ecoleId)
            ->findOrFail($donnees['eleve_id']);

        // Ne conserver que les montants strictement positifs.
        $montants = collect($donnees['frais'])
            ->filter(function ($montant) {
                return $montant !== null && (float) $montant > 0;
            });

        if ($montants->isEmpty()) {
            return back()
                ->withInput()
                ->withErrors([
                    'frais' => 'Veuillez saisir au moins un montant à encaisser.',
                ]);
        }

        // Les identifiants des frais sont les clés du tableau envoyé par le formulaire.
        $idsFrais = $montants->keys()
            ->map(fn ($id) => (int) $id);

        if (
            $montants->keys()->contains(
                fn ($id) => ! preg_match('/^[1-9][0-9]*$/D', (string) $id)
            )
            || $idsFrais->contains(fn ($id) => $id <= 0)
            || $idsFrais->unique()->count() !== $idsFrais->count()
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'frais' => 'La sélection des frais est invalide.',
                ]);
        }

        $montants = $montants->mapWithKeys(
            fn ($montant, $id) => [
                (int) $id => number_format((float) $montant, 2, '.', ''),
            ]
        )->sortKeys();

        $cleIdempotence = strtolower($donnees['cle_idempotence']);

        $empreinte = hash('sha256', json_encode([
            'ecole_id' => $ecoleId,
            'eleve_id' => (int) $eleve->id,
            'user_id' => (int) auth()->id(),
            'date_paiement' => Carbon::parse(
                $donnees['date_paiement']
            )->format('Y-m-d H:i:s'),
            'observations' => $donnees['observations'] ?? null,
            'frais' => $montants->all(),
        ], JSON_THROW_ON_ERROR));

        $resultat = DB::transaction(function () use (
            $donnees,
            $montants,
            $idsFrais,
            $ecoleId,
            $eleve,
            $cleIdempotence,
            $empreinte
        ) {
            // Ordre commun de verrouillage : eleve, puis paiement/frais.
            Eleve::where('ecole_id', $ecoleId)
                ->whereKey($eleve->id)
                ->lockForUpdate()
                ->firstOrFail();

            $paiementExistant = Paiement::where('ecole_id', $ecoleId)
                ->where('cle_idempotence', $cleIdempotence)
                ->lockForUpdate()
                ->first();

            if ($paiementExistant) {
                abort_unless(
                    hash_equals(
                        (string) $paiementExistant->empreinte_encaissement,
                        $empreinte
                    ),
                    422,
                    'Cette operation a deja ete utilisee avec des donnees differentes.'
                );

                return [
                    'paiement' => $paiementExistant,
                    'deja_enregistre' => true,
                ];
            }

            // Verrouiller uniquement les frais de cet élève et de cet établissement.
            $lignes = EleveFrais::where('ecole_id', $ecoleId)
                ->where('eleve_id', $eleve->id)
                ->whereIn('id', $idsFrais)
                ->where('statut', '!=', 'annule')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($lignes->count() !== $montants->count()) {
                abort(422, 'Un ou plusieurs frais sélectionnés sont invalides.');
            }

            $montantTotal = 0;

            // Vérifier chaque montant avant de créer le paiement.
            foreach ($montants as $fraisId => $montant) {
                $ligne = $lignes->get($fraisId);

                $montantDu = (float) $ligne->montant_du;
                $montantPaye = $this->montantDejaPaye($ligne, $ecoleId);
                $reste = round($montantDu - $montantPaye, 2);
                $montantDemande = round((float) $montant, 2);

                if ($reste <= 0.009) {
                    abort(422, 'Un frais sélectionné est déjà entièrement payé.');
                }

                if ($montantDemande > $reste + 0.001) {
                    abort(
                        422,
                        'Le montant saisi dépasse le reste à payer pour le frais : '
                        . $ligne->libelle
                    );
                }

                $montantTotal += $montantDemande;
            }

            $montantTotal = round($montantTotal, 2);

            if ($montantTotal > 9999999999.99) {
                abort(422, 'Le montant total depasse la limite autorisee.');
            }

            if ($montantTotal <= 0) {
                abort(422, 'Le montant total du paiement doit être supérieur à zéro.');
            }

            // Générer un numéro de paiement unique.
            $numeroPaiement = 'PAY-'
                . now()->format('Ymd-His')
                . '-'
                . Str::upper(Str::random(6));

            // Créer le paiement principal.
            $paiement = Paiement::create([
                'ecole_id' => $ecoleId,
                'numero_paiement' => $numeroPaiement,
                'cle_idempotence' => $cleIdempotence,
                'empreinte_encaissement' => $empreinte,
                'eleve_id' => $eleve->id,
                'user_id' => auth()->id(),
                'date_paiement' => Carbon::parse($donnees['date_paiement']),
                'montant_total' => $montantTotal,
                'mode_paiement' => 'especes',
                'statut' => 'valide',
                'observations' => $donnees['observations'] ?? null,
            ]);

            // Enregistrer les détails et actualiser les statuts des frais.
            foreach ($montants as $fraisId => $montant) {
                $ligne = $lignes->get($fraisId);
                $montantPaye = round((float) $montant, 2);

                DetailPaiement::create([
                    'ecole_id' => $ecoleId,
                    'paiement_id' => $paiement->id,
                    'eleve_frais_id' => $ligne->id,
                    'montant_paye' => $montantPaye,
                ]);

                $nouveauTotalPaye = $this->montantDejaPaye($ligne, $ecoleId);

                $ligne->update([
                    'statut' => $this->determinerStatut(
                        (float) $ligne->montant_du,
                        $nouveauTotalPaye
                    ),
                ]);
            }

            // Générer automatiquement le reçu.
            $numeroRecu = 'REC-'
                . now()->format('Ymd-His')
                . '-'
                . Str::upper(Str::random(6));

            Recu::create([
                'ecole_id' => $ecoleId,
                'paiement_id' => $paiement->id,
                'numero_recu' => $numeroRecu,
                'date_emission' => now(),
                'observations' => null,
            ]);

            return [
                'paiement' => $paiement,
                'deja_enregistre' => false,
            ];
        });

        $paiement = $resultat['paiement'];

        $message = $resultat['deja_enregistre']
            ? 'Cet encaissement avait déjà été enregistré. Le paiement existant est affiché.'
            : 'Paiement enregistré et reçu généré avec succès.';

        return redirect()
            ->route('frais.paiements.show', $paiement)
            ->with('success', $message);
    }

    /*
    |--------------------------------------------------------------------------
    | DÉTAILS D'UN PAIEMENT
    |--------------------------------------------------------------------------
    */

    public function show(Paiement $paiement)
    {
        $this->verifierPermission('frais.paiements_voir');
        $this->verifierPaiement($paiement);

        $ecoleId = $this->ecoleId();

        $paiement->load([
            'eleve' => function ($query) use ($ecoleId) {
                $query->where('ecole_id', $ecoleId)
                    ->with([
                        'classe' => function ($query) use ($ecoleId) {
                            $query->where('ecole_id', $ecoleId);
                        },
                    ]);
            },
            'utilisateur' => function ($query) use ($ecoleId) {
                $query->where('ecole_id', $ecoleId);
            },
            'details' => function ($query) use ($ecoleId) {
                $query->where('ecole_id', $ecoleId)
                    ->with([
                        'eleveFrais' => function ($query) use ($ecoleId) {
                            $query->where('ecole_id', $ecoleId)
                                ->with([
                                    'tarifFrais' => function ($query) use ($ecoleId) {
                                        $query->where('ecole_id', $ecoleId)
                                            ->with([
                                                'typeFrais' => function ($query) use ($ecoleId) {
                                                    $query->where('ecole_id', $ecoleId);
                                                },
                                            ]);
                                    },
                                ]);
                        },
                    ]);
            },
            'recu' => function ($query) use ($ecoleId) {
                $query->where('ecole_id', $ecoleId);
            },
            'annulation' => function ($query) use ($ecoleId) {
                $query->where('ecole_id', $ecoleId)
                    ->with([
                        'utilisateur' => function ($query) use ($ecoleId) {
                            $query->where('ecole_id', $ecoleId);
                        },
                    ]);
            },
        ]);

        return view('frais.paiements.show', compact('paiement'));
    }

    /*
    |--------------------------------------------------------------------------
    | ANNULER UN PAIEMENT
    |--------------------------------------------------------------------------
    */

    public function annuler(Request $request, Paiement $paiement)
    {
        $this->verifierPermission('frais.paiements_annuler');
        $this->verifierPaiement($paiement);

        $ecoleId = $this->ecoleId();

        $donnees = $request->validate([
            'motif' => [
                'required',
                'string',
                'min:5',
                'max:2000',
            ],
        ], [
            'motif.required' => 'Le motif de l’annulation est obligatoire.',
            'motif.min' => 'Le motif doit contenir au moins 5 caractères.',
        ]);

        DB::transaction(function () use ($paiement, $donnees, $ecoleId) {

            Eleve::where('ecole_id', $ecoleId)
                ->whereKey($paiement->eleve_id)
                ->lockForUpdate()
                ->firstOrFail();

            // Recharger et verrouiller le paiement dans son établissement.
            $paiement = Paiement::where('ecole_id', $ecoleId)
                ->whereKey($paiement->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($paiement->statut === 'annule') {
                abort(422, 'Ce paiement est déjà annulé.');
            }

            // Récupérer uniquement les détails de ce paiement et de cette école.
            $details = DetailPaiement::where('ecole_id', $ecoleId)
                ->where('paiement_id', $paiement->id)
                ->get();

            $idsFrais = $details
                ->pluck('eleve_frais_id')
                ->unique()
                ->values();

            if ($idsFrais->isEmpty()) {
                abort(422, 'Aucun frais associé à ce paiement.');
            }

            // Verrouiller les frais appartenant au même établissement.
            $lignes = EleveFrais::where('ecole_id', $ecoleId)
                ->where('eleve_id', $paiement->eleve_id)
                ->whereIn('id', $idsFrais)
                ->lockForUpdate()
                ->get();

            if ($lignes->count() !== $idsFrais->count()) {
                abort(422, 'Certains frais associés à ce paiement sont invalides.');
            }

            // Conserver la trace de l'annulation.
            AnnulationPaiement::create([
                'ecole_id' => $ecoleId,
                'paiement_id' => $paiement->id,
                'user_id' => auth()->id(),
                'motif' => $donnees['motif'],
                'date_annulation' => now(),
            ]);

            $paiement->update([
                'statut' => 'annule',
            ]);

            // Recalculer les statuts des frais concernés.
            foreach ($lignes as $ligne) {

                // Ne jamais réactiver une créance annulée.
                if ($ligne->statut === 'annule') {
                    continue;
                }

                $montantPaye = $this->montantDejaPaye($ligne, $ecoleId);

                $ligne->update([
                    'statut' => $this->determinerStatut(
                        (float) $ligne->montant_du,
                        $montantPaye
                    ),
                ]);
            }
        });

        return redirect()
            ->route('frais.paiements.show', $paiement)
            ->with('success', 'Le paiement a été annulé. Son historique est conservé.');
    }
}