<?php
namespace App\Http\Controllers;

use App\Models\Annonce;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnnonceController extends Controller
{
    /**
     * Récupérer l'établissement de l'utilisateur connecté.
     */
    private function ecoleId(): int
    {
        $ecoleId = Auth::user()?->ecole_id;

        abort_unless(
            $ecoleId,
            403,
            "Aucun établissement n'est associé à votre compte."
        );

        return (int) $ecoleId;
    }

    /**
     * Vérifier la permission de l'utilisateur.
     */
    private function verifierPermission(string $permission): void
    {
        abort_unless(
            Auth::user()?->aPermission($permission),
            403,
            'Vous n’avez pas l’autorisation d’effectuer cette action.'
        );
    }

    /**
     * Vérifier qu'une annonce appartient à l'établissement connecté.
     */
    private function verifierAnnonce(Annonce $annonce): void
    {
        abort_unless(
            (int) $annonce->ecole_id === $this->ecoleId(),
            404
        );
    }

    /**
     * Liste des annonces de l'établissement.
     */
    public function index()
    {
        $this->verifierPermission('annonces.voir');

        $annonces = Annonce::where('ecole_id', $this->ecoleId())
            ->with('auteur')
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('annonces.index', compact('annonces'));
    }

    /**
     * Formulaire de création.
     */
    public function create()
    {
        $this->verifierPermission('annonces.creer');

        $this->ecoleId();

        return view('annonces.create');
    }

    /**
     * Enregistrer une annonce.
     */
    public function store(Request $request)
    {
        $this->verifierPermission('annonces.creer');

        $ecoleId = $this->ecoleId();

        $validated = $request->validate([
            'titre'            => ['required', 'string', 'max:255'],
            'categorie'        => [
                'required',
                'in:information,evenement,reunion,urgence,autre',
            ],
            'contenu'          => ['required', 'string'],
            'public_cible'     => ['required', 'in:tous,parents'],
            'statut'           => ['required', 'in:brouillon,publie'],
            'date_publication' => ['nullable', 'date'],
        ]);

        $validated['user_id']  = Auth::id();
        $validated['ecole_id'] = $ecoleId;

        if ($validated['statut'] === 'publie') {
            $validated['date_publication'] =
            $validated['date_publication'] ?? now();
        } else {
            $validated['date_publication'] = null;
        }

        Annonce::create($validated);

        return redirect()
            ->route('annonces.index')
            ->with('success', 'Annonce créée avec succès.');
    }

    /**
     * Formulaire de modification.
     */
    public function edit(Annonce $annonce)
    {
        $this->verifierPermission('annonces.modifier');

        $this->verifierAnnonce($annonce);

        return view('annonces.edit', compact('annonce'));
    }

    /**
     * Modifier une annonce.
     */
    public function update(Request $request, Annonce $annonce)
    {
        $this->verifierPermission('annonces.modifier');

        $this->verifierAnnonce($annonce);

        $validated = $request->validate([
            'titre'            => ['required', 'string', 'max:255'],
            'categorie'        => [
                'required',
                'in:information,evenement,reunion,urgence,autre',
            ],
            'contenu'          => ['required', 'string'],
            'public_cible'     => ['required', 'in:tous,parents'],
            'statut'           => ['required', 'in:brouillon,publie'],
            'date_publication' => ['nullable', 'date'],
        ]);

        if ($validated['statut'] === 'publie') {
            $validated['date_publication'] =
            $validated['date_publication'] ?? $annonce->date_publication ?? now();
        } else {
            $validated['date_publication'] = null;
        }

        $annonce->update($validated);

        return redirect()
            ->route('annonces.index')
            ->with('success', 'Annonce modifiée avec succès.');
    }

    /**
     * Publier une annonce.
     */
    public function publier(Annonce $annonce)
    {
        $this->verifierPermission('annonces.modifier');

        $this->verifierAnnonce($annonce);

        $annonce->update([
            'statut'           => 'publie',
            'date_publication' => now(),
        ]);

        return back()->with(
            'success',
            'Annonce publiée avec succès.'
        );
    }

    /**
     * Dépublier une annonce.
     */
    public function depublier(Annonce $annonce)
    {
        $this->verifierPermission('annonces.modifier');

        $this->verifierAnnonce($annonce);

        $annonce->update([
            'statut'           => 'brouillon',
            'date_publication' => null,
        ]);

        return back()->with(
            'success',
            'Annonce retirée de la publication.'
        );
    }

    /**
     * Supprimer une annonce.
     */
    public function destroy(Annonce $annonce)
    {
        $this->verifierPermission('annonces.supprimer');

        $this->verifierAnnonce($annonce);

        $annonce->delete();

        return redirect()
            ->route('annonces.index')
            ->with('success', 'Annonce supprimée avec succès.');
    }
}