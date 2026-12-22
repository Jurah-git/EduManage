<?php
namespace App\Http\Controllers;

use App\Models\Ecole;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\PermissionRegistrar;

class SuperAdminEcoleController extends Controller
{
    /**
     * Vérifier que l'utilisateur connecté est Super Admin SaaS.
     */
    private function verifierAcces(Request $request): void
    {
        abort_unless(
            $request->user()
            && $request->user()->hasRole('Super Administrateur SaaS'),
            403,
            'Accès réservé au Super Administrateur SaaS.'
        );
    }

    /**
     * Récupérer ou créer le rôle Administrateur d'un établissement.
     */

    private function roleAdministrateur(int $ecoleId): Role
    {
        $role = Role::firstOrCreate([
            'name'       => 'Administrateur',
            'guard_name' => 'web',
            'team_id'    => $ecoleId,
        ]);

        // Récupérer toutes les permissions disponibles.
        $permissions = \Spatie\Permission\Models\Permission::where(
            'guard_name',
            'web'
        )->get();

        // Attribuer toutes les permissions à cet administrateur.
        $role->syncPermissions($permissions);

        return $role;
    }

/**
 * Créer les rôles intégrés de chaque établissement.
 * Ces rôles sont réservés aux comptes Parent et Élève.
 */
    private function rolesIntegres(int $ecoleId): void
    {
        foreach (['Parent', 'eleve'] as $nom) {
            Role::firstOrCreate([
                'name'       => $nom,
                'guard_name' => 'web',
                'team_id'    => $ecoleId,
            ]);
        }
    }

    /**
     * Retrouver UNIQUEMENT l'administrateur principal.
     *
     * En cas de doublons historiques, le compte ayant le plus
     * petit ID est conservé comme compte principal.
     */
    private function administrateur(Ecole $ecole): ?User
    {
        return User::query()
            ->join('model_has_roles as mhr', function ($join) {
                $join->on('mhr.model_id', '=', 'users.id');
            })
            ->join('roles as r', 'r.id', '=', 'mhr.role_id')
            ->where('mhr.model_type', User::class)
            ->where('mhr.team_id', $ecole->id)
            ->where('r.name', 'Administrateur')
            ->where('r.guard_name', 'web')
            ->where('r.team_id', $ecole->id)
            ->where('users.ecole_id', $ecole->id)
            ->select('users.*')
            ->orderBy('users.id', 'asc')
            ->first();
    }

    /**
     * Liste des établissements.
     */
    public function index(Request $request)
    {
        $this->verifierAcces($request);

        $ecoles = Ecole::clients()
            ->withCount('users')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('nom', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        $ecoles->getCollection()->each(function ($ecole) {
            $ecole->setRelation(
                'administrateurPrincipal',
                $this->administrateur($ecole)
            );
        });

        return view('super-admin.ecoles.index', compact('ecoles'));
    }

    /**
     * Formulaire de création.
     */
    public function create(Request $request)
    {
        $this->verifierAcces($request);

        return view('super-admin.ecoles.create');
    }

    /**
     * Créer un établissement et SON administrateur principal.
     */
    public function store(Request $request)
    {
        $this->verifierAcces($request);

        $validated = $request->validate([
            'nom'             => ['required', 'string', 'max:255'],
            'slug'            => ['nullable', 'string', 'max:255', 'alpha_dash'],
            'email'           => ['nullable', 'email', 'max:255'],
            'telephone'       => ['nullable', 'string', 'max:30'],
            'adresse'         => ['nullable', 'string'],
            'statut'          => ['required', Rule::in(['active', 'suspendue'])],
            'date_expiration' => ['nullable', 'date'],

            'admin_name'      => ['required', 'string', 'max:255'],
            'admin_email'     => ['required', 'email', 'max:255', 'unique:users,email'],
            'admin_password'  => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $slug = ($validated['slug'] ?? null) ?: Str::slug($validated['nom']);

        if (Ecole::withTrashed()->where('slug', $slug)->exists()) {
            throw ValidationException::withMessages([
                'slug' => 'Cet identifiant est déjà utilisé.',
            ]);
        }

        $registrar      = app(PermissionRegistrar::class);
        $ancienneEquipe = $registrar->getPermissionsTeamId();

        try {
            DB::transaction(function () use ($validated, $slug, $registrar) {

                $ecole = Ecole::create([
                    'nom'             => $validated['nom'],
                    'slug'            => $slug,
                    'email'           => $validated['email'] ?? null,
                    'telephone'       => $validated['telephone'] ?? null,
                    'adresse'         => $validated['adresse'] ?? null,
                    'statut'          => $validated['statut'],
                    'date_expiration' => $validated['date_expiration'] ?? null,
                ]);

                // Définir le contexte de l'établissement.
                $registrar->setPermissionsTeamId($ecole->id);

                // Créer le rôle Administrateur avec ses permissions.
                $role = $this->roleAdministrateur($ecole->id);

// Créer automatiquement les rôles intégrés Parent et Élève.
                $this->rolesIntegres($ecole->id);

                // Créer un seul administrateur principal.
                $admin = User::create([
                    'name'     => $validated['admin_name'],
                    'email'    => $validated['admin_email'],
                    'password' => $validated['admin_password'],
                    'ecole_id' => $ecole->id,
                    'role'     => 'administrateur',
                    'statut'   => true,
                ]);

                $admin->assignRole($role);
            });
        } finally {
            $registrar->setPermissionsTeamId($ancienneEquipe);
        }

        $registrar->forgetCachedPermissions();

        return redirect()
            ->route('super-admin.ecoles.index')
            ->with('success', 'Établissement et compte administrateur créés avec succès.');
    }

    /**
     * Formulaire de modification.
     * Seul l'administrateur principal est transmis à la vue.
     */
    public function edit(Request $request, $id)
    {
        $this->verifierAcces($request);

        $etablissement = Ecole::findOrFail($id);
        if ($etablissement->isDemo()) {
            return redirect()->route('super-admin.demo.index');
        }

        $administrateur = $this->administrateur($etablissement);

        return view('super-admin.ecoles.edit', compact(
            'etablissement',
            'administrateur'
        ));
    }

    /**
     * Modifier l'établissement et son administrateur principal.
     *
     * IMPORTANT :
     * Aucun nouvel utilisateur n'est créé ici.
     * Les comptes enseignants, parents et élèves ne sont jamais modifiés.
     */
    public function update(Request $request, $id)
    {
        $this->verifierAcces($request);

        $ecole = Ecole::findOrFail($id);

        abort_if($ecole->isDemo(), 403, 'Gérez cet essai dans Comptes démo.');

        // Toujours retrouver le compte principal existant.
        $administrateur = $this->administrateur($ecole);

        if (! $administrateur) {
            return back()
                ->withInput()
                ->withErrors([
                    'admin_email' => "Aucun administrateur principal n'a été trouvé pour cet établissement.",
                ]);
        }

        $validated = $request->validate([
            // Informations de l'établissement.
            'nom'             => ['required', 'string', 'max:255'],

            'slug'            => [
                'required',
                'string',
                'max:255',
                Rule::unique('ecoles', 'slug')->ignore($ecole->id),
            ],

            'email'           => ['nullable', 'email', 'max:255'],
            'telephone'       => ['nullable', 'string', 'max:30'],
            'adresse'         => ['nullable', 'string', 'max:255'],
            'statut'          => ['required', Rule::in(['active', 'suspendue'])],
            'date_expiration' => ['nullable', 'date'],

            // Administrateur principal uniquement.
            'admin_name'      => ['required', 'string', 'max:255'],

            'admin_email'     => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($administrateur->id),
            ],

            'admin_password'  => [
                'nullable',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);

        DB::transaction(function () use (
            $ecole,
            $administrateur,
            $validated
        ) {

            // Modifier l'établissement.
            $ecole->update([
                'nom'             => $validated['nom'],
                'slug'            => $validated['slug'],
                'email'           => $validated['email'] ?? null,
                'telephone'       => $validated['telephone'] ?? null,
                'adresse'         => $validated['adresse'] ?? null,
                'statut'          => $validated['statut'],
                'date_expiration' => $validated['date_expiration'] ?? null,
            ]);

            // Modifier le compte principal existant.
            $administrateur->name  = $validated['admin_name'];
            $administrateur->email = $validated['admin_email'];

            // Le mot de passe reste inchangé si le champ est vide.
            if (! empty($validated['admin_password'])) {
                $administrateur->password = $validated['admin_password'];
            }

            $administrateur->save();
        });

        return redirect()
            ->route('super-admin.ecoles.index')
            ->with('success', 'Établissement et administrateur principal modifiés avec succès.');
    }

    /**
     * Vérifier si un compte doit être protégé.
     */
    private function utilisateurProtege(User $user): bool
    {
        return in_array((int) $user->id, [1, 11, 12, 15], true)
        || in_array(strtolower($user->email), [
            'jurah@gmail.com',
            'fina@gmail.com',
            'enseignant@gmail.com',
            'darkandriamanjaka@gmail.com',
        ], true);
    }

/**
 * Suppression logique d'un établissement.
 * L'établissement principal et les comptes protégés sont intouchables.
 */
    public function destroy(Request $request, $id)
    {
        $this->verifierAcces($request);

        $ecole = Ecole::findOrFail($id);

        if ((int) $ecole->id === 1) {
            return back()->withErrors([
                'suppression' => "L'établissement principal ne peut pas être supprimé.",
            ]);
        }

        $contientCompteProtege = User::withTrashed()->where('ecole_id', $ecole->id)
            ->where(function ($query) {
                $query->whereIn('id', [1, 11, 12, 15])
                    ->orWhereIn('email', [
                        'jurah@gmail.com',
                        'fina@gmail.com',
                        'enseignant@gmail.com',
                        'darkandriamanjaka@gmail.com',
                    ]);
            })
            ->exists();

        if ($contientCompteProtege) {
            return back()->withErrors([
                'suppression' => "Cet établissement contient un compte protégé et ne peut pas être supprimé.",
            ]);
        }

        $ecole->delete();

        return redirect()
            ->route('super-admin.ecoles.index')
            ->with('success', "L'établissement a été supprimé logiquement. Ses utilisateurs et ses données n'ont pas été supprimés.");
    }

/**
 * Suppression logique du seul administrateur principal de l'école.
 */
    public function destroyAdministrateur(Request $request, $ecoleId, $userId)
    {
        $this->verifierAcces($request);

        $ecole          = Ecole::findOrFail($ecoleId);
        $administrateur = $this->administrateur($ecole);

        if (! $administrateur || (int) $administrateur->id !== (int) $userId) {
            abort(404, "Cet utilisateur n'est pas l'administrateur principal de cet établissement.");
        }

        if ($this->utilisateurProtege($administrateur)) {
            return back()->withErrors([
                'suppression' => "Ce compte est protégé et ne peut pas être supprimé.",
            ]);
        }

        $administrateur->delete();

        return redirect()
            ->route('super-admin.ecoles.edit', $ecole->id)
            ->with('success', "Le compte administrateur principal a été supprimé logiquement.");
    }
}