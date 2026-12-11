<?php
namespace App\Http\Controllers;

use App\Models\AnneeScolaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AnneeScolaireController extends Controller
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
     * Vérifier les permissions.
     */
    private function verifierPermission(string $permission): void
    {
        abort_unless(
            auth()->user()?->aPermission($permission),
            403,
            'Vous n’avez pas la permission d’effectuer cette action.'
        );
    }

    /**
     * Vérifier qu'une année scolaire appartient à l'établissement connecté.
     */
    private function verifierAnnee(AnneeScolaire $anneeScolaire): void
    {
        abort_unless(
            (int) $anneeScolaire->ecole_id === $this->ecoleId(),
            404
        );
    }

    /**
     * Liste des années scolaires.
     */
    public function index()
    {
        $this->verifierPermission('annees_scolaires.voir');

        $annees = AnneeScolaire::where('ecole_id', $this->ecoleId())
            ->orderByDesc('date_debut')
            ->get();

        return view('config.annee_index', compact('annees'));
    }

    /**
     * Formulaire de création.
     */
    public function create()
    {
        $this->verifierPermission('annees_scolaires.creer');

        $this->ecoleId();

        return view('config.annee_create');
    }

    /**
     * Enregistrer une année scolaire.
     */
    public function store(Request $request)
    {
        $this->verifierPermission('annees_scolaires.creer');

        $ecoleId = $this->ecoleId();

        $validated = $request->validate([
            'nom'        => [
                'required',
                'string',
                'max:50',
                Rule::unique('annee_scolaires', 'nom')
                    ->where('ecole_id', $ecoleId),
            ],
            'date_debut' => ['required', 'date'],
            'date_fin'   => ['required', 'date', 'after:date_debut'],
        ]);

        AnneeScolaire::create([
            'ecole_id'   => $ecoleId,
            'nom'        => $validated['nom'],
            'date_debut' => $validated['date_debut'],
            'date_fin'   => $validated['date_fin'],
            'active'     => false,
        ]);

        return redirect()
            ->route('config.annees-scolaires.index')
            ->with('success', 'Année scolaire ajoutée avec succès.');
    }

    /**
     * Afficher une année scolaire.
     */
    public function show(AnneeScolaire $anneeScolaire)
    {
        $this->verifierPermission('annees_scolaires.voir');

        $this->verifierAnnee($anneeScolaire);

        return view('config.annee_show', compact('anneeScolaire'));
    }

    /**
     * Formulaire de modification.
     */
    public function edit(AnneeScolaire $anneeScolaire)
    {
        $this->verifierPermission('annees_scolaires.modifier');

        $this->verifierAnnee($anneeScolaire);

        return view('config.annee_edit', compact('anneeScolaire'));
    }

    /**
     * Modifier une année scolaire.
     */
    public function update(
        Request $request,
        AnneeScolaire $anneeScolaire
    ) {
        $this->verifierPermission('annees_scolaires.modifier');

        $this->verifierAnnee($anneeScolaire);

        $ecoleId = $this->ecoleId();

        $validated = $request->validate([
            'nom'        => [
                'required',
                'string',
                'max:50',
                Rule::unique('annee_scolaires', 'nom')
                    ->where('ecole_id', $ecoleId)
                    ->ignore($anneeScolaire->id),
            ],
            'date_debut' => ['required', 'date'],
            'date_fin'   => ['required', 'date', 'after:date_debut'],
        ]);

        $anneeScolaire->update([
            'nom'        => $validated['nom'],
            'date_debut' => $validated['date_debut'],
            'date_fin'   => $validated['date_fin'],
        ]);

        return redirect()
            ->route('config.annees-scolaires.index')
            ->with('success', 'Année scolaire modifiée avec succès.');
    }

    /**
     * Supprimer une année scolaire.
     */
    public function destroy(AnneeScolaire $anneeScolaire)
    {
        $this->verifierPermission('annees_scolaires.supprimer');

        $this->verifierAnnee($anneeScolaire);

        if ($anneeScolaire->active) {
            return redirect()
                ->route('config.annees-scolaires.index')
                ->with(
                    'error',
                    'Impossible de supprimer l’année scolaire en cours.'
                );
        }

        $anneeScolaire->delete();

        return redirect()
            ->route('config.annees-scolaires.index')
            ->with('success', 'Année scolaire supprimée avec succès.');
    }

    /**
     * Activer une année scolaire.
     *
     * Une seule année active par établissement.
     */
    public function activer(AnneeScolaire $anneeScolaire)
    {
        $this->verifierPermission('annees_scolaires.modifier');

        $this->verifierAnnee($anneeScolaire);

        $ecoleId = $this->ecoleId();

        DB::transaction(function () use ($anneeScolaire, $ecoleId) {

            AnneeScolaire::where('ecole_id', $ecoleId)
                ->update([
                    'active' => false,
                ]);

            AnneeScolaire::where('id', $anneeScolaire->id)
                ->where('ecole_id', $ecoleId)
                ->update([
                    'active' => true,
                ]);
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