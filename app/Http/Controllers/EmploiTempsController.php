<?php
namespace App\Http\Controllers;

use App\Models\AnneeScolaire;
use App\Models\Classe;
use App\Models\EmploiTemps;
use App\Models\Enseignant;
use App\Models\Matiere;
use App\Models\Salle;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EmploiTempsController extends Controller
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
     * Vérifier qu'un emploi du temps appartient à l'établissement.
     */
    private function verifierEmploiTemps(EmploiTemps $emploiTemps): void
    {
        $ecoleId = $this->ecoleId();

        abort_unless(
            (int) $emploiTemps->ecole_id === $ecoleId,
            404
        );

        abort_unless(
            Classe::where('id', $emploiTemps->classe_id)
                ->where('ecole_id', $ecoleId)
                ->exists(),
            404
        );

        abort_unless(
            AnneeScolaire::where('id', $emploiTemps->annee_scolaire_id)
                ->where('ecole_id', $ecoleId)
                ->exists(),
            404
        );
    }

    /**
     * Vérifier que les données liées appartiennent à l'établissement.
     */
    private function verifierRelations(
        int $classeId,
        int $anneeScolaireId
    ): void {
        $ecoleId = $this->ecoleId();

        abort_unless(
            Classe::where('id', $classeId)
                ->where('ecole_id', $ecoleId)
                ->exists(),
            404
        );

        abort_unless(
            AnneeScolaire::where('id', $anneeScolaireId)
                ->where('ecole_id', $ecoleId)
                ->exists(),
            404
        );
    }

    /*
    |--------------------------------------------------------------------------
    | LISTE DES EMPLOIS DU TEMPS
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        abort_unless(
            auth()->user()->aPermission('emploi_temps.voir'),
            403
        );

        $ecoleId = $this->ecoleId();

        $query = EmploiTemps::where('ecole_id', $ecoleId)
            ->with([
                'classe'        => function ($query) use ($ecoleId) {
                    $query->where('ecole_id', $ecoleId);
                },
                'anneeScolaire' => function ($query) use ($ecoleId) {
                    $query->where('ecole_id', $ecoleId);
                },
            ])
            ->withCount([
                'creneaux' => function ($query) use ($ecoleId) {
                    $query->where('ecole_id', $ecoleId);
                },
            ]);

        if ($request->filled('classe_id')) {
            $query->where('classe_id', $request->classe_id);
        }

        if ($request->filled('annee_scolaire_id')) {
            $query->where(
                'annee_scolaire_id',
                $request->annee_scolaire_id
            );
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        $emploisTemps = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $classes = Classe::where('ecole_id', $ecoleId)
            ->orderBy('id')
            ->get();

        $anneesScolaires = AnneeScolaire::where('ecole_id', $ecoleId)
            ->orderByDesc('id')
            ->get();

        return view('emplois_temps.index', compact(
            'emploisTemps',
            'classes',
            'anneesScolaires'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | FORMULAIRE DE CRÉATION
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        abort_unless(
            auth()->user()->aPermission('emploi_temps.creer'),
            403
        );

        $ecoleId = $this->ecoleId();

        $classes = Classe::where('ecole_id', $ecoleId)
            ->orderBy('id')
            ->get();

        $anneesScolaires = AnneeScolaire::where('ecole_id', $ecoleId)
            ->orderByDesc('id')
            ->get();

        return view('emplois_temps.create', compact(
            'classes',
            'anneesScolaires'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | ENREGISTRER UN EMPLOI DU TEMPS
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        abort_unless(
            auth()->user()->aPermission('emploi_temps.creer'),
            403
        );

        $ecoleId = $this->ecoleId();

        $validated = $request->validate([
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

            'titre'             => [
                'nullable',
                'string',
                'max:255',
            ],
        ]);

        $this->verifierRelations(
            (int) $validated['classe_id'],
            (int) $validated['annee_scolaire_id']
        );

        $existe = EmploiTemps::where('ecole_id', $ecoleId)
            ->where('classe_id', $validated['classe_id'])
            ->where(
                'annee_scolaire_id',
                $validated['annee_scolaire_id']
            )
            ->exists();

        if ($existe) {
            return back()
                ->withInput()
                ->withErrors([
                    'classe_id' =>
                    'Un emploi du temps existe déjà pour cette classe et cette année scolaire.',
                ]);
        }

        $emploiTemps = EmploiTemps::create([
             ...$validated,
            'ecole_id' => $ecoleId,
            'statut'   => 'brouillon',
        ]);

        return redirect()
            ->route('emplois-temps.show', $emploiTemps)
            ->with('success', 'Emploi du temps créé avec succès.');
    }

    /*
    |--------------------------------------------------------------------------
    | VOIR LES DÉTAILS
    |--------------------------------------------------------------------------
    */

    public function show(EmploiTemps $emploiTemps)
    {
        abort_unless(
            auth()->user()->aPermission('emploi_temps.show'),
            403
        );

        $this->verifierEmploiTemps($emploiTemps);

        $ecoleId = $this->ecoleId();

        $emploiTemps->load([
            'classe'        => function ($query) use ($ecoleId) {
                $query->where('ecole_id', $ecoleId);
            },
            'anneeScolaire' => function ($query) use ($ecoleId) {
                $query->where('ecole_id', $ecoleId);
            },
            'creneaux'      => function ($query) use ($ecoleId) {
                $query->where('ecole_id', $ecoleId)
                    ->with([
                        'matiere'    => function ($q) use ($ecoleId) {
                            $q->where('ecole_id', $ecoleId);
                        },
                        'enseignant' => function ($q) use ($ecoleId) {
                            $q->where('ecole_id', $ecoleId);
                        },
                        'salle'      => function ($q) use ($ecoleId) {
                            $q->where('ecole_id', $ecoleId);
                        },
                    ]);
            },
        ]);

        $matieres = Matiere::where('ecole_id', $ecoleId)
            ->whereHas('classes', function ($query) use ($emploiTemps, $ecoleId) {
                $query->where('classes.id', $emploiTemps->classe_id)
                    ->where('classes.ecole_id', $ecoleId);
            })
            ->orderBy('nom')
            ->get();

        $enseignants = Enseignant::where('ecole_id', $ecoleId)
            ->orderBy('nom')
            ->get();

        $salles = Salle::where('ecole_id', $ecoleId)
            ->orderBy('nom')
            ->get();

        return view('emplois_temps.show', compact(
            'emploiTemps',
            'matieres',
            'enseignants',
            'salles'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | FORMULAIRE DE MODIFICATION
    |--------------------------------------------------------------------------
    */

    public function edit(EmploiTemps $emploiTemps)
    {
        abort_unless(
            auth()->user()->aPermission('emploi_temps.modifier'),
            403
        );

        $this->verifierEmploiTemps($emploiTemps);

        if ($emploiTemps->statut === 'publie') {
            return redirect()
                ->route('emplois-temps.show', $emploiTemps)
                ->with(
                    'error',
                    'Un emploi du temps publié ne peut pas être modifié.'
                );
        }

        $ecoleId = $this->ecoleId();

        $classes = Classe::where('ecole_id', $ecoleId)
            ->orderBy('id')
            ->get();

        $anneesScolaires = AnneeScolaire::where('ecole_id', $ecoleId)
            ->orderByDesc('id')
            ->get();

        return view('emplois_temps.edit', compact(
            'emploiTemps',
            'classes',
            'anneesScolaires'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | METTRE À JOUR
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, EmploiTemps $emploiTemps)
    {
        abort_unless(
            auth()->user()->aPermission('emploi_temps.modifier'),
            403
        );

        $this->verifierEmploiTemps($emploiTemps);

        if ($emploiTemps->statut === 'publie') {
            return redirect()
                ->route('emplois-temps.show', $emploiTemps)
                ->with(
                    'error',
                    'Un emploi du temps publié ne peut pas être modifié.'
                );
        }

        $ecoleId = $this->ecoleId();

        $validated = $request->validate([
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

            'titre'             => [
                'nullable',
                'string',
                'max:255',
            ],
        ]);

        $this->verifierRelations(
            (int) $validated['classe_id'],
            (int) $validated['annee_scolaire_id']
        );

        $existe = EmploiTemps::where('ecole_id', $ecoleId)
            ->where('classe_id', $validated['classe_id'])
            ->where(
                'annee_scolaire_id',
                $validated['annee_scolaire_id']
            )
            ->where('id', '!=', $emploiTemps->id)
            ->exists();

        if ($existe) {
            return back()
                ->withInput()
                ->withErrors([
                    'classe_id' =>
                    'Un emploi du temps existe déjà pour cette classe et cette année scolaire.',
                ]);
        }

        $emploiTemps->update([
             ...$validated,
            'ecole_id' => $ecoleId,
        ]);

        return redirect()
            ->route('emplois-temps.show', $emploiTemps)
            ->with('success', 'Emploi du temps modifié avec succès.');
    }

    /*
    |--------------------------------------------------------------------------
    | SUPPRIMER
    |--------------------------------------------------------------------------
    */

    public function destroy(EmploiTemps $emploiTemps)
    {
        abort_unless(
            auth()->user()->aPermission('emploi_temps.supprimer'),
            403
        );

        $this->verifierEmploiTemps($emploiTemps);

        if ($emploiTemps->statut === 'publie') {
            return back()->with(
                'error',
                'Un emploi du temps publié ne peut pas être supprimé.'
            );
        }

        $emploiTemps->delete();

        return redirect()
            ->route('emplois-temps.index')
            ->with('success', 'Emploi du temps supprimé avec succès.');
    }

    /*
    |--------------------------------------------------------------------------
    | PUBLIER
    |--------------------------------------------------------------------------
    */

    public function publier(EmploiTemps $emploiTemps)
    {
        abort_unless(
            auth()->user()->aPermission('emploi_temps.valider'),
            403
        );

        $this->verifierEmploiTemps($emploiTemps);

        $ecoleId = $this->ecoleId();

        if (! $emploiTemps->creneaux()
            ->where('ecole_id', $ecoleId)
            ->exists()) {
            return back()->with(
                'error',
                'Ajoute au moins un créneau avant de publier cet emploi du temps.'
            );
        }

        $emploiTemps->update([
            'statut' => 'publie',
        ]);

        return redirect()
            ->route('emplois-temps.show', $emploiTemps)
            ->with('success', 'Emploi du temps publié avec succès.');
    }

    /*
    |--------------------------------------------------------------------------
    | REMETTRE EN BROUILLON
    |--------------------------------------------------------------------------
    */

    public function brouillon(EmploiTemps $emploiTemps)
    {
        abort_unless(
            auth()->user()->aPermission('emploi_temps.valider'),
            403
        );

        $this->verifierEmploiTemps($emploiTemps);

        $emploiTemps->update([
            'statut' => 'brouillon',
        ]);

        return redirect()
            ->route('emplois-temps.show', $emploiTemps)
            ->with('success', 'Emploi du temps remis en brouillon.');
    }

    /*
    |--------------------------------------------------------------------------
    | CONSULTER LES EMPLOIS DU TEMPS PUBLIÉS DES ENFANTS
    |--------------------------------------------------------------------------
    */

    public function emploiTemps(Request $request)
    {
        $ecoleId = $this->ecoleId();

        $user = $request->user();

        abort_unless($user->hasRole('Parent'), 403);

        $parent = $user->parentEleve()
            ->where('ecole_id', $ecoleId)
            ->first();

        abort_if(! $parent, 403);

        $eleves = $parent->eleves()
            ->where('eleves.ecole_id', $ecoleId)
            ->with([
                'classe' => function ($query) use ($ecoleId) {
                    $query->where('classes.ecole_id', $ecoleId)
                        ->with([
                            'emploisTemps' => function ($emploiQuery) use ($ecoleId) {
                                $emploiQuery
                                    ->where('emplois_temps.ecole_id', $ecoleId)
                                    ->where('statut', 'publie')
                                    ->with([
                                        'anneeScolaire' => function ($q) use ($ecoleId) {
                                            $q->where('ecole_id', $ecoleId);
                                        },
                                        'creneaux'      => function ($q) use ($ecoleId) {
                                            $q->where('ecole_id', $ecoleId)
                                                ->with([
                                                    'matiere'    => function ($r) use ($ecoleId) {
                                                        $r->where('ecole_id', $ecoleId);
                                                    },
                                                    'enseignant' => function ($r) use ($ecoleId) {
                                                        $r->where('ecole_id', $ecoleId);
                                                    },
                                                    'salle'      => function ($r) use ($ecoleId) {
                                                        $r->where('ecole_id', $ecoleId);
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

        return view('parent.emploi-temps', compact(
            'parent',
            'eleves'
        ));
    }
}