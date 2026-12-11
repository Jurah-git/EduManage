<?php
namespace App\Http\Controllers;

use App\Models\AnneeScolaire;
use App\Models\Classe;
use App\Models\Eleve;
use App\Models\Inscription;
use App\Services\GenerationAutomatiqueFrais;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class InscriptionController extends Controller
{
    /**
     * Récupérer l'établissement de l'utilisateur connecté.
     */
    private function ecoleId(): int
    {
        $user = auth()->user();

        abort_if(
            ! $user || ! $user->ecole_id,
            403,
            'Aucun établissement associé à votre compte.'
        );

        return (int) $user->ecole_id;
    }

    /**
     * Vérifier qu'une inscription appartient à l'établissement.
     */
    private function verifierInscription(Inscription $inscription, int $ecoleId): void
    {
        abort_unless(
            (int) $inscription->ecole_id === $ecoleId,
            404,
            'Cette inscription est introuvable dans votre établissement.'
        );
    }

    /**
     * LISTE DES INSCRIPTIONS
     */
    public function index(Request $request)
    {
        $ecoleId = $this->ecoleId();

        $query = Inscription::where('ecole_id', $ecoleId)
            ->with([
                'eleve'         => function ($q) use ($ecoleId) {
                    $q->where('ecole_id', $ecoleId);
                },
                'classe'        => function ($q) use ($ecoleId) {
                    $q->where('ecole_id', $ecoleId);
                },
                'anneeScolaire' => function ($q) use ($ecoleId) {
                    $q->where('ecole_id', $ecoleId);
                },
            ]);

        // Recherche par nom, prénom ou matricule.
        if ($request->filled('recherche')) {
            $recherche = $request->recherche;

            $query->whereHas('eleve', function ($q) use ($recherche, $ecoleId) {
                $q->where('ecole_id', $ecoleId)
                    ->where(function ($subQuery) use ($recherche) {
                        $subQuery->where('nom', 'like', "%{$recherche}%")
                            ->orWhere('prenom', 'like', "%{$recherche}%")
                            ->orWhere('matricule', 'like', "%{$recherche}%");
                    });
            });
        }

        // Filtre par année scolaire.
        if ($request->filled('annee_scolaire_id')) {
            $query->where('annee_scolaire_id', $request->annee_scolaire_id);
        }

        // Filtre par classe.
        if ($request->filled('classe_id')) {
            $query->where('classe_id', $request->classe_id);
        }

        // Filtre par statut.
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        $inscriptions = $query
            ->latest('date_inscription')
            ->paginate(10)
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | STATISTIQUES DE L'ÉTABLISSEMENT
        |--------------------------------------------------------------------------
        */

        $totalInscriptions = Inscription::where('ecole_id', $ecoleId)
            ->count();

        $totalValidees = Inscription::where('ecole_id', $ecoleId)
            ->where('statut', 'validee')
            ->count();

        $totalEnAttente = Inscription::where('ecole_id', $ecoleId)
            ->where('statut', 'en_attente')
            ->count();

        $anneesScolaires = AnneeScolaire::where('ecole_id', $ecoleId)
            ->orderBy('date_debut', 'desc')
            ->get();

        $classes = Classe::where('ecole_id', $ecoleId)
            ->orderBy('nom')
            ->get();

        return view('inscriptions.index', compact(
            'inscriptions',
            'anneesScolaires',
            'classes',
            'totalInscriptions',
            'totalValidees',
            'totalEnAttente',
        ));
    }

    /**
     * FORMULAIRE NOUVELLE INSCRIPTION
     */
    public function create()
    {
        $ecoleId = $this->ecoleId();

        $eleves = Eleve::where('ecole_id', $ecoleId)
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get();

        $classes = Classe::where('ecole_id', $ecoleId)
            ->orderBy('nom')
            ->get();

        // Élèves ayant déjà un historique d'inscription.
        $elevesAvecHistorique = Inscription::where('ecole_id', $ecoleId)
            ->pluck('eleve_id')
            ->unique()
            ->values()
            ->toArray();

        $anneeScolaire = AnneeScolaire::where('ecole_id', $ecoleId)
            ->where('active', true)
            ->first();

        return view('inscriptions.create', compact(
            'eleves',
            'classes',
            'anneeScolaire',
            'elevesAvecHistorique'
        ));
    }

    /**
     * ENREGISTRER UNE INSCRIPTION
     */
    public function store(Request $request)
    {
        $ecoleId = $this->ecoleId();

        $validated = $request->validate([
            'eleve_id'          => [
                'required',
                'integer',
                Rule::exists('eleves', 'id')
                    ->where('ecole_id', $ecoleId),
            ],
            'classe_id'         => [
                'required',
                'integer',
                Rule::exists('classes', 'id')
                    ->where('ecole_id', $ecoleId),
            ],
            'annee_scolaire_id' => [
                'required',
                'integer',
                Rule::exists('annee_scolaires', 'id')
                    ->where('ecole_id', $ecoleId),
            ],
            'date_inscription'  => 'required|date',
            'type'              => 'nullable|in:nouvelle_inscription,reinscription',
            'observations'      => 'nullable|string|max:5000',
        ]);

        // Vérifier qu'une année scolaire active existe.
        $anneeActive = AnneeScolaire::where('ecole_id', $ecoleId)
            ->where('active', true)
            ->first();

        if (! $anneeActive) {
            return back()
                ->withInput()
                ->withErrors([
                    'annee_scolaire_id' => 'Aucune année scolaire active n’est configurée.',
                ]);
        }

        // Vérifier que l'inscription concerne bien l'année active.
        if ((int) $validated['annee_scolaire_id'] !== (int) $anneeActive->id) {
            return back()
                ->withInput()
                ->withErrors([
                    'annee_scolaire_id' => 'L’inscription doit être effectuée pour l’année scolaire active.',
                ]);
        }

        // Vérifier les doublons dans le même établissement.
        $existe = Inscription::where('ecole_id', $ecoleId)
            ->where('eleve_id', $validated['eleve_id'])
            ->where('annee_scolaire_id', $validated['annee_scolaire_id'])
            ->exists();

        if ($existe) {
            return back()
                ->withInput()
                ->withErrors([
                    'eleve_id' => 'Cet élève possède déjà une inscription pour cette année scolaire.',
                ]);
        }

        // Déterminer automatiquement le type d'inscription.
        $dejaInscrit = Inscription::where('ecole_id', $ecoleId)
            ->where('eleve_id', $validated['eleve_id'])
            ->exists();

        $typeAutomatique = $dejaInscrit
            ? 'reinscription'
            : 'nouvelle_inscription';

        // Enregistrer l'inscription.
        Inscription::create([
            'ecole_id'          => $ecoleId,
            'eleve_id'          => $validated['eleve_id'],
            'classe_id'         => $validated['classe_id'],
            'annee_scolaire_id' => $validated['annee_scolaire_id'],
            'date_inscription'  => $validated['date_inscription'],
            'type'              => $typeAutomatique,
            'statut'            => 'en_attente',
            'observations'      => $validated['observations'] ?? null,
        ]);

        return redirect()
            ->route('inscriptions.index')
            ->with('success', 'Inscription enregistrée avec succès.');
    }

    /**
     * DÉTAIL D'UNE INSCRIPTION
     */
    public function show(Inscription $inscription)
    {
        $ecoleId = $this->ecoleId();

        $this->verifierInscription($inscription, $ecoleId);

        $inscription->load([
            'eleve'         => function ($query) use ($ecoleId) {
                $query->where('ecole_id', $ecoleId);
            },
            'classe'        => function ($query) use ($ecoleId) {
                $query->where('ecole_id', $ecoleId);
            },
            'anneeScolaire' => function ($query) use ($ecoleId) {
                $query->where('ecole_id', $ecoleId);
            },
        ]);

        return view('inscriptions.show', compact('inscription'));
    }

    /**
     * FORMULAIRE MODIFICATION INSCRIPTION
     */
    public function edit(Inscription $inscription)
    {
        $ecoleId = $this->ecoleId();

        $this->verifierInscription($inscription, $ecoleId);

        $inscription->load([
            'eleve'         => function ($query) use ($ecoleId) {
                $query->where('ecole_id', $ecoleId);
            },
            'classe'        => function ($query) use ($ecoleId) {
                $query->where('ecole_id', $ecoleId);
            },
            'anneeScolaire' => function ($query) use ($ecoleId) {
                $query->where('ecole_id', $ecoleId);
            },
        ]);

        $eleves = Eleve::where('ecole_id', $ecoleId)
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get();

        $classes = Classe::where('ecole_id', $ecoleId)
            ->orderBy('nom')
            ->get();

        // Élèves ayant déjà un historique d'inscription.
        $elevesAvecHistorique = Inscription::where('ecole_id', $ecoleId)
            ->where('id', '!=', $inscription->id)
            ->pluck('eleve_id')
            ->unique()
            ->values()
            ->toArray();

        $anneesScolaires = AnneeScolaire::where('ecole_id', $ecoleId)
            ->orderBy('date_debut', 'desc')
            ->get();

        return view('inscriptions.edit', compact(
            'inscription',
            'eleves',
            'classes',
            'anneesScolaires',
            'elevesAvecHistorique'
        ));
    }

    /**
     * METTRE À JOUR UNE INSCRIPTION
     */
    public function update(
        Request $request,
        Inscription $inscription,
        GenerationAutomatiqueFrais $generationFrais
    ) {
        $ecoleId = $this->ecoleId();

        $this->verifierInscription($inscription, $ecoleId);

        $validated = $request->validate([
            'eleve_id'          => [
                'required',
                'integer',
                Rule::exists('eleves', 'id')
                    ->where('ecole_id', $ecoleId),
            ],
            'classe_id'         => [
                'required',
                'integer',
                Rule::exists('classes', 'id')
                    ->where('ecole_id', $ecoleId),
            ],
            'annee_scolaire_id' => [
                'required',
                'integer',
                Rule::exists('annee_scolaires', 'id')
                    ->where('ecole_id', $ecoleId),
            ],
            'date_inscription'  => 'required|date',
            'type'              => 'nullable|in:nouvelle_inscription,reinscription',
            'statut'            => 'required|in:en_attente,validee,annulee',
            'observations'      => 'nullable|string|max:5000',
        ]);

        // Une inscription déjà validée ne doit pas changer d'élève,
        // de classe, d'année scolaire ou de date.
        if ($inscription->statut === 'validee') {
            $modificationInterdite =
            (int) $inscription->eleve_id !== (int) $validated['eleve_id']
            || (int) $inscription->classe_id !== (int) $validated['classe_id']
            || (int) $inscription->annee_scolaire_id !== (int) $validated['annee_scolaire_id']
            || Carbon::parse($inscription->date_inscription)->toDateString()
            !== Carbon::parse($validated['date_inscription'])->toDateString();

            if ($modificationInterdite) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'statut' => 'Une inscription déjà validée ne peut plus changer d’élève, de classe, d’année scolaire ou de date.',
                    ]);
            }
        }

        // Empêcher de dévalider une inscription déjà validée.
        if (
            $inscription->statut === 'validee'
            && $validated['statut'] !== 'validee'
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'statut' => 'Une inscription déjà validée ne peut pas être remise en attente ou annulée depuis cette page.',
                ]);
        }

        // Vérifier qu'une année scolaire active existe.
        $anneeActive = AnneeScolaire::where('ecole_id', $ecoleId)
            ->where('active', true)
            ->first();

        if (! $anneeActive) {
            return back()
                ->withInput()
                ->withErrors([
                    'annee_scolaire_id' => 'Aucune année scolaire active n’est configurée.',
                ]);
        }

        // Vérifier que la modification concerne l'année active.
        if ((int) $validated['annee_scolaire_id'] !== (int) $anneeActive->id) {
            return back()
                ->withInput()
                ->withErrors([
                    'annee_scolaire_id' => 'La modification doit concerner l’année scolaire active.',
                ]);
        }

        // Vérifier les doublons dans le même établissement.
        $existe = Inscription::where('ecole_id', $ecoleId)
            ->where('eleve_id', $validated['eleve_id'])
            ->where('annee_scolaire_id', $validated['annee_scolaire_id'])
            ->where('id', '!=', $inscription->id)
            ->exists();

        if ($existe) {
            return back()
                ->withInput()
                ->withErrors([
                    'eleve_id' => 'Cet élève possède déjà une inscription pour cette année scolaire.',
                ]);
        }

        // Déterminer le type selon l'historique de l'élève.
        $dejaInscrit = Inscription::where('ecole_id', $ecoleId)
            ->where('eleve_id', $validated['eleve_id'])
            ->where('id', '!=', $inscription->id)
            ->exists();

        $typeAutomatique = $dejaInscrit
            ? 'reinscription'
            : 'nouvelle_inscription';

        $ancienStatut = $inscription->statut;

        /*
        |--------------------------------------------------------------------------
        | ENREGISTREMENT ET GÉNÉRATION AUTOMATIQUE DES FRAIS
        |--------------------------------------------------------------------------
        */

        DB::transaction(function () use (
            $inscription,
            $validated,
            $typeAutomatique,
            $ancienStatut,
            $generationFrais,
            $ecoleId
        ) {
            // Recharger et verrouiller l'inscription dans son établissement.
            $inscriptionVerrouillee = Inscription::where('ecole_id', $ecoleId)
                ->whereKey($inscription->id)
                ->lockForUpdate()
                ->firstOrFail();

            $inscriptionVerrouillee->update([
                'eleve_id'          => $validated['eleve_id'],
                'classe_id'         => $validated['classe_id'],
                'annee_scolaire_id' => $validated['annee_scolaire_id'],
                'date_inscription'  => $validated['date_inscription'],
                'type'              => $typeAutomatique,
                'statut'            => $validated['statut'],
                'observations'      => $validated['observations'] ?? $inscriptionVerrouillee->observations,
            ]);

            // Générer les frais uniquement lors du passage
            // d'une inscription non validée à une inscription validée.
            if (
                $ancienStatut !== 'validee'
                && $inscriptionVerrouillee->statut === 'validee'
            ) {
                $generationFrais->genererFraisInscription(
                    $inscriptionVerrouillee
                );
            }
        });

        return redirect()
            ->route('inscriptions.show', $inscription->id)
            ->with('success', 'Inscription mise à jour avec succès.');
    }

    /**
     * SUPPRIMER UNE INSCRIPTION
     */
    public function destroy(Inscription $inscription)
    {
        $ecoleId = $this->ecoleId();

        $this->verifierInscription($inscription, $ecoleId);

        // Empêcher la suppression d'une inscription validée.
        if ($inscription->statut === 'validee') {
            return redirect()
                ->route('inscriptions.index')
                ->with('error', 'Impossible de supprimer une inscription validée.');
        }

        $inscription->delete();

        return redirect()
            ->route('inscriptions.index')
            ->with('success', 'Inscription supprimée avec succès.');
    }
}