<?php

namespace App\Http\Controllers;

use App\Models\Salle;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SalleController extends Controller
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
     * Vérifier qu'une salle appartient à l'établissement connecté.
     */
    private function verifierSalle(Salle $salle): void
    {
        abort_unless(
            (int) $salle->ecole_id === $this->ecoleId(),
            404
        );
    }

    /**
     * Liste des salles de l'établissement.
     */
    public function index(Request $request)
    {
        $ecoleId = $this->ecoleId();

        $validated = $request->validate([
            'recherche' => ['nullable', 'string', 'max:100'],
            'statut' => [
                'nullable',
                Rule::in(['Disponible', 'Maintenance', 'Indisponible']),
            ],
        ]);

        $query = Salle::query()
            ->where('ecole_id', $ecoleId);

        if (!empty($validated['recherche'])) {
            $recherche = $validated['recherche'];

            $query->where(function ($q) use ($recherche) {
                $q->where('code', 'like', "%{$recherche}%")
                    ->orWhere('nom', 'like', "%{$recherche}%")
                    ->orWhere('batiment', 'like', "%{$recherche}%")
                    ->orWhere('type', 'like', "%{$recherche}%");
            });
        }

        if (!empty($validated['statut'])) {
            $query->where('statut', $validated['statut']);
        }

        $salles = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('salles.index', compact('salles'));
    }

    /**
     * Formulaire de création.
     */
    public function create()
    {
        $this->ecoleId();

        return view('salles.create');
    }

    /**
     * Enregistrer une nouvelle salle.
     */
    public function store(Request $request)
    {
        $ecoleId = $this->ecoleId();

        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'batiment' => ['nullable', 'string', 'max:255'],
            'etage' => ['nullable', 'string', 'max:100'],
            'capacite' => ['required', 'integer', 'min:1', 'max:10000'],
            'type' => [
                'required',
                Rule::in([
                    'Ordinaire',
                    'Laboratoire',
                    'Informatique',
                    'Autre',
                ]),
            ],
            'statut' => [
                'required',
                Rule::in([
                    'Disponible',
                    'Maintenance',
                    'Indisponible',
                ]),
            ],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        // L'établissement est toujours défini côté serveur.
        $validated['ecole_id'] = $ecoleId;

        $salle = Salle::create($validated);

        return redirect()
            ->route('salles.show', $salle)
            ->with(
                'success',
                'Salle créée avec succès. Code : ' . $salle->code
            );
    }

    /**
     * Afficher une salle.
     */
    public function show(Salle $salle)
    {
        $this->verifierSalle($salle);

        return view('salles.show', compact('salle'));
    }

    /**
     * Formulaire de modification.
     */
    public function edit(Salle $salle)
    {
        $this->verifierSalle($salle);

        return view('salles.edit', compact('salle'));
    }

    /**
     * Modifier une salle.
     */
    public function update(Request $request, Salle $salle)
    {
        $this->verifierSalle($salle);

        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'batiment' => ['nullable', 'string', 'max:255'],
            'etage' => ['nullable', 'string', 'max:100'],
            'capacite' => ['required', 'integer', 'min:1', 'max:10000'],
            'type' => [
                'required',
                Rule::in([
                    'Ordinaire',
                    'Laboratoire',
                    'Informatique',
                    'Autre',
                ]),
            ],
            'statut' => [
                'required',
                Rule::in([
                    'Disponible',
                    'Maintenance',
                    'Indisponible',
                ]),
            ],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        // Ne jamais accepter un changement d'établissement depuis le formulaire.
        unset($validated['ecole_id']);

        $salle->update($validated);

        return redirect()
            ->route('salles.show', $salle)
            ->with('success', 'Salle modifiée avec succès.');
    }

    /**
     * Supprimer une salle.
     */
    public function destroy(Salle $salle)
    {
        $this->verifierSalle($salle);

        $salle->delete();

        return redirect()
            ->route('salles.index')
            ->with('success', 'Salle supprimée avec succès.');
    }
}