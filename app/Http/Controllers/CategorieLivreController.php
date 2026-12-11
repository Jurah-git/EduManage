<?php
namespace App\Http\Controllers;

use App\Models\CategorieLivre;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategorieLivreController extends Controller
{
    /**
     * Récupérer l'établissement de l'utilisateur connecté.
     */
    private function ecoleId(): int
    {
        $ecoleId = auth()->user()?->ecole_id;

        abort_if(! $ecoleId, 403, 'Aucun établissement associé à ce compte.');

        return (int) $ecoleId;
    }

    /**
     * Vérifier qu'une catégorie appartient à l'établissement connecté.
     */
    private function verifierCategorie(CategorieLivre $categorie): void
    {
        abort_unless(
            (int) $categorie->ecole_id === $this->ecoleId(),
            404
        );
    }

    /**
     * Liste des catégories de l'établissement.
     */
    public function index()
    {
        $ecoleId = $this->ecoleId();

        $categories = CategorieLivre::where('ecole_id', $ecoleId)
            ->withCount([
                'livres' => function ($query) use ($ecoleId) {
                    $query->where('ecole_id', $ecoleId);
                },
            ])
            ->orderBy('nom')
            ->paginate(15);

        return view('biblio.categories', compact('categories'));
    }

    /**
     * Formulaire de création.
     */
    public function create()
    {
        $this->ecoleId();

        return view('biblio.categories-create');
    }

    /**
     * Enregistrer une catégorie.
     */
    public function store(Request $request)
    {
        $ecoleId = $this->ecoleId();

        $data = $request->validate([
            'nom'         => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories_livres', 'nom')
                    ->where('ecole_id', $ecoleId),
            ],
            'description' => ['nullable', 'string'],
        ]);

        $data['ecole_id'] = $ecoleId;
        $data['actif']    = true;

        CategorieLivre::create($data);

        return redirect()->route('categories-livres.index')
            ->with('success', 'Catégorie ajoutée avec succès.');
    }

    /**
     * Formulaire de modification.
     */
    public function edit(CategorieLivre $categories_livre)
    {
        $this->verifierCategorie($categories_livre);

        return view('biblio.categories-edit', [
            'categorie' => $categories_livre,
        ]);
    }

    /**
     * Modifier une catégorie.
     */
    public function update(Request $request, CategorieLivre $categories_livre)
    {
        $this->verifierCategorie($categories_livre);

        $ecoleId = $this->ecoleId();

        $data = $request->validate([
            'nom'         => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories_livres', 'nom')
                    ->where('ecole_id', $ecoleId)
                    ->ignore($categories_livre->id),
            ],
            'description' => ['nullable', 'string'],
            'actif'       => ['nullable', 'boolean'],
        ]);

        $data['actif'] = $data['actif'] ?? false;

        // Empêcher toute modification de l'établissement propriétaire.
        unset($data['ecole_id']);

        $categories_livre->update($data);

        return redirect()->route('categories-livres.index')
            ->with('success', 'Catégorie modifiée avec succès.');
    }

    /**
     * Supprimer une catégorie.
     */
    public function destroy(CategorieLivre $categories_livre)
    {
        $this->verifierCategorie($categories_livre);

        $ecoleId = $this->ecoleId();

        // Vérifier uniquement les livres de cet établissement.
        $contientLivres = $categories_livre->livres()
            ->where('ecole_id', $ecoleId)
            ->exists();

        if ($contientLivres) {
            return back()->with(
                'error',
                'Cette catégorie contient des livres. Elle ne peut pas être supprimée.'
            );
        }

        $categories_livre->delete();

        return redirect()->route('categories-livres.index')
            ->with('success', 'Catégorie supprimée.');
    }
}