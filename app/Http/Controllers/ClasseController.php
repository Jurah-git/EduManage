<?php
namespace App\Http\Controllers;

use App\Models\Classe;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClasseController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | ÉTABLISSEMENT CONNECTÉ
    |--------------------------------------------------------------------------
    */

    private function ecoleId(): int
    {
        $user = auth()->user();

        if (! $user || ! $user->ecole_id) {
            abort(403, 'Aucun établissement associé à votre compte.');
        }

        return (int) $user->ecole_id;
    }

    /*
    |--------------------------------------------------------------------------
    | VÉRIFIER L'APPARTENANCE DE LA CLASSE
    |--------------------------------------------------------------------------
    */

    private function verifierClasse(Classe $classe): void
    {
        abort_unless(
            (int) $classe->ecole_id === $this->ecoleId(),
            404
        );
    }

    /*
    |--------------------------------------------------------------------------
    | VÉRIFIER LES PERMISSIONS
    |--------------------------------------------------------------------------
    */

    private function verifierPermission(string $permission): void
    {
        $user = auth()->user();

        if (! $user || ! $user->aPermission($permission)) {
            abort(403, 'Vous ne disposez pas de la permission nécessaire.');
        }
    }

    /*
    |--------------------------------------------------------------------------
    | LISTE DES CLASSES
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $ecoleId = $this->ecoleId();

        $perPage = (int) $request->input('per_page', 10);

        if (! in_array($perPage, [10, 15, 25, 50])) {
            $perPage = 10;
        }

        $classes = Classe::where('ecole_id', $ecoleId)
            ->withCount([
                'eleves' => function ($query) use ($ecoleId) {
                    $query->where('eleves.ecole_id', $ecoleId);
                },
            ])
            ->orderBy('nom')
            ->paginate($perPage)
            ->withQueryString();

        return view('classes.index', compact(
            'classes',
            'perPage'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | FORMULAIRE DE CRÉATION
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $this->ecoleId();
        $this->verifierPermission('classes.creer');

        return view('classes.create');
    }

    /*
    |--------------------------------------------------------------------------
    | ENREGISTRER UNE CLASSE
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $this->verifierPermission('classes.creer');

        $ecoleId = $this->ecoleId();

        $request->validate([
            'nom' => [
                'required',
                'string',
                'max:255',
                Rule::unique('classes', 'nom')
                    ->where(fn($query) => $query->where('ecole_id', $ecoleId)),
            ],
        ]);

        Classe::create([
            'ecole_id' => $ecoleId,
            'nom'      => $request->nom,
        ]);

        return redirect()
            ->route('classes.index')
            ->with('success', 'Classe ajoutée avec succès');
    }

    /*
    |--------------------------------------------------------------------------
    | FORMULAIRE DE MODIFICATION
    |--------------------------------------------------------------------------
    */

    public function edit(Classe $classe)
    {
        $this->verifierPermission('classes.modifier');
        $this->verifierClasse($classe);

        return view('classes.edit', compact('classe'));
    }

    /*
    |--------------------------------------------------------------------------
    | MODIFIER UNE CLASSE
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, Classe $classe)
    {
        $this->verifierPermission('classes.modifier');
        $this->verifierClasse($classe);

        $ecoleId = $this->ecoleId();

        $request->validate([
            'nom' => [
                'required',
                'string',
                'max:255',
                Rule::unique('classes', 'nom')
                    ->where(fn($query) => $query->where('ecole_id', $ecoleId))
                    ->ignore($classe->id),
            ],
        ]);

        $classe->update([
            'nom' => $request->nom,
        ]);

        return redirect()
            ->route('classes.index')
            ->with('success', 'Classe modifiée avec succès');
    }

    /*
    |--------------------------------------------------------------------------
    | SUPPRIMER UNE CLASSE
    |--------------------------------------------------------------------------
    */

    public function destroy(Classe $classe)
    {
        $this->verifierPermission('classes.supprimer');
        $this->verifierClasse($classe);

        // Ne jamais supprimer une classe qui possède encore des élèves.
        if ($classe->eleves()->exists()) {
            return back()->with(
                'error',
                'Impossible de supprimer cette classe car elle contient des élèves.'
            );
        }

        // Supprimer les associations avec les matières.
        $classe->matieres()->detach();

        $classe->delete();

        return back()->with(
            'success',
            'Classe supprimée avec succès'
        );
    }
}