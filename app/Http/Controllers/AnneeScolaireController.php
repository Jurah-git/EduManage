<?php
namespace App\Http\Controllers;

use App\Models\AnneeScolaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnneeScolaireController extends Controller
{
    private function verifierPermission(string $permission): void
    {
        abort_unless(
            auth()->user()?->aPermission($permission),
            403,
            'Vous n’avez pas la permission d’effectuer cette action.'
        );
    }

    public function index()
    {
        $this->verifierPermission('annees_scolaires.voir');

        $annees = AnneeScolaire::orderByDesc('date_debut')->get();

        return view('config.annee_index', compact('annees'));
    }

    public function create()
    {
        $this->verifierPermission('annees_scolaires.creer');

        return view('config.annee_create');
    }

    public function store(Request $request)
    {
        $this->verifierPermission('annees_scolaires.creer');

        $request->validate([
            'nom'        => ['required', 'string', 'max:50', 'unique:annee_scolaires,nom'],
            'date_debut' => ['required', 'date'],
            'date_fin'   => ['required', 'date', 'after:date_debut'],
        ]);

        AnneeScolaire::create([
            'nom'        => $request->nom,
            'date_debut' => $request->date_debut,
            'date_fin'   => $request->date_fin,
            'active'     => false,
        ]);

        return redirect()
            ->route('config.annees-scolaires.index')
            ->with('success', 'Année scolaire ajoutée avec succès.');
    }

    public function show(AnneeScolaire $anneeScolaire)
    {
        $this->verifierPermission('annees_scolaires.voir');

        return view('config.annee_show', compact('anneeScolaire'));
    }

    public function edit(AnneeScolaire $anneeScolaire)
    {
        $this->verifierPermission('annees_scolaires.modifier');

        return view('config.annee_edit', compact('anneeScolaire'));
    }

    public function update(Request $request, AnneeScolaire $anneeScolaire)
    {
        $this->verifierPermission('annees_scolaires.modifier');

        $request->validate([
            'nom'        => [
                'required',
                'string',
                'max:50',
                'unique:annee_scolaires,nom,' . $anneeScolaire->id,
            ],
            'date_debut' => ['required', 'date'],
            'date_fin'   => ['required', 'date', 'after:date_debut'],
        ]);

        $anneeScolaire->update([
            'nom'        => $request->nom,
            'date_debut' => $request->date_debut,
            'date_fin'   => $request->date_fin,
        ]);

        return redirect()
            ->route('config.annees-scolaires.index')
            ->with('success', 'Année scolaire modifiée avec succès.');
    }

    public function destroy(AnneeScolaire $anneeScolaire)
    {
        $this->verifierPermission('annees_scolaires.supprimer');

        if ($anneeScolaire->active) {
            return redirect()
                ->route('config.annees-scolaires.index')
                ->with('error', 'Impossible de supprimer l’année scolaire en cours.');
        }

        $anneeScolaire->delete();

        return redirect()
            ->route('config.annees-scolaires.index')
            ->with('success', 'Année scolaire supprimée avec succès.');
    }

    public function activer(AnneeScolaire $anneeScolaire)
    {
        $this->verifierPermission('annees_scolaires.modifier');

        DB::transaction(function () use ($anneeScolaire) {
            AnneeScolaire::query()->update(['active' => false]);

            $anneeScolaire->update(['active' => true]);
        });

        return redirect()
            ->route('config.annees-scolaires.index')
            ->with(
                'success',
                'L’année scolaire ' . $anneeScolaire->nom .
                ' est maintenant l’année en cours.'
            );
    }
}