<?php

namespace App\Http\Controllers;

use App\Models\Classe;
use App\Models\Matiere;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RangMatiereController extends Controller
{
    /**
     * Récupérer l'établissement de l'utilisateur connecté.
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
     * Vérifier la permission demandée.
     */
    private function verifierPermission(string $permission): void
    {
        abort_unless(
            auth()->user()?->aPermission($permission),
            403
        );
    }

    /**
     * Récupérer une classe appartenant à l'établissement connecté.
     */
    private function obtenirClasse(int $classeId): Classe
    {
        return Classe::where('ecole_id', $this->ecoleId())
            ->findOrFail($classeId);
    }

    /**
     * Vérifier que la matière appartient à l'établissement.
     */
    private function verifierMatiere(int $matiereId): void
    {
        $existe = Matiere::where('ecole_id', $this->ecoleId())
            ->where('id', $matiereId)
            ->exists();

        abort_unless($existe, 404);
    }

    /**
     * Afficher les classes et les matières d'une classe sélectionnée.
     */
    public function index(Request $request)
    {
        $this->verifierPermission('rang_matiere.voir');

        $ecoleId = $this->ecoleId();

        $classes = Classe::where('ecole_id', $ecoleId)
            ->orderBy('nom')
            ->get();

        $classeSelectionnee = null;

        if ($request->filled('classe_id')) {
            $classeSelectionnee = $this->obtenirClasse(
                (int) $request->classe_id
            );

            $classeSelectionnee->load([
                'matieres' => function ($query) use ($ecoleId) {
                    $query->where('matieres.ecole_id', $ecoleId);
                },
            ]);
        }

        return view('config.rang_matiere', compact(
            'classes',
            'classeSelectionnee'
        ));
    }

    /**
     * Modifier l'ordre de deux matières dans une classe.
     */
    public function deplacer(Request $request)
    {
        $this->verifierPermission('rang_matiere.modifier');

        $ecoleId = $this->ecoleId();

        $validated = $request->validate([
            'classe_id' => [
                'required',
                'integer',
                Rule::exists('classes', 'id')
                    ->where('ecole_id', $ecoleId),
            ],
            'matiere_id' => [
                'required',
                'integer',
                Rule::exists('matieres', 'id')
                    ->where('ecole_id', $ecoleId),
            ],
            'direction' => [
                'required',
                'in:haut,bas',
            ],
        ]);

        $classe = $this->obtenirClasse(
            (int) $validated['classe_id']
        );

        $this->verifierMatiere(
            (int) $validated['matiere_id']
        );

        $classe->load([
            'matieres' => function ($query) use ($ecoleId) {
                $query->where('matieres.ecole_id', $ecoleId);
            },
        ]);

        $matieres = $classe->matieres->values();

        $index = $matieres->search(
            fn ($matiere) =>
                (int) $matiere->id === (int) $validated['matiere_id']
        );

        if ($index === false) {
            return back()->with(
                'error',
                'Cette matière n’appartient pas à cette classe.'
            );
        }

        $nouvelIndex = $validated['direction'] === 'haut'
            ? $index - 1
            : $index + 1;

        if (! $matieres->has($nouvelIndex)) {
            return back()->with(
                'info',
                'Cette matière ne peut pas être déplacée davantage.'
            );
        }

        $matiereActuelle = $matieres[$index];
        $matiereVoisine = $matieres[$nouvelIndex];

        DB::transaction(function () use (
            $classe,
            $matiereActuelle,
            $matiereVoisine,
            $ecoleId
        ) {
            // Vérification et verrouillage de la classe.
            Classe::where('ecole_id', $ecoleId)
                ->where('id', $classe->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Vérification de l'association entre la classe et les matières.
            $associationActuelle = DB::table('classe_matiere')
                ->where('classe_id', $classe->id)
                ->where('matiere_id', $matiereActuelle->id)
                ->whereExists(function ($query) use ($ecoleId) {
                    $query->select(DB::raw(1))
                        ->from('classes')
                        ->whereColumn(
                            'classes.id',
                            'classe_matiere.classe_id'
                        )
                        ->where('classes.ecole_id', $ecoleId);
                })
                ->exists();

            $associationVoisine = DB::table('classe_matiere')
                ->where('classe_id', $classe->id)
                ->where('matiere_id', $matiereVoisine->id)
                ->whereExists(function ($query) use ($ecoleId) {
                    $query->select(DB::raw(1))
                        ->from('classes')
                        ->whereColumn(
                            'classes.id',
                            'classe_matiere.classe_id'
                        )
                        ->where('classes.ecole_id', $ecoleId);
                })
                ->exists();

            if (! $associationActuelle || ! $associationVoisine) {
                abort(404);
            }

            $ordreActuel = (int) $matiereActuelle->pivot->ordre;
            $ordreVoisin = (int) $matiereVoisine->pivot->ordre;

            $ordreTemporaire = (int) DB::table('classe_matiere')
                ->where('classe_id', $classe->id)
                ->max('ordre') + 1;

            DB::table('classe_matiere')
                ->where('classe_id', $classe->id)
                ->where('matiere_id', $matiereActuelle->id)
                ->update([
                    'ordre' => $ordreTemporaire,
                ]);

            DB::table('classe_matiere')
                ->where('classe_id', $classe->id)
                ->where('matiere_id', $matiereVoisine->id)
                ->update([
                    'ordre' => $ordreActuel,
                ]);

            DB::table('classe_matiere')
                ->where('classe_id', $classe->id)
                ->where('matiere_id', $matiereActuelle->id)
                ->update([
                    'ordre' => $ordreVoisin,
                ]);
        });

        return redirect()
            ->route('config.rang_matiere', [
                'classe_id' => $classe->id,
            ])
            ->with(
                'success',
                'Ordre des matières modifié avec succès.'
            );
    }

    /**
     * Enregistrer le nouvel ordre complet des matières.
     */
    public function enregistrer(Request $request)
    {
        $this->verifierPermission('rang_matiere.modifier');

        $ecoleId = $this->ecoleId();

        $validated = $request->validate([
            'classe_id' => [
                'required',
                'integer',
                Rule::exists('classes', 'id')
                    ->where('ecole_id', $ecoleId),
            ],
            'ordre' => [
                'required',
                'array',
                'min:1',
            ],
            'ordre.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('matieres', 'id')
                    ->where('ecole_id', $ecoleId),
            ],
        ]);

        $classeId = (int) $validated['classe_id'];
        $nouvelOrdre = $validated['ordre'];

        // Vérifier l'appartenance de la classe.
        $this->obtenirClasse($classeId);

        // Récupérer les matières réellement associées à cette classe.
        $matieresClasse = DB::table('classe_matiere')
            ->where('classe_id', $classeId)
            ->whereExists(function ($query) use ($ecoleId) {
                $query->select(DB::raw(1))
                    ->from('classes')
                    ->whereColumn(
                        'classes.id',
                        'classe_matiere.classe_id'
                    )
                    ->where('classes.ecole_id', $ecoleId);
            })
            ->whereExists(function ($query) use ($ecoleId) {
                $query->select(DB::raw(1))
                    ->from('matieres')
                    ->whereColumn(
                        'matieres.id',
                        'classe_matiere.matiere_id'
                    )
                    ->where('matieres.ecole_id', $ecoleId);
            })
            ->pluck('matiere_id')
            ->map(fn ($id) => (int) $id)
            ->sort()
            ->values()
            ->all();

        $matieresEnvoyees = collect($nouvelOrdre)
            ->map(fn ($id) => (int) $id)
            ->sort()
            ->values()
            ->all();

        // Empêcher l'ajout, le retrait ou le remplacement de matières.
        if ($matieresClasse !== $matieresEnvoyees) {
            return back()->with(
                'error',
                'La liste des matières est invalide.'
            );
        }

        DB::transaction(function () use (
            $classeId,
            $nouvelOrdre,
            $ecoleId
        ) {
            Classe::where('ecole_id', $ecoleId)
                ->where('id', $classeId)
                ->lockForUpdate()
                ->firstOrFail();

            foreach ($nouvelOrdre as $index => $matiereId) {
                DB::table('classe_matiere')
                    ->where('classe_id', $classeId)
                    ->where('matiere_id', $matiereId)
                    ->whereExists(function ($query) use ($ecoleId) {
                        $query->select(DB::raw(1))
                            ->from('classes')
                            ->whereColumn(
                                'classes.id',
                                'classe_matiere.classe_id'
                            )
                            ->where('classes.ecole_id', $ecoleId);
                    })
                    ->whereExists(function ($query) use ($ecoleId) {
                        $query->select(DB::raw(1))
                            ->from('matieres')
                            ->whereColumn(
                                'matieres.id',
                                'classe_matiere.matiere_id'
                            )
                            ->where('matieres.ecole_id', $ecoleId);
                    })
                    ->update([
                        'ordre' => $index + 1,
                    ]);
            }
        });

        return redirect()
            ->route('config.rang_matiere', [
                'classe_id' => $classeId,
            ])
            ->with(
                'success',
                'Le nouvel ordre des matières a été enregistré.'
            );
    }
}