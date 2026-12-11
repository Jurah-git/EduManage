<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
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
     * Récupérer un utilisateur appartenant à l'établissement connecté.
     */
    private function trouverUtilisateur(int $id): User
    {
        return User::query()
            ->where('ecole_id', $this->ecoleId())
            ->findOrFail($id);
    }

    /**
     * Protéger les comptes principaux et les comptes techniques.
     */
    private function verifierCompteModifiable(User $user): void
    {
        abort_unless(
            (int) $user->ecole_id === $this->ecoleId(),
            404
        );

        // Le compte administrateur principal ne peut pas être supprimé
        // ou modifié depuis la gestion classique des utilisateurs.
        abort_if(
            (int) $user->id === 1,
            403,
            'Le compte administrateur principal est protégé.'
        );
    }

    /**
     * Liste des utilisateurs de l'établissement.
     */
    public function index()
    {
        $ecoleId = $this->ecoleId();

        $users = User::query()
            ->where('ecole_id', $ecoleId)
            ->latest()
            ->get();

        return view('users.index', compact('users'));
    }

    /**
     * Formulaire de création.
     */
    public function create()
    {
        $this->ecoleId();

        return view('users.create');
    }

    /**
     * Enregistrer un nouvel utilisateur.
     */
    public function store(Request $request)
    {
        $ecoleId = $this->ecoleId();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email'),
            ],
            'password' => [
                'required',
                'string',
                'min:6',
            ],
        ], [
            'name.required' => 'Le nom est obligatoire.',
            'email.required' => 'L’adresse e-mail est obligatoire.',
            'email.email' => 'L’adresse e-mail est invalide.',
            'email.unique' => 'Cette adresse e-mail est déjà utilisée.',
            'password.required' => 'Le mot de passe est obligatoire.',
            'password.min' => 'Le mot de passe doit contenir au moins 6 caractères.',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'ecole_id' => $ecoleId,
        ]);

        return redirect()
            ->route('users.index')
            ->with('success', 'Utilisateur créé avec succès.');
    }

    /**
     * Formulaire de modification.
     */
    public function edit(User $user)
    {
        $this->verifierCompteModifiable($user);

        return view('users.edit', compact('user'));
    }

    /**
     * Modifier un utilisateur.
     */
    public function update(Request $request, User $user)
    {
        $this->verifierCompteModifiable($user);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
        ], [
            'name.required' => 'Le nom est obligatoire.',
            'email.required' => 'L’adresse e-mail est obligatoire.',
            'email.email' => 'L’adresse e-mail est invalide.',
            'email.unique' => 'Cette adresse e-mail est déjà utilisée.',
        ]);

        // L'établissement et les rôles ne sont jamais modifiés ici.
        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        return redirect()
            ->route('users.index')
            ->with('success', 'Utilisateur modifié avec succès.');
    }

    /**
     * Supprimer un utilisateur.
     */
    public function destroy(User $user)
    {
        $this->verifierCompteModifiable($user);

        // La suppression utilise SoftDeletes si le modèle User
        // possède bien le trait SoftDeletes.
        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'Utilisateur supprimé avec succès.');
    }
}