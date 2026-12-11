<?php

namespace App\Http\Controllers;

use App\Models\TypeFrais;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TypeFraisController extends Controller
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
     * Vérifier la permission de l'utilisateur connecté.
     */
    private function verifierPermission(string $permission): void
    {
        $user = auth()->user();

        abort_unless(
            $user && $user->aPermission($permission),
            403,
            'Vous n’avez pas l’autorisation d’effectuer cette action.'
        );
    }

    /**
     * Récupérer un type de frais appartenant à l'établissement.
     */
    private function trouverType(string $id): TypeFrais
    {
        return TypeFrais::query()
            ->where('ecole_id', $this->ecoleId())
            ->findOrFail($id);
    }

    /**
     * Liste des types de frais avec recherche et filtres.
     */
    public function index(Request $request)
    {
        $this->verifierPermission('frais.types_voir');

        $ecoleId = $this->ecoleId();

        $validated = $request->validate([
            'recherche' => ['nullable', 'string', 'max:150'],
            'frequence' => [
                'nullable',
                Rule::in([
                    'unique',
                    'mensuelle',
                    'trimestrielle',
                    'annuelle',
                ]),
            ],
            'statut' => [
                'nullable',
                Rule::in(['actif', 'inactif']),
            ],
        ]);

        $recherche = $validated['recherche'] ?? null;
        $frequence = $validated['frequence'] ?? null;
        $statut = $validated['statut'] ?? null;

        $query = TypeFrais::query()
            ->where('ecole_id', $ecoleId);

        // Recherche par nom ou description.
        if (!empty($recherche)) {
            $recherche = trim($recherche);

            $query->where(function ($q) use ($recherche) {
                $q->where('nom', 'like', "%{$recherche}%")
                    ->orWhere('description', 'like', "%{$recherche}%");
            });
        }

        // Filtrer par fréquence.
        if ($frequence) {
            $query->where('frequence', $frequence);
        }

        // Filtrer par statut.
        if ($statut === 'actif') {
            $query->where('actif', true);
        } elseif ($statut === 'inactif') {
            $query->where('actif', false);
        }

        $types = $query
            ->orderBy('nom')
            ->paginate(10)
            ->withQueryString();

        // Statistiques limitées à l'établissement connecté.
        $totalTypes = TypeFrais::query()
            ->where('ecole_id', $ecoleId)
            ->count();

        $totalActifs = TypeFrais::query()
            ->where('ecole_id', $ecoleId)
            ->where('actif', true)
            ->count();

        $totalInactifs = TypeFrais::query()
            ->where('ecole_id', $ecoleId)
            ->where('actif', false)
            ->count();

        return view('frais.types.index', compact(
            'types',
            'recherche',
            'frequence',
            'statut',
            'totalTypes',
            'totalActifs',
            'totalInactifs'
        ));
    }

    /**
     * Formulaire de création.
     */
    public function create()
    {
        $this->verifierPermission('frais.types_creer');
        $this->ecoleId();

        return view('frais.types.create');
    }

    /**
     * Enregistrer un nouveau type de frais.
     */
    public function store(Request $request)
    {
        $this->verifierPermission('frais.types_creer');

        $ecoleId = $this->ecoleId();

        $validated = $request->validate([
            'nom' => [
                'required',
                'string',
                'max:150',
                Rule::unique('types_frais', 'nom')
                    ->where('ecole_id', $ecoleId),
            ],
            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'frequence' => [
                'required',
                Rule::in([
                    'unique',
                    'mensuelle',
                    'trimestrielle',
                    'annuelle',
                ]),
            ],
            'actif' => [
                'nullable',
                'boolean',
            ],
        ], [
            'nom.required' => 'Le nom du type de frais est obligatoire.',
            'nom.unique' => 'Ce type de frais existe déjà dans votre établissement.',
            'nom.max' => 'Le nom ne doit pas dépasser 150 caractères.',
            'description.max' => 'La description ne doit pas dépasser 1000 caractères.',
            'frequence.required' => 'Veuillez choisir une fréquence.',
            'frequence.in' => 'La fréquence sélectionnée est invalide.',
        ]);

        $validated['ecole_id'] = $ecoleId;
        $validated['actif'] = $request->boolean('actif');

        TypeFrais::create($validated);

        return redirect()
            ->route('frais.types.index')
            ->with('success', 'Type de frais ajouté avec succès.');
    }

    /**
     * Afficher un type de frais.
     */
    public function show(string $id)
    {
        $this->verifierPermission('frais.types_voir');

        $type = $this->trouverType($id);

        $type->load([
            'tarifs' => function ($query) {
                $query->where('ecole_id', $this->ecoleId());
            },
            'tarifs.anneeScolaire',
            'tarifs.classe',
        ]);

        return view('frais.types.show', compact('type'));
    }

    /**
     * Formulaire de modification.
     */
    public function edit(string $id)
    {
        $this->verifierPermission('frais.types_modifier');

        $type = $this->trouverType($id);

        return view('frais.types.edit', compact('type'));
    }

    /**
     * Mettre à jour un type de frais.
     */
    public function update(Request $request, string $id)
    {
        $this->verifierPermission('frais.types_modifier');

        $ecoleId = $this->ecoleId();

        $type = $this->trouverType($id);

        $validated = $request->validate([
            'nom' => [
                'required',
                'string',
                'max:150',
                Rule::unique('types_frais', 'nom')
                    ->where('ecole_id', $ecoleId)
                    ->ignore($type->id),
            ],
            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'frequence' => [
                'required',
                Rule::in([
                    'unique',
                    'mensuelle',
                    'trimestrielle',
                    'annuelle',
                ]),
            ],
            'actif' => [
                'nullable',
                'boolean',
            ],
        ], [
            'nom.required' => 'Le nom du type de frais est obligatoire.',
            'nom.unique' => 'Ce type de frais existe déjà dans votre établissement.',
            'nom.max' => 'Le nom ne doit pas dépasser 150 caractères.',
            'description.max' => 'La description ne doit pas dépasser 1000 caractères.',
            'frequence.required' => 'Veuillez choisir une fréquence.',
            'frequence.in' => 'La fréquence sélectionnée est invalide.',
        ]);

        // Ne jamais modifier l'établissement depuis le formulaire.
        unset($validated['ecole_id']);

        $validated['actif'] = $request->boolean('actif');

        $type->update($validated);

        return redirect()
            ->route('frais.types.index')
            ->with('success', 'Type de frais modifié avec succès.');
    }

    /**
     * Supprimer un type de frais.
     */
    public function destroy(string $id)
    {
        $this->verifierPermission('frais.types_supprimer');

        $type = $this->trouverType($id);

        // Vérifier les tarifs associés dans cet établissement.
        if ($type->tarifs()
            ->where('ecole_id', $this->ecoleId())
            ->exists()) {
            return redirect()
                ->route('frais.types.index')
                ->with(
                    'error',
                    'Impossible de supprimer ce type de frais : il est déjà associé à un ou plusieurs tarifs scolaires.'
                );
        }

        $type->delete();

        return redirect()
            ->route('frais.types.index')
            ->with('success', 'Type de frais supprimé avec succès.');
    }
}