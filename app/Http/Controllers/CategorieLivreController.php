<?php

namespace App\Http\Controllers;

use App\Models\CategorieLivre;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategorieLivreController extends Controller
{
    public function index()
    {
        $categories = CategorieLivre::withCount('livres')
            ->orderBy('nom')
            ->paginate(15);

        return view('biblio.categories', compact('categories'));
    }

    public function create()
    {
        return view('biblio.categories-create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => ['required', 'string', 'max:100', 'unique:categories_livres,nom'],
            'description' => ['nullable', 'string'],
        ]);

        $data['actif'] = true;

        CategorieLivre::create($data);

        return redirect()->route('categories-livres.index')
            ->with('success', 'Catégorie ajoutée avec succès.');
    }

    public function edit(CategorieLivre $categories_livre)
    {
        return view('biblio.categories-edit', [
            'categorie' => $categories_livre,
        ]);
    }

    public function update(Request $request, CategorieLivre $categories_livre)
    {
        $data = $request->validate([
            'nom' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories_livres', 'nom')->ignore($categories_livre->id),
            ],
            'description' => ['nullable', 'string'],
            'actif' => ['nullable', 'boolean'],
        ]);

        $data['actif'] = $data['actif'] ?? false;

        $categories_livre->update($data);

        return redirect()->route('categories-livres.index')
            ->with('success', 'Catégorie modifiée avec succès.');
    }

    public function destroy(CategorieLivre $categories_livre)
    {
        if ($categories_livre->livres()->exists()) {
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