<?php

namespace App\Http\Controllers;

use App\Models\Classe;
use App\Models\Matiere;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MatiereController extends Controller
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
     * Vérifier que la matière appartient à l'établissement connecté.
     */
    private function verifierMatiere(Matiere $matiere): void
    {
        abort_unless(
            (int) $matiere->ecole_id === $this->ecoleId(),
            404
        );
    }

    /**
     * Valider les classes sélectionnées dans le même établissement.
     */
    private function reglesClasses(int $ecoleId): array
    {
        return [
            'classes' => ['nullable', 'array'],
            'classes.*' => [
                'integer',
                'distinct',
                Rule::exists('classes', 'id')
                    ->where(fn ($query) => $query->where('ecole_id', $ecoleId)),
            ],
        ];
    }

    /**
     * Récupérer uniquement les classes de l'établissement.
     */
    private function classesEcole(int $ecoleId)
    {
        return Classe::where('ecole_id', $ecoleId)
            ->orderBy('nom')
            ->get();
    }

    /*
    |--------------------------------------------------------------------------
    | LISTE
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        abort_unless(
            auth()->user()->aPermission('matieres.voir'),
            403
        );

        $ecoleId = $this->ecoleId();

        $perPage = (int) $request->input('per_page', 10);

        if (! in_array($perPage, [10, 15, 25, 50], true)) {
            $perPage = 10;
        }

        $matieres = Matiere::where('ecole_id', $ecoleId)
            ->with([
                'classes' => function ($query) use ($ecoleId) {
                    $query->where('classes.ecole_id', $ecoleId);
                },
            ])
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return view('matieres.index', compact('matieres', 'perPage'));
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE FORM
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        abort_unless(
            auth()->user()->aPermission('matieres.creer'),
            403
        );

        $ecoleId = $this->ecoleId();

        $classes = $this->classesEcole($ecoleId);

        return view('matieres.create', compact('classes'));
    }

    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        abort_unless(
            auth()->user()->aPermission('matieres.creer'),
            403
        );

        $ecoleId = $this->ecoleId();

        $validated = $request->validate(array_merge([
            'nom' => ['required', 'string', 'max:255'],
        ], $this->reglesClasses($ecoleId)));

        DB::transaction(function () use ($validated, $ecoleId) {

            // Générer un code à partir des matières de cet établissement.
            $nextId = (Matiere::where('ecole_id', $ecoleId)->max('id') ?? 0) + 1;

            $code = 'MAT-' . str_pad($nextId, 4, '0', STR_PAD_LEFT);

            $matiere = Matiere::create([
                'ecole_id' => $ecoleId,
                'code' => $code,
                'nom' => $validated['nom'],
            ]);

            // Les identifiants ont été validés pour cette école.
            $matiere->classes()->sync($validated['classes'] ?? []);
        });

        return redirect()
            ->route('matieres.index')
            ->with('success', 'Matière ajoutée avec succès');
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    */

    public function edit(Matiere $matiere)
    {
        abort_unless(
            auth()->user()->aPermission('matieres.modifier'),
            403
        );

        $this->verifierMatiere($matiere);

        $ecoleId = $this->ecoleId();

        $classes = $this->classesEcole($ecoleId);

        // Ne présenter que les associations appartenant à cette école.
        $matiere->load([
            'classes' => function ($query) use ($ecoleId) {
                $query->where('classes.ecole_id', $ecoleId);
            },
        ]);

        return view('matieres.edit', compact('matiere', 'classes'));
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, Matiere $matiere)
    {
        abort_unless(
            auth()->user()->aPermission('matieres.modifier'),
            403
        );

        $this->verifierMatiere($matiere);

        $ecoleId = $this->ecoleId();

        $validated = $request->validate(array_merge([
            'nom' => ['required', 'string', 'max:255'],
        ], $this->reglesClasses($ecoleId)));

        DB::transaction(function () use ($validated, $matiere, $ecoleId) {

            // Recharger la matière dans le périmètre de l'établissement.
            $matiere = Matiere::where('ecole_id', $ecoleId)
                ->lockForUpdate()
                ->findOrFail($matiere->id);

            $matiere->update([
                'nom' => $validated['nom'],
            ]);

            // Synchronisation avec des classes préalablement validées.
            $matiere->classes()->sync($validated['classes'] ?? []);
        });

        return redirect()
            ->route('matieres.index')
            ->with('success', 'Matière modifiée');
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE
    |--------------------------------------------------------------------------
    */

    public function destroy(Matiere $matiere)
    {
        abort_unless(
            auth()->user()->aPermission('matieres.supprimer'),
            403
        );

        $this->verifierMatiere($matiere);

        $ecoleId = $this->ecoleId();

        DB::transaction(function () use ($matiere, $ecoleId) {

            $matiere = Matiere::where('ecole_id', $ecoleId)
                ->lockForUpdate()
                ->findOrFail($matiere->id);

            $matiere->classes()->detach();

            $matiere->delete();
        });

        return back()->with('success', 'Matière supprimée');
    }
}