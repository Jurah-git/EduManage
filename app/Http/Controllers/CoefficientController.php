<?php

namespace App\Http\Controllers;

use App\Models\Classe;
use App\Models\ClasseMatiereCoefficient;
use App\Models\Matiere;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CoefficientController extends Controller
{
    private function ecoleId(): int
    {
        $ecoleId = auth()->user()?->ecole_id;

        abort_if(! $ecoleId, 403, 'Aucun établissement associé à ce compte.');

        return (int) $ecoleId;
    }

    private function verifierMatiere($id): Matiere
    {
        return Matiere::where('ecole_id', $this->ecoleId())
            ->findOrFail($id);
    }

    private function coefficientsQuery(int $ecoleId)
    {
        return ClasseMatiereCoefficient::query()
            ->whereHas('classe', function ($query) use ($ecoleId) {
                $query->where('ecole_id', $ecoleId);
            })
            ->whereHas('matiere', function ($query) use ($ecoleId) {
                $query->where('ecole_id', $ecoleId);
            });
    }

    public function index()
    {
        abort_unless(auth()->user()->aPermission('coefficients.voir'), 403);

        $ecoleId = $this->ecoleId();

        $matieres = Matiere::where('ecole_id', $ecoleId)
            ->with([
                'classes' => function ($query) use ($ecoleId) {
                    $query->where('classes.ecole_id', $ecoleId);
                },
            ])
            ->orderBy('nom')
            ->get();

        return view('matieres.coefficients.index', compact('matieres'));
    }

    public function edit($id)
    {
        abort_unless(auth()->user()->aPermission('coefficients.modifier'), 403);

        $ecoleId = $this->ecoleId();
        $matiere = $this->verifierMatiere($id);

        $classes = $matiere->classes()
            ->where('classes.ecole_id', $ecoleId)
            ->orderBy('nom')
            ->get();

        $coefficients = [];

        foreach ($classes as $classe) {
            $c = $this->coefficientsQuery($ecoleId)
                ->where('classe_id', $classe->id)
                ->where('matiere_id', $matiere->id)
                ->first();

            $coefficients[$classe->id] = $c?->coef ?? 1;
        }

        return view(
            'matieres.coefficients.edit',
            compact('matiere', 'classes', 'coefficients')
        );
    }

    public function save(Request $request, $id)
    {
        abort_unless(auth()->user()->aPermission('coefficients.modifier'), 403);

        $ecoleId = $this->ecoleId();
        $matiere = $this->verifierMatiere($id);

        $data = $request->validate([
            'coef' => ['required', 'array'],
            'coef.*' => ['required', 'numeric', 'min:0'],
        ]);

        foreach (array_keys($data['coef']) as $classeId) {
            $classe = Classe::where('ecole_id', $ecoleId)
                ->find($classeId);

            abort_unless($classe, 422, 'Une classe sélectionnée est invalide.');

            abort_unless(
                $matiere->classes()
                    ->where('classes.id', $classe->id)
                    ->where('classes.ecole_id', $ecoleId)
                    ->exists(),
                403,
                'Cette matière n’est pas associée à cette classe.'
            );
        }

        DB::transaction(function () use ($data, $matiere, $ecoleId) {
            foreach ($data['coef'] as $classeId => $coef) {
                $existant = $this->coefficientsQuery($ecoleId)
                    ->where('classe_id', $classeId)
                    ->where('matiere_id', $matiere->id)
                    ->lockForUpdate()
                    ->first();

                if ($existant) {
                    $existant->update(['coef' => $coef]);
                } else {
                    ClasseMatiereCoefficient::create([
                        'classe_id' => $classeId,
                        'matiere_id' => $matiere->id,
                        'coef' => $coef,
                    ]);
                }
            }
        });

        return back()->with('success', 'Coefficient enregistré');
    }
}