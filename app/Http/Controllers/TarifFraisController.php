<?php

namespace App\Http\Controllers;

use App\Models\AnneeScolaire;
use App\Models\Classe;
use App\Models\TarifFrais;
use App\Models\TypeFrais;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TarifFraisController extends Controller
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
     * Récupérer un tarif appartenant à l'établissement connecté.
     */
    private function trouverTarif(string $id): TarifFrais
    {
        return TarifFrais::query()
            ->where('ecole_id', $this->ecoleId())
            ->findOrFail($id);
    }

    /**
     * Règles de validation communes aux créations et modifications.
     */
    private function reglesValidation(int $ecoleId): array
    {
        return [
            'type_frais_id' => [
                'required',
                'integer',
                Rule::exists('types_frais', 'id')
                    ->where('ecole_id', $ecoleId),
            ],
            'annee_scolaire_id' => [
                'required',
                'integer',
                Rule::exists('annee_scolaires', 'id')
                    ->where('ecole_id', $ecoleId),
            ],
            'classe_id' => [
                'required',
                'integer',
                Rule::exists('classes', 'id')
                    ->where('ecole_id', $ecoleId),
            ],
            'montant' => [
                'required',
                'numeric',
                'min:0.01',
            ],
            'date_debut' => [
                'nullable',
                'date',
            ],
            'date_fin' => [
                'nullable',
                'date',
                'after_or_equal:date_debut',
            ],
            'actif' => [
                'nullable',
                'boolean',
            ],
        ];
    }

    /**
     * Messages de validation.
     */
    private function messagesValidation(): array
    {
        return [
            'type_frais_id.required' => 'Veuillez sélectionner un type de frais.',
            'type_frais_id.exists' => 'Le type de frais sélectionné est invalide.',
            'annee_scolaire_id.required' => 'Veuillez sélectionner une année scolaire.',
            'annee_scolaire_id.exists' => 'L’année scolaire sélectionnée est invalide.',
            'classe_id.required' => 'Veuillez sélectionner une classe.',
            'classe_id.exists' => 'La classe sélectionnée est invalide.',
            'montant.required' => 'Le montant du tarif est obligatoire.',
            'montant.numeric' => 'Le montant doit être un nombre valide.',
            'montant.min' => 'Le montant doit être supérieur à zéro.',
            'date_fin.after_or_equal' => 'La date de fin doit être postérieure ou égale à la date de début.',
        ];
    }

    /**
     * Liste des tarifs scolaires de l'établissement.
     */
    public function index()
    {
        $this->verifierPermission('frais.tarifs_voir');

        $ecoleId = $this->ecoleId();

        $tarifs = TarifFrais::query()
            ->with([
                'typeFrais',
                'anneeScolaire',
                'classe',
            ])
            ->where('ecole_id', $ecoleId)
            ->orderByDesc('id')
            ->paginate(10);

        return view('frais.tarifs.index', compact('tarifs'));
    }

    /**
     * Formulaire de création d'un tarif.
     */
    public function create()
    {
        $this->verifierPermission('frais.tarifs_gerer');

        $ecoleId = $this->ecoleId();

        $types = TypeFrais::query()
            ->where('ecole_id', $ecoleId)
            ->where('actif', true)
            ->orderBy('nom')
            ->get();

        $annees = AnneeScolaire::query()
            ->where('ecole_id', $ecoleId)
            ->orderByDesc('date_debut')
            ->get();

        $classes = Classe::query()
            ->where('ecole_id', $ecoleId)
            ->orderBy('nom')
            ->get();

        return view('frais.tarifs.create', compact(
            'types',
            'annees',
            'classes'
        ));
    }

    /**
     * Enregistrer un nouveau tarif.
     */
    public function store(Request $request)
    {
        $this->verifierPermission('frais.tarifs_gerer');

        $ecoleId = $this->ecoleId();

        $validated = $request->validate(
            $this->reglesValidation($ecoleId),
            $this->messagesValidation()
        );

        // Vérifier qu'un tarif identique n'existe pas dans cet établissement.
        $existe = TarifFrais::query()
            ->where('ecole_id', $ecoleId)
            ->where('type_frais_id', $validated['type_frais_id'])
            ->where('annee_scolaire_id', $validated['annee_scolaire_id'])
            ->where('classe_id', $validated['classe_id'])
            ->exists();

        if ($existe) {
            return back()
                ->withInput()
                ->withErrors([
                    'type_frais_id' => 'Un tarif existe déjà pour ce type de frais, cette année scolaire et cette classe.',
                ]);
        }

        $validated['ecole_id'] = $ecoleId;
        $validated['actif'] = $request->boolean('actif');

        TarifFrais::create($validated);

        return redirect()
            ->route('frais.tarifs.index')
            ->with('success', 'Tarif scolaire ajouté avec succès.');
    }

    /**
     * Afficher les détails d'un tarif.
     */
    public function show(string $id)
    {
        $this->verifierPermission('frais.tarifs_voir');

        $tarif = $this->trouverTarif($id);

        $tarif->load([
            'typeFrais',
            'anneeScolaire',
            'classe',
            'elevesFrais',
        ]);

        return view('frais.tarifs.show', compact('tarif'));
    }

    /**
     * Formulaire de modification.
     */
    public function edit(string $id)
    {
        $this->verifierPermission('frais.tarifs_gerer');

        $ecoleId = $this->ecoleId();

        $tarif = $this->trouverTarif($id);

        $types = TypeFrais::query()
            ->where('ecole_id', $ecoleId)
            ->orderBy('nom')
            ->get();

        $annees = AnneeScolaire::query()
            ->where('ecole_id', $ecoleId)
            ->orderByDesc('date_debut')
            ->get();

        $classes = Classe::query()
            ->where('ecole_id', $ecoleId)
            ->orderBy('nom')
            ->get();

        return view('frais.tarifs.edit', compact(
            'tarif',
            'types',
            'annees',
            'classes'
        ));
    }

    /**
     * Modifier un tarif scolaire.
     */
    public function update(Request $request, string $id)
    {
        $this->verifierPermission('frais.tarifs_gerer');

        $ecoleId = $this->ecoleId();

        $tarif = $this->trouverTarif($id);

        $validated = $request->validate(
            $this->reglesValidation($ecoleId),
            $this->messagesValidation()
        );

        // Vérifier les doublons dans le même établissement.
        $existe = TarifFrais::query()
            ->where('ecole_id', $ecoleId)
            ->where('type_frais_id', $validated['type_frais_id'])
            ->where('annee_scolaire_id', $validated['annee_scolaire_id'])
            ->where('classe_id', $validated['classe_id'])
            ->where('id', '!=', $tarif->id)
            ->exists();

        if ($existe) {
            return back()
                ->withInput()
                ->withErrors([
                    'type_frais_id' => 'Un autre tarif existe déjà pour ce type de frais, cette année scolaire et cette classe.',
                ]);
        }

        // L'établissement du tarif ne peut jamais être modifié par le formulaire.
        unset($validated['ecole_id']);

        $validated['actif'] = $request->boolean('actif');

        $tarif->update($validated);

        return redirect()
            ->route('frais.tarifs.index')
            ->with('success', 'Tarif scolaire modifié avec succès.');
    }

    /**
     * Supprimer un tarif scolaire.
     */
    public function destroy(string $id)
    {
        $this->verifierPermission('frais.tarifs_gerer');

        $tarif = $this->trouverTarif($id);

        // Protéger les frais déjà générés pour les élèves.
        if ($tarif->elevesFrais()->exists()) {
            return redirect()
                ->route('frais.tarifs.index')
                ->with(
                    'error',
                    'Impossible de supprimer ce tarif : il est déjà associé à des frais d’élèves.'
                );
        }

        $tarif->delete();

        return redirect()
            ->route('frais.tarifs.index')
            ->with('success', 'Tarif scolaire supprimé avec succès.');
    }
}