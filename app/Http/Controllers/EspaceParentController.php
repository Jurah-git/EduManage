<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\Periode;
use App\Models\Bulletin;
use App\Models\EleveFrais;
use App\Models\Paiement;
use Illuminate\Http\Request;

class EspaceParentController extends Controller
{
    /**
     * Récupérer le parent connecté dans son établissement.
     */
    private function parentConnecte(Request $request)
    {
        $user = $request->user();

        abort_if(
            ! $user || ! $user->ecole_id,
            403,
            'Aucun établissement associé à votre compte.'
        );

        $parent = $user->parentEleve()
            ->where('ecole_id', $user->ecole_id)
            ->first();

        abort_if(
            ! $parent,
            403,
            'Aucune fiche parent n’est associée à votre compte.'
        );

        return $parent;
    }

    /**
     * Tableau de bord personnel du parent.
     */
    public function dashboard(Request $request)
    {
        $parent = $this->parentConnecte($request);

        $ecoleId = $parent->ecole_id;

        $parent->load([
            'eleves' => function ($query) use ($ecoleId) {
                $query->where('eleves.ecole_id', $ecoleId)
                    ->with([
                        'classe' => function ($classeQuery) use ($ecoleId) {
                            $classeQuery->where('ecole_id', $ecoleId);
                        },
                    ])
                    ->orderBy('nom')
                    ->orderBy('prenom');
            },
        ]);

        return view('parent.dashboard', compact('parent'));
    }

    /**
     * Consulter les informations des enfants.
     */
    public function mesEnfants(Request $request)
    {
        $parent = $this->parentConnecte($request);

        $ecoleId = $parent->ecole_id;

        $eleves = $parent->eleves()
            ->where('eleves.ecole_id', $ecoleId)
            ->with([
                'classe' => function ($query) use ($ecoleId) {
                    $query->where('ecole_id', $ecoleId);
                },
            ])
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get();

        return view('parent.enfants', compact('parent', 'eleves'));
    }

    /**
     * Consulter les emplois du temps publiés des enfants.
     */
    public function emploiTemps(Request $request)
    {
        $parent = $this->parentConnecte($request);

        $ecoleId = $parent->ecole_id;

        $eleves = $parent->eleves()
            ->where('eleves.ecole_id', $ecoleId)
            ->with([
                'classe' => function ($classeQuery) use ($ecoleId) {
                    $classeQuery->where('ecole_id', $ecoleId)
                        ->with([
                            'emploisTemps' => function ($query) use ($ecoleId) {
                                $query->where('ecole_id', $ecoleId)
                                    ->where('statut', 'publie')
                                    ->with([
                                        'anneeScolaire' => function ($anneeQuery) use ($ecoleId) {
                                            $anneeQuery->where('ecole_id', $ecoleId);
                                        },
                                        'creneaux' => function ($creneauQuery) use ($ecoleId) {
                                            $creneauQuery->where('ecole_id', $ecoleId)
                                                ->with([
                                                    'matiere' => function ($matiereQuery) use ($ecoleId) {
                                                        $matiereQuery->where('ecole_id', $ecoleId);
                                                    },
                                                    'enseignant' => function ($enseignantQuery) use ($ecoleId) {
                                                        $enseignantQuery->where('ecole_id', $ecoleId);
                                                    },
                                                    'salle' => function ($salleQuery) use ($ecoleId) {
                                                        $salleQuery->where('ecole_id', $ecoleId);
                                                    },
                                                ]);
                                        },
                                    ]);
                            },
                        ]);
                },
            ])
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get();

        $jours = [
            'Lundi',
            'Mardi',
            'Mercredi',
            'Jeudi',
            'Vendredi',
            'Samedi',
        ];

        return view(
            'parent.emploi-temps',
            compact('parent', 'eleves', 'jours')
        );
    }

    /**
     * Consulter les notes et bulletins des enfants.
     */
    public function notes(Request $request)
    {
        $parent = $this->parentConnecte($request);

        $ecoleId = $parent->ecole_id;

        // Récupérer uniquement les enfants du parent.
        $eleves = $parent->eleves()
            ->where('eleves.ecole_id', $ecoleId)
            ->with([
                'classe' => function ($query) use ($ecoleId) {
                    $query->where('ecole_id', $ecoleId);
                },
            ])
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get();

        // Sélection de l'enfant.
        $enfantId = $request->query('enfant');

        if ($enfantId !== null) {
            abort_unless(
                ctype_digit((string) $enfantId),
                404
            );

            $enfant = $eleves->firstWhere(
                'id',
                (int) $enfantId
            );

            abort_if(
                ! $enfant,
                404,
                'Cet élève ne fait pas partie de votre espace parent.'
            );
        } else {
            $enfant = $eleves->first();
        }

        $notes = collect();
        $bulletins = collect();

        if ($enfant) {
            // Notes de l'enfant dans son établissement.
            $notes = Note::with([
                    'matiere' => function ($query) use ($ecoleId) {
                        $query->where('ecole_id', $ecoleId);
                    },
                    'periode' => function ($query) use ($ecoleId) {
                        $query->where('ecole_id', $ecoleId);
                    },
                ])
                ->where('ecole_id', $ecoleId)
                ->where('eleve_id', $enfant->id)
                ->orderBy('periode_id')
                ->orderBy('matiere_id')
                ->orderBy('type')
                ->get();

            // Bulletins de l'enfant dans son établissement.
            $bulletins = Bulletin::where('ecole_id', $ecoleId)
                ->where('eleve_id', $enfant->id)
                ->latest()
                ->get();

            foreach ($bulletins as $bulletin) {
                $this->preparerBulletin($bulletin, $ecoleId);
            }
        }

        return view(
            'parent.notes',
            compact(
                'parent',
                'eleves',
                'enfant',
                'notes',
                'bulletins'
            )
        );
    }

    /**
     * Consulter les frais et écolages des enfants du parent.
     * Consultation uniquement : aucune opération financière.
     */
    public function frais(Request $request)
    {
        $parent = $this->parentConnecte($request);

        $ecoleId = $parent->ecole_id;

        // Enfants liés au parent connecté.
        $eleves = $parent->eleves()
            ->where('eleves.ecole_id', $ecoleId)
            ->with([
                'classe' => function ($query) use ($ecoleId) {
                    $query->where('ecole_id', $ecoleId);
                },
            ])
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get();

        $idsEleves = $eleves->pluck('id');

        // Frais de ces enfants uniquement.
        $frais = EleveFrais::query()
            ->where('ecole_id', $ecoleId)
            ->whereIn('eleve_id', $idsEleves)
            ->withSum([
                'detailsPaiements as montant_paye' => function ($query) use ($ecoleId) {
                    $query->whereHas('paiement', function ($paiementQuery) use ($ecoleId) {
                        $paiementQuery->where('ecole_id', $ecoleId)
                            ->where('statut', 'valide');
                    });
                },
            ], 'montant_paye')
            ->orderBy('date_echeance')
            ->get();

        // Calculer le montant payé et le reste pour chaque frais.
        foreach ($frais as $ligne) {
            $montantDu = (float) $ligne->montant_du;
            $montantPaye = (float) ($ligne->montant_paye ?? 0);

            $reste = max(0, round($montantDu - $montantPaye, 2));

            $ligne->setAttribute('montant_paye', $montantPaye);
            $ligne->setAttribute('reste_a_payer', $reste);

            // Déterminer le statut réel selon les paiements validés.
            if ($reste <= 0.009) {
                $statutReel = 'paye';
            } elseif ($montantPaye > 0) {
                $statutReel = 'partiel';
            } else {
                $statutReel = 'impaye';
            }

            $ligne->setAttribute('statut_reel', $statutReel);
        }

        // Regrouper les frais par enfant.
        $fraisParEleve = $frais->groupBy('eleve_id');

        return view('parent.frais', compact(
            'parent',
            'eleves',
            'frais',
            'fraisParEleve'
        ));
    }

    /**
     * Consulter l'historique des paiements des enfants.
     */
    public function historiquePaiements(Request $request)
    {
        $parent = $this->parentConnecte($request);

        $ecoleId = $parent->ecole_id;

        // Enfants liés au parent connecté.
        $eleves = $parent->eleves()
            ->where('eleves.ecole_id', $ecoleId)
            ->with([
                'classe' => function ($query) use ($ecoleId) {
                    $query->where('ecole_id', $ecoleId);
                },
            ])
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get();

        $idsEleves = $eleves->pluck('id');

        // Paiements des enfants et de l'établissement uniquement.
        $paiements = Paiement::query()
            ->where('ecole_id', $ecoleId)
            ->whereIn('eleve_id', $idsEleves)
            ->with([
                'eleve' => function ($query) use ($ecoleId) {
                    $query->where('ecole_id', $ecoleId)
                        ->with([
                            'classe' => function ($classeQuery) use ($ecoleId) {
                                $classeQuery->where('ecole_id', $ecoleId);
                            },
                        ]);
                },
                'details' => function ($query) use ($ecoleId) {
                    $query->where('ecole_id', $ecoleId)
                        ->with([
                            'eleveFrais' => function ($fraisQuery) use ($ecoleId) {
                                $fraisQuery->where('ecole_id', $ecoleId);
                            },
                        ]);
                },
            ])
            ->orderByDesc('date_paiement')
            ->get();

        return view('parent.historique-paiements', compact(
            'parent',
            'eleves',
            'paiements'
        ));
    }

    /**
     * Préparer l'image et les périodes d'un bulletin.
     */
    private function preparerBulletin(
        Bulletin $bulletin,
        int $ecoleId
    ): void {
        $bulletin->image_src = null;
        $bulletin->periode_noms = [];

        // Vérifier l'image Base64.
        $image = $bulletin->image_base64;

        if (
            is_string($image) &&
            preg_match(
                '/^data:image\/(png|jpeg|jpg|gif|webp);base64,(.*)$/s',
                $image,
                $matches
            )
        ) {
            $decoded = base64_decode($matches[2], true);

            if ($decoded !== false) {
                $bulletin->image_src = $image;
            }
        }

        // Récupérer uniquement les périodes du même établissement.
        $ids = array_filter(
            array_map(
                'intval',
                explode(',', (string) $bulletin->periodes_ids)
            ),
            fn ($id) => $id > 0
        );

        if (! empty($ids)) {
            $bulletin->periode_noms = Periode::where('ecole_id', $ecoleId)
                ->whereIn('id', $ids)
                ->orderBy('date_debut')
                ->pluck('nom')
                ->toArray();
        }
    }
}