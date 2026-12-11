<?php

namespace App\Http\Controllers;

use App\Models\Classe;
use App\Models\Eleve;
use App\Models\EleveFrais;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Validation\Rule;

class SituationFinanciereController extends Controller
{
    /**
     * Récupérer l'établissement de l'utilisateur connecté.
     */
    private function ecoleId(): int
    {
        $ecoleId = auth()->user()?->ecole_id;

        abort_unless(
            $ecoleId,
            403,
            "Aucun établissement n'est associé à votre compte."
        );

        return (int) $ecoleId;
    }

    /**
     * Vérifier la permission de consultation.
     */
    private function verifierPermission(): void
    {
        $user = auth()->user();

        abort_unless(
            $user && $user->aPermission('frais.situations_voir'),
            403,
            'Vous n’avez pas la permission de consulter les situations financières.'
        );
    }

    /**
     * Déterminer si l'utilisateur connecté est un parent.
     */
    private function estParent(): bool
    {
        $user = auth()->user();

        return $user && $user->hasRole(['Parent', 'parent']);
    }

    /**
     * Vérifier qu'un élève appartient à l'établissement connecté
     * et qu'un parent consulte uniquement son propre enfant.
     */
    private function verifierAccesEleve(Eleve $eleve): void
    {
        $ecoleId = $this->ecoleId();

        abort_unless(
            (int) $eleve->ecole_id === $ecoleId,
            404
        );

        if ($this->estParent()) {
            $parent = auth()->user()->parentEleve;

            abort_unless(
                $parent &&
                $parent->eleves()
                    ->where('eleves.id', $eleve->id)
                    ->where('eleves.ecole_id', $ecoleId)
                    ->exists(),
                403,
                'Vous n’êtes pas autorisé à consulter la situation financière de cet élève.'
            );
        }
    }

    /**
     * Liste des situations financières de l'établissement.
     */
    public function index(Request $request)
    {
        $this->verifierPermission();

        $ecoleId = $this->ecoleId();
        $user = auth()->user();

        // Années disponibles uniquement dans les frais de cet établissement.
        $annees = EleveFrais::query()
            ->where('ecole_id', $ecoleId)
            ->where('statut', '!=', 'annule')
            ->whereNotNull('annee')
            ->distinct()
            ->orderByDesc('annee')
            ->pluck('annee');

        // Validation des filtres.
        $validated = $request->validate([
            'recherche' => ['nullable', 'string', 'max:100'],
            'classe_id' => [
                'nullable',
                'integer',
                Rule::exists('classes', 'id')
                    ->where('ecole_id', $ecoleId),
            ],
            'annee' => [
                'nullable',
                'string',
                'max:20',
                Rule::in($annees->map(fn ($annee) => (string) $annee)->all()),
            ],
            'statut' => [
                'nullable',
                Rule::in(['aucun', 'paye', 'partiel', 'impaye']),
            ],
        ]);

        // Élèves appartenant exclusivement à l'établissement connecté.
        $query = Eleve::query()
            ->with('classe')
            ->where('ecole_id', $ecoleId)
            ->orderBy('nom')
            ->orderBy('prenom');

        // Recherche par nom, prénom ou matricule.
        if (!empty($validated['recherche'])) {
            $recherche = trim($validated['recherche']);

            $query->where(function ($q) use ($recherche) {
                $q->where('nom', 'like', "%{$recherche}%")
                    ->orWhere('prenom', 'like', "%{$recherche}%")
                    ->orWhere('matricule', 'like', "%{$recherche}%");
            });
        }

        // Filtre par classe du même établissement.
        if (!empty($validated['classe_id'])) {
            $query->where('classe_id', $validated['classe_id']);
        }

        // Restriction des parents à leurs propres enfants.
        if ($this->estParent()) {
            $parent = $user->parentEleve;

            if ($parent) {
                $idsEleves = $parent->eleves()
                    ->where('eleves.ecole_id', $ecoleId)
                    ->pluck('eleves.id');

                $query->whereIn('id', $idsEleves);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        $tousLesEleves = $query->get();

        // Récupération des frais des élèves concernés et de l'établissement.
        $fraisParEleve = EleveFrais::query()
            ->with([
                'detailsPaiements.paiement',
            ])
            ->where('ecole_id', $ecoleId)
            ->where('statut', '!=', 'annule')
            ->whereIn('eleve_id', $tousLesEleves->pluck('id'))
            ->when(
                !empty($validated['annee']),
                function ($q) use ($validated) {
                    $q->where('annee', $validated['annee']);
                }
            )
            ->get()
            ->groupBy('eleve_id');

        // Calcul des situations financières.
        foreach ($tousLesEleves as $eleve) {
            $frais = $fraisParEleve->get($eleve->id, collect());

            $totalDu = $frais->sum(function ($ligne) {
                return (float) $ligne->montant_du;
            });

            $totalPaye = $frais->sum(function ($ligne) {
                return $ligne->detailsPaiements->sum(function ($detail) {
                    return $detail->paiement &&
                        $detail->paiement->statut === 'valide'
                            ? (float) $detail->montant_paye
                            : 0;
                });
            });

            $reste = max(0, $totalDu - $totalPaye);

            if ($totalDu <= 0 && $totalPaye <= 0) {
                $statut = 'aucun';
            } elseif ($reste <= 0.009) {
                $statut = 'paye';
            } elseif ($totalPaye > 0) {
                $statut = 'partiel';
            } else {
                $statut = 'impaye';
            }

            $eleve->setAttribute('total_du', $totalDu);
            $eleve->setAttribute('total_paye', $totalPaye);
            $eleve->setAttribute('reste_a_payer', $reste);
            $eleve->setAttribute('statut_calcule', $statut);
        }

        // Filtre par situation financière calculée.
        if (!empty($validated['statut'])) {
            $statutRecherche = $validated['statut'];

            $tousLesEleves = $tousLesEleves
                ->filter(function ($eleve) use ($statutRecherche) {
                    return $eleve->statut_calcule === $statutRecherche;
                })
                ->values();
        }

        // Totaux correspondant aux filtres sélectionnés.
        $totalGeneralDu = $tousLesEleves->sum('total_du');
        $totalGeneralPaye = $tousLesEleves->sum('total_paye');
        $totalGeneralReste = $tousLesEleves->sum('reste_a_payer');

        // Pagination avec conservation des filtres.
        $parPage = 15;
        $page = LengthAwarePaginator::resolveCurrentPage();

        $eleves = new LengthAwarePaginator(
            $tousLesEleves->forPage($page, $parPage)->values(),
            $tousLesEleves->count(),
            $parPage,
            $page,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        // Classes du même établissement uniquement.
        $classes = Classe::query()
            ->where('ecole_id', $ecoleId)
            ->orderBy('nom')
            ->get();

        return view('frais.situations.index', compact(
            'eleves',
            'classes',
            'annees',
            'totalGeneralDu',
            'totalGeneralPaye',
            'totalGeneralReste'
        ));
    }

    /**
     * Détails de la situation financière d'un élève.
     */
    public function show(Eleve $eleve)
    {
        $this->verifierPermission();

        $this->verifierAccesEleve($eleve);

        $ecoleId = $this->ecoleId();

        $eleve->load('classe');

        // Frais et historique de paiement de cet établissement uniquement.
        $frais = EleveFrais::query()
            ->with([
                'tarifFrais.typeFrais',
                'detailsPaiements.paiement.utilisateur',
                'detailsPaiements.paiement.annulation.utilisateur',
            ])
            ->where('ecole_id', $ecoleId)
            ->where('eleve_id', $eleve->id)
            ->where('statut', '!=', 'annule')
            ->orderByDesc('date_echeance')
            ->get();

        $totalDu = 0;
        $totalPaye = 0;

        foreach ($frais as $ligne) {
            $montantDu = (float) $ligne->montant_du;

            // Seuls les paiements validés sont comptabilisés.
            $montantPaye = $ligne->detailsPaiements->sum(function ($detail) {
                return $detail->paiement &&
                    $detail->paiement->statut === 'valide'
                        ? (float) $detail->montant_paye
                        : 0;
            });

            $reste = max(0, $montantDu - $montantPaye);

            $statutCalcule = $reste <= 0.009
                ? 'paye'
                : ($montantPaye > 0 ? 'partiel' : 'impaye');

            $ligne->setAttribute('montant_paye', $montantPaye);
            $ligne->setAttribute('reste_a_payer', $reste);
            $ligne->setAttribute('statut_calcule', $statutCalcule);

            $totalDu += $montantDu;
            $totalPaye += $montantPaye;
        }

        $resteTotal = max(0, $totalDu - $totalPaye);

        return view('frais.situations.show', compact(
            'eleve',
            'frais',
            'totalDu',
            'totalPaye',
            'resteTotal'
        ));
    }
}