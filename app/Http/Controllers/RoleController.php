<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use Illuminate\Support\Facades\DB;

class RoleController extends Controller
{
    private array $modules = [
        'eleves' => 'Élèves',
        'classes' => 'Classes',
        'matieres' => 'Matières',
        'enseignants' => 'Enseignants',
        'notes' => 'Notes',
        'bulletins' => 'Bulletins',
        'emploi_temps' => 'Emploi du temps',
        'cahier_texte' => 'Cahier de texte',
        'bibliotheque' => 'Bibliothèque',
        'parents' => 'Parents',
        'presences' => 'Présences',
        'annonces' => 'Annonces',
        'messagerie_parents' => 'Messagerie des parents',
        'inscriptions' => 'Inscriptions',
        'paiements' => 'Paiements',
        'frais' => 'Frais et Écolages',
        'utilisateurs' => 'Utilisateurs',
        'rapports' => 'Rapports',
        'periodes' => 'Périodes',
        'coefficients' => 'Coefficients',
        'salles' => 'Salles',
        'pointage' => 'Pointage',
        'annees_scolaires' => 'Années scolaires',
        'parascolaires' => 'Activités parascolaires',
        'rang_matiere' => 'Rang par matière',
    ];

    private array $permissionsParModule = [
        'eleves' => [
            'voir' => 'Consulter',
            'creer' => 'Ajouter un élève',
            'modifier' => 'Modifier',
            'supprimer' => 'Supprimer',
        ],
        'annonces' => [
            'voir' => 'Consulter les annonces',
            'creer' => 'Créer une annonce',
            'modifier' => 'Modifier une annonce',
            'supprimer' => 'Supprimer une annonce',
        ],
        'messagerie_parents' => [
            'voir' => 'Consulter les conversations',
            'repondre' => 'Envoyer et répondre aux messages',
            'modifier' => 'Modifier ses propres messages',
            'masquer' => 'Masquer un message dans son espace',
            'supprimer' => 'Supprimer ses propres messages pour tous',
        ],
        'classes' => [
            'voir' => 'Consulter',
            'creer' => 'Créer une classe',
            'modifier' => 'Modifier',
            'supprimer' => 'Supprimer',
        ],
        'matieres' => [
            'voir' => 'Consulter',
            'creer' => 'Ajouter une matière',
            'modifier' => 'Modifier',
            'supprimer' => 'Supprimer',
        ],
        'enseignants' => [
            'voir' => 'Consulter',
            'show' => 'Voir',
            'creer' => 'Ajouter',
            'modifier' => 'Modifier',
            'supprimer' => 'Supprimer',
        ],
        'notes' => [
            'voir' => 'Consulter',
        ],
        'bulletins' => [
            'voir' => 'Consulter la liste',
            'creer' => 'Générer',
            'afficher' => 'Voir',
            'telecharger' => 'Télécharger',
            'imprimer' => 'Imprimer',
        ],
        'emploi_temps' => [
            'voir' => 'Consulter',
            'show' => 'Voir les détails',
            'creer' => 'Ajouter',
            'modifier' => 'Modifier',
            'supprimer' => 'Supprimer',
            'valider' => 'Publier / Dépublier',
        ],
        'cahier_texte' => [
            'voir' => 'Consulter',
            'creer' => 'Ajouter une séance',
            'modifier' => 'Modifier',
            'supprimer' => 'Supprimer',
            'valider' => 'Valider',
        ],
        'bibliotheque' => [
            'voir' => 'Consulter',
            'creer' => 'Ajouter un livre',
            'modifier' => 'Modifier',
            'supprimer' => 'Supprimer',
            'valider' => 'Valider un emprunt',
        ],
        'parents' => [
            'voir' => 'Consulter',
            'creer' => 'Ajouter un parent',
            'modifier' => 'Modifier',
            'supprimer' => 'Supprimer',
        ],
        'presences' => [
            'voir' => 'Consulter les fiches',
            'imprimer' => 'Préparer et imprimer les fiches papier',
            'creer' => 'Enregistrer les présences après le cours',
            'modifier' => 'Corriger les présences enregistrées',
            'supprimer' => 'Annuler une fiche',
            'rapports' => 'Consulter les rapports de présence',
            'valider' => 'Valider (ancienne permission)',
        ],
        'inscriptions' => [
            'voir' => 'Consulter',
            'creer' => 'Inscrire un élève',
            'modifier' => 'Modifier',
            'valider' => 'Valider une inscription',
        ],
        'paiements' => [
            'voir' => 'Consulter',
            'creer' => 'Enregistrer un paiement',
            'modifier' => 'Modifier',
            'supprimer' => 'Supprimer',
            'valider' => 'Valider un paiement',
        ],
        'frais' => [
            'dashboard' => 'Tableau de bord financier',
            'types_voir' => 'Consulter les types de frais',
            'types_creer' => 'Ajouter un type de frais',
            'types_modifier' => 'Modifier un type de frais',
            'types_supprimer' => 'Supprimer un type de frais',
            'tarifs_voir' => 'Consulter les tarifs scolaires',
            'tarifs_gerer' => 'Gérer les tarifs scolaires',
            'situations_voir' => 'Consulter les situations financières',
            'encaisser' => 'Enregistrer un paiement',
            'paiements_voir' => 'Consulter les paiements',
            'paiements_annuler' => 'Annuler un paiement',
            'recus_voir' => 'Consulter les reçus',
            'recus_imprimer' => 'Imprimer les reçus',
            'rapports_voir' => 'Consulter les rapports financiers',
        ],
        'utilisateurs' => [
            'voir' => 'Consulter',
            'creer' => 'Créer un utilisateur',
            'modifier' => 'Modifier',
            'supprimer' => 'Supprimer',
        ],
        'rapports' => [
            'voir' => 'Consulter les rapports',
        ],
        'periodes' => [
            'voir' => 'Consulter',
            'creer' => 'Créer une période',
            'modifier' => 'Modifier',
            'supprimer' => 'Supprimer',
        ],
        'coefficients' => [
            'voir' => 'Consulter',
            'modifier' => 'Configurer',
        ],
        'salles' => [
            'voir' => 'Consulter',
            'creer' => 'Ajouter une salle',
            'modifier' => 'Modifier',
            'supprimer' => 'Supprimer',
        ],
        'pointage' => [
            'voir' => 'Consulter la configuration du pointage',
            'modifier' => 'Modifier la configuration du pointage',
        ],
        'annees_scolaires' => [
            'voir' => 'Consulter',
            'creer' => 'Créer une année scolaire',
            'modifier' => 'Modifier',
            'supprimer' => 'Supprimer',
        ],
        'parascolaires' => [
            'voir' => 'Consulter les activités',
            'creer' => 'Créer une activité',
            'modifier' => 'Modifier une activité',
            'supprimer' => 'Supprimer une activité',
            'inscrire' => 'Gérer les inscriptions',
            'seances' => 'Gérer les séances',
        ],
        'rang_matiere' => [
            'voir' => 'Consulter le rang des matières',
            'modifier' => 'Modifier le rang des matières',
        ],
    ];

    private function ecoleId(): int
    {
        $user = auth()->user();

        abort_unless(
            $user && $user->ecole_id,
            403,
            'Aucun établissement associé à votre compte.'
        );

        return (int) $user->ecole_id;
    }

    private function rolesEcole()
    {
        return Role::query()
            ->where('team_id', $this->ecoleId())
            ->where('guard_name', 'web');
    }

    private function verifierRole(Role $role): void
    {
        abort_unless(
            (int) $role->team_id === $this->ecoleId()
            && $role->guard_name === 'web',
            404
        );
    }

    private function estRoleSysteme(Role $role): bool
    {
        return in_array(
            mb_strtolower($role->name),
            [
                'administrateur',
                'super administrateur SaaS',
            ],
            true
        );
    }

    private function nomsPermissionsAutorises()
    {
        return collect($this->permissionsParModule)
            ->flatMap(function ($actions, $module) {
                return collect(array_keys($actions))
                    ->map(fn ($action) => $module . '.' . $action);
            })
            ->values();
    }

    public function index()
    {
        $roles = $this->rolesEcole()
            ->withCount('permissions')
            ->orderBy('name')
            ->get();

        return view('config.roles.index', compact('roles'));
    }

    public function create()
    {
        $this->ecoleId();

        return view('config.roles.create');
    }

    public function store(Request $request)
    {
        $ecoleId = $this->ecoleId();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('roles', 'name')
                    ->where('team_id', $ecoleId)
                    ->where('guard_name', 'web'),
            ],
        ]);

        $name = trim($validated['name']);

        if (in_array(mb_strtolower($name), [
            'administrateur',
            'super administrateur saas',
        ], true)) {
            return back()
                ->withInput()
                ->withErrors([
                    'name' => 'Ce nom de rôle est réservé au système.',
                ]);
        }

        Role::create([
            'name' => $name,
            'guard_name' => 'web',
            'team_id' => $ecoleId,
        ]);

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return redirect()
            ->route('config.roles.index')
            ->with('success', 'Rôle créé avec succès.');
    }

    public function editPermissions(Role $role)
    {
        $this->verifierRole($role);

        abort_if(
            $this->estRoleSysteme($role),
            403,
            'Les permissions de ce rôle système ne peuvent pas être modifiées.'
        );

        $modules = $this->modules;
        $permissionsParModule = $this->permissionsParModule;
        $nomsAutorises = $this->nomsPermissionsAutorises();

        $permissions = Permission::query()
            ->where('guard_name', 'web')
            ->whereIn('name', $nomsAutorises)
            ->orderBy('name')
            ->get();

        $selectedPermissions = $role->permissions()
            ->where('guard_name', 'web')
            ->pluck('name')
            ->all();

        return view('config.roles.permissions', compact(
            'role',
            'modules',
            'permissionsParModule',
            'permissions',
            'selectedPermissions'
        ));
    }

    public function updatePermissions(Request $request, Role $role)
    {
        $this->verifierRole($role);

        abort_if(
            $this->estRoleSysteme($role),
            403,
            'Les permissions de ce rôle système ne peuvent pas être modifiées.'
        );

        $validated = $request->validate([
            'permissions' => ['nullable', 'array'],
            'permissions.*' => [
                'string',
                'distinct',
                Rule::exists('permissions', 'name')
                    ->where('guard_name', 'web'),
            ],
        ]);

        $nomsAutorises = $this->nomsPermissionsAutorises();
        $permissionsDemandees = collect($validated['permissions'] ?? []);

        if ($permissionsDemandees->diff($nomsAutorises)->isNotEmpty()) {
            return back()
                ->withInput()
                ->withErrors([
                    'permissions' => 'Une ou plusieurs permissions ne sont pas autorisées.',
                ]);
        }

        $permissions = Permission::query()
            ->where('guard_name', 'web')
            ->whereIn('name', $permissionsDemandees)
            ->get();

        DB::transaction(function () use ($role, $permissions) {
            $roleVerifie = $this->rolesEcole()
                ->whereKey($role->id)
                ->lockForUpdate()
                ->firstOrFail();

            $roleVerifie->syncPermissions($permissions);
        });

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return redirect()
            ->route('config.roles.index')
            ->with(
                'success',
                'Permissions du rôle « ' . $role->name . ' » enregistrées.'
            );
    }

    public function destroy(Role $role)
    {
        $this->verifierRole($role);

        if ($this->estRoleSysteme($role)) {
            return back()->with(
                'error',
                'Ce rôle système ne peut pas être supprimé.'
            );
        }

        $role->loadCount('users');

        if ($role->users_count > 0) {
            return back()->with(
                'error',
                'Ce rôle est attribué à un utilisateur. Retirez-le avant de le supprimer.'
            );
        }

        DB::transaction(function () use ($role) {
            $roleVerifie = $this->rolesEcole()
                ->whereKey($role->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_if(
                $roleVerifie->users()->exists(),
                409,
                'Ce rôle est actuellement attribué à un utilisateur.'
            );

            $roleVerifie->delete();
        });

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return redirect()
            ->route('config.roles.index')
            ->with('success', 'Rôle supprimé avec succès.');
    }
}