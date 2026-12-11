<?php

namespace App\Http\Controllers;

use App\Models\Eleve;
use App\Models\ParentEleve;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ParentEleveController extends Controller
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
    private function verifierPermission(
        string $permission,
        string $message
    ): void {
        $user = auth()->user();

        if (! $user || ! $user->aPermission($permission)) {
            abort(403, $message);
        }
    }

    /**
     * Vérifier que le parent appartient à l'établissement connecté.
     */
    private function verifierParent(ParentEleve $parent): void
    {
        abort_unless(
            (int) $parent->ecole_id === $this->ecoleId(),
            404
        );
    }

    /**
     * Récupérer les élèves de l'établissement.
     */
    private function elevesEcole(int $ecoleId)
    {
        return Eleve::where('ecole_id', $ecoleId)
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get();
    }

    /**
     * Règles de validation des données parent et élèves.
     */
    private function reglesValidation(int $ecoleId): array
    {
        return [
            'nom' => [
                'required',
                'string',
                'max:255',
            ],
            'prenom' => [
                'required',
                'string',
                'max:255',
            ],
            'telephone' => [
                'nullable',
                'string',
                'max:30',
            ],
            'telephone_secondaire' => [
                'nullable',
                'string',
                'max:30',
            ],
            'email' => [
                'nullable',
                'email',
                'max:255',
            ],
            'profession' => [
                'nullable',
                'string',
                'max:255',
            ],
            'adresse' => [
                'nullable',
                'string',
                'max:2000',
            ],
            'eleves' => [
                'nullable',
                'array',
            ],
            'eleves.*.id' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('eleves', 'id')
                    ->where(fn ($query) => $query->where('ecole_id', $ecoleId)),
            ],
            'eleves.*.lien_parente' => [
                'required',
                Rule::in(['Père', 'Mère', 'Tuteur', 'Autre']),
            ],
            'eleves.*.responsable_legal' => [
                'nullable',
                'boolean',
            ],
            'eleves.*.contact_principal' => [
                'nullable',
                'boolean',
            ],
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | LISTE DES PARENTS
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $this->verifierPermission(
            'parents.voir',
            'Vous n’avez pas la permission de consulter les parents.'
        );

        $ecoleId = $this->ecoleId();

        $parents = ParentEleve::where('ecole_id', $ecoleId)
            ->withCount([
                'eleves' => function ($query) use ($ecoleId) {
                    $query->where('eleves.ecole_id', $ecoleId);
                },
            ])
            ->orderBy('nom')
            ->orderBy('prenom')
            ->paginate(10);

        return view('parents.index', compact('parents'));
    }

    /*
    |--------------------------------------------------------------------------
    | FORMULAIRE DE CRÉATION
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $this->verifierPermission(
            'parents.creer',
            'Vous n’avez pas la permission d’ajouter un parent.'
        );

        $ecoleId = $this->ecoleId();

        $eleves = $this->elevesEcole($ecoleId);

        return view('parents.create', compact('eleves'));
    }

    /*
    |--------------------------------------------------------------------------
    | ENREGISTRER UN PARENT
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $this->verifierPermission(
            'parents.creer',
            'Vous n’avez pas la permission d’enregistrer un parent.'
        );

        $ecoleId = $this->ecoleId();

        $validated = $request->validate(
            $this->reglesValidation($ecoleId)
        );

        DB::transaction(function () use ($validated, $ecoleId) {

            $parent = ParentEleve::create([
                'ecole_id' => $ecoleId,
                'nom' => $validated['nom'],
                'prenom' => $validated['prenom'],
                'telephone' => $validated['telephone'] ?? null,
                'telephone_secondaire' => $validated['telephone_secondaire'] ?? null,
                'email' => $validated['email'] ?? null,
                'profession' => $validated['profession'] ?? null,
                'adresse' => $validated['adresse'] ?? null,
            ]);

            $this->synchroniserEleves(
                $parent,
                $validated['eleves'] ?? [],
                $ecoleId
            );
        });

        return redirect()
            ->route('parents.index')
            ->with('success', 'Le parent a été enregistré avec succès.');
    }

    /*
    |--------------------------------------------------------------------------
    | AFFICHER UN PARENT
    |--------------------------------------------------------------------------
    */

    public function show(ParentEleve $parent)
    {
        $this->verifierPermission(
            'parents.voir',
            'Vous n’avez pas la permission de consulter cette fiche parent.'
        );

        $this->verifierParent($parent);

        $ecoleId = $this->ecoleId();

        $parent->load([
            'eleves' => function ($query) use ($ecoleId) {
                $query->where('eleves.ecole_id', $ecoleId);
            },
        ]);

        return view('parents.show', compact('parent'));
    }

    /*
    |--------------------------------------------------------------------------
    | FORMULAIRE DE MODIFICATION
    |--------------------------------------------------------------------------
    */

    public function edit(ParentEleve $parent)
    {
        $this->verifierPermission(
            'parents.modifier',
            'Vous n’avez pas la permission de modifier un parent.'
        );

        $this->verifierParent($parent);

        $ecoleId = $this->ecoleId();

        $parent->load([
            'eleves' => function ($query) use ($ecoleId) {
                $query->where('eleves.ecole_id', $ecoleId);
            },
        ]);

        $eleves = $this->elevesEcole($ecoleId);

        return view('parents.edit', compact('parent', 'eleves'));
    }

    /*
    |--------------------------------------------------------------------------
    | MODIFIER UN PARENT
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, ParentEleve $parent)
    {
        $this->verifierPermission(
            'parents.modifier',
            'Vous n’avez pas la permission de modifier un parent.'
        );

        $this->verifierParent($parent);

        $ecoleId = $this->ecoleId();

        $validated = $request->validate(
            $this->reglesValidation($ecoleId)
        );

        DB::transaction(function () use ($validated, $parent, $ecoleId) {

            // Recharger le parent dans le périmètre de l'établissement.
            $parent = ParentEleve::where('ecole_id', $ecoleId)
                ->lockForUpdate()
                ->findOrFail($parent->id);

            $parent->update([
                'nom' => $validated['nom'],
                'prenom' => $validated['prenom'],
                'telephone' => $validated['telephone'] ?? null,
                'telephone_secondaire' => $validated['telephone_secondaire'] ?? null,
                'email' => $validated['email'] ?? null,
                'profession' => $validated['profession'] ?? null,
                'adresse' => $validated['adresse'] ?? null,
            ]);

            $this->synchroniserEleves(
                $parent,
                $validated['eleves'] ?? [],
                $ecoleId
            );
        });

        return redirect()
            ->route('parents.index')
            ->with('success', 'Les informations du parent ont été mises à jour.');
    }

    /*
    |--------------------------------------------------------------------------
    | SUPPRIMER UN PARENT
    |--------------------------------------------------------------------------
    */

    public function destroy(ParentEleve $parent)
    {
        $this->verifierPermission(
            'parents.supprimer',
            'Vous n’avez pas la permission de supprimer un parent.'
        );

        $this->verifierParent($parent);

        $ecoleId = $this->ecoleId();

        DB::transaction(function () use ($parent, $ecoleId) {

            $parent = ParentEleve::where('ecole_id', $ecoleId)
                ->lockForUpdate()
                ->findOrFail($parent->id);

            // Supprime la fiche parent et ses associations,
            // sans supprimer les élèves ni leurs fiches.
            $parent->eleves()->detach();

            $parent->delete();
        });

        return redirect()
            ->route('parents.index')
            ->with('success', 'Le parent a été supprimé.');
    }

    /*
    |--------------------------------------------------------------------------
    | SYNCHRONISER LES ÉLÈVES
    |--------------------------------------------------------------------------
    */

    private function synchroniserEleves(
        ParentEleve $parent,
        array $eleves,
        int $ecoleId
    ): void {
        $associations = [];

        // Vérification supplémentaire avant toute association.
        $ids = collect($eleves)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        if ($ids->isNotEmpty()) {
            $idsValides = Eleve::where('ecole_id', $ecoleId)
                ->whereIn('id', $ids)
                ->pluck('id')
                ->map(fn ($id) => (int) $id);

            if ($idsValides->count() !== $ids->count()) {
                abort(422, 'Un ou plusieurs élèves ne font pas partie de votre établissement.');
            }
        }

        foreach ($eleves as $eleve) {
            $associations[$eleve['id']] = [
                'lien_parente' => $eleve['lien_parente'],
                'responsable_legal' => ! empty($eleve['responsable_legal']),
                'contact_principal' => ! empty($eleve['contact_principal']),
            ];
        }

        // La table pivot reste commune, mais les deux extrémités
        // de chaque association appartiennent au même établissement.
        $parent->eleves()->sync($associations);
    }
}