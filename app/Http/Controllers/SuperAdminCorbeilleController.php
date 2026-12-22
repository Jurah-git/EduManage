<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Ecole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SuperAdminCorbeilleController extends Controller
{
    private function verifierAcces(Request $request): void
    {
        abort_unless(
            $request->user()
            && $request->user()->hasRole('Super Administrateur SaaS'),
            403
        );
    }

    private function administrateurs()
    {
        return User::query()
            ->whereNotNull('users.ecole_id')
            ->whereExists(function ($query) {
                $query->selectRaw('1')
                    ->from('model_has_roles as mhr')
                    ->join('roles as r', 'r.id', '=', 'mhr.role_id')
                    ->whereColumn('mhr.model_id', 'users.id')
                    ->whereColumn('mhr.team_id', 'users.ecole_id')
                    ->whereColumn('r.team_id', 'users.ecole_id')
                    ->where('mhr.model_type', User::class)
                    ->where('r.name', 'Administrateur')
                    ->where('r.guard_name', 'web');
            });
    }

    public function index(Request $request)
    {
        $this->verifierAcces($request);

        $search = trim((string) $request->input('search', ''));

        $totalComptes = $this->administrateurs()
            ->onlyTrashed()->count();

        $totalEcoles = Ecole::onlyTrashed()->count();

        $comptes = $this->administrateurs()
            ->onlyTrashed()
            ->with(['ecole' => function ($query) {
                $query->withTrashed();
            }])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('deleted_at')
            ->paginate(10, ['*'], 'comptes_page')
            ->withQueryString();

        $ecoles = Ecole::onlyTrashed()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nom', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('deleted_at')
            ->paginate(10, ['*'], 'ecoles_page')
            ->withQueryString();

        return view('super-admin.corbeille.index', compact(
            'comptes',
            'ecoles',
            'totalComptes',
            'totalEcoles',
            'search'
        ));
    }

    public function restaurerCompte(Request $request, $id)
    {
        $this->verifierAcces($request);

        $request->validate([
            'restaurer_ecole' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($request, $id) {

            $compte = $this->administrateurs()
                ->onlyTrashed()
                ->findOrFail($id);

            $ecole = Ecole::withTrashed()
                ->lockForUpdate()
                ->findOrFail($compte->ecole_id);

            $compte = $this->administrateurs()
                ->onlyTrashed()
                ->lockForUpdate()
                ->findOrFail($id);

            abort_unless(
                (int) $compte->ecole_id === (int) $ecole->id,
                409
            );

            if ($this->administrateurs()
                ->where('users.ecole_id', $ecole->id)
                ->exists()) {

                throw \Illuminate\Validation\ValidationException::withMessages([
                    'restauration' => "Cet établissement possède déjà un administrateur non supprimé.",
                ]);
            }

            if ($ecole->trashed()) {
                if (! $request->boolean('restaurer_ecole')) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'restauration' => "Veuillez également restaurer l'établissement associé.",
                    ]);
                }

                if (! $ecole->restore()) {
                    throw new \RuntimeException("Échec de la restauration de l'établissement.");
                }
            }

            if (! $compte->restore()) {
                throw new \RuntimeException("Échec de la restauration du compte.");
            }
        });

        Log::info('Restauration compte administrateur SaaS', [
            'super_admin_id' => $request->user()->id,
            'compte_id' => $id,
        ]);

        return redirect()
            ->route('super-admin.corbeille.index')
            ->with('success', 'Le compte administrateur a été restauré avec succès.');
    }

    public function restaurerEcole(Request $request, $id)
    {
        $this->verifierAcces($request);

        DB::transaction(function () use ($id) {
            $ecole = Ecole::onlyTrashed()
                ->lockForUpdate()
                ->findOrFail($id);

            if (! $ecole->restore()) {
                throw new \RuntimeException("Échec de la restauration.");
            }
        });

        Log::info('Restauration établissement SaaS', [
            'super_admin_id' => $request->user()->id,
            'ecole_id' => $id,
        ]);

        return redirect()
            ->route('super-admin.corbeille.index')
            ->with('success', "L'établissement a été restauré avec succès.");
    }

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

    public function supprimerCompte(Request $request, $id)
    {
        $this->verifierAcces($request);

        $request->validate([
            'confirmation' => ['required', 'in:SUPPRIMER'],
        ]);

        DB::transaction(function () use ($request, $id) {

            $compte = $this->administrateurs()
                ->onlyTrashed()
                ->lockForUpdate()
                ->findOrFail($id);

            abort_if(
                $this->utilisateurProtege($compte)
                || (int) $compte->id === (int) $request->user()->id
                ,
                403,
                'Ce compte est protégé.'
            );

            $dependances = [
                'paiements' => 'user_id',
                'annulations_paiements' => 'user_id',
                'messages' => 'sender_id',
            ];

            foreach ($dependances as $table => $colonne) {
                if (DB::table($table)
                    ->where($colonne, $compte->id)
                    ->exists()) {

                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'suppression' => "Suppression impossible : ce compte possède un historique dans la table {$table}.",
                    ]);
                }
            }

            foreach (['model_has_roles', 'model_has_permissions'] as $table) {
                DB::table($table)
                    ->where('model_type', User::class)
                    ->where('model_id', $compte->id)
                    ->delete();
            }

            if (\Illuminate\Support\Facades\Schema::hasTable('push_subscriptions')) {
                DB::table('push_subscriptions')
                    ->where('user_id', $compte->id)
                    ->delete();
            }


            DB::table('sessions')
                ->where('user_id', $compte->id)
                ->delete();

            DB::table('password_reset_tokens')
                ->where('email', $compte->email)
                ->delete();

if (! $compte->forceDelete()) {
                throw new \RuntimeException(
                    'La suppression définitive a échoué.'
                );
            }
        });

        app(\Spatie\Permission\PermissionRegistrar::class)
            ->forgetCachedPermissions();

        Log::warning('Suppression définitive compte SaaS', [
            'super_admin_id' => $request->user()->id,
            'compte_id' => $id,
        ]);

        return redirect()
            ->route('super-admin.corbeille.index')
            ->with('success', 'Le compte a été supprimé définitivement.');
    }

    public function supprimerEcole(Request $request, $id)
    {
        $this->verifierAcces($request);

        $request->validate([
            'confirmation' => ['required', 'in:SUPPRIMER'],
        ]);

        abort_if((int) $id === 1, 403,
            "L'établissement principal est protégé."
        );

        DB::transaction(function () use ($request, $id) {

            $ecole = Ecole::onlyTrashed()
                ->lockForUpdate()
                ->findOrFail($id);

            $ecoleId = $ecole->id;

            $utilisateurs = User::withTrashed()
                ->where('ecole_id', $ecoleId)
                ->lockForUpdate()
                ->get();

            foreach ($utilisateurs as $user) {
                abort_if(
                    $this->utilisateurProtege($user)
                    || (int) $user->id === (int) $request->user()->id,
                    403,
                    "Cet établissement contient un compte protégé."
                );
            }

            // Tables appartenant directement à l'établissement.
            // Ordre : enfants avant parents.

            $tables = [
                'presence_lignes',
                'presence_seances',
                'abonnements_saas',
                'annulations_paiements',
                'details_paiements',
                'recus',
                'paiements',
                'eleves_frais',
                'inscriptions_activites',
                'tarifs_frais',
                'types_frais',
                'inscriptions',
                'creneaux_emploi_temps',
                'emplois_temps',
                'emprunts',
                'notes',
                'bulletins',
                'messages',
                'conversations',
                'annonces',
                'eleves',
                'parents',
                'livres',
                'categories_livres',
                'matieres',
                'enseignants',
                'salles',
                'classes',
                'periodes',
                'annee_scolaires',
                'activite_parascolaires',
                'ecole_settings',
                'users',
            ];

            // Vérifier que le schéma correspond à celui attendu.

            $schema = DB::connection()->getSchemaBuilder();

            $database = DB::connection()->getDatabaseName();

            $schemaName = DB::connection()->getDriverName() === 'sqlite'
                ? 'main'
                : $database;

            $tablesReelles = [];

            foreach ($schema->getTables($schemaName) as $tableInfo) {

                $tableName = $tableInfo['name'];

                if ($schema->hasColumn($tableName, 'ecole_id')) {
                    $tablesReelles[] = $tableName;
                }
            }

            if (array_diff($tablesReelles, $tables)
                || array_diff($tables, $tablesReelles)) {

                throw \Illuminate\Validation\ValidationException::withMessages([
                    'suppression' => "Le schema de la base a change. Suppression bloquee par securite.",
                ]);
            }

            // Verifier les references entre etablissements.

            foreach ($tables as $enfant) {

                foreach ($schema->getForeignKeys($enfant) as $relation) {

                    $parent = $relation['foreign_table'];

                    if (! in_array($parent, $tables, true)) {
                        continue;
                    }

                    $foreignSchema = $relation['foreign_schema'] ?? null;

                    if ($foreignSchema !== null
                        && $foreignSchema !== $schemaName) {

                        throw \Illuminate\Validation\ValidationException::withMessages([
                            'suppression' => "Reference vers une base externe detectee.",
                        ]);
                    }

                    $colonnes = $relation['columns'];
                    $colonnesParent = $relation['foreign_columns'];

                    if (count($colonnes) !== count($colonnesParent)
                        || empty($colonnes)) {

                        throw \Illuminate\Validation\ValidationException::withMessages([
                            'suppression' => "Relation SQL non reconnue.",
                        ]);
                    }

                    $existe = DB::table($enfant . ' as enfant')
                        ->join($parent . ' as parent', function ($join) use (
                            $colonnes,
                            $colonnesParent
                        ) {
                            foreach ($colonnes as $index => $colonne) {
                                $join->on(
                                    'enfant.' . $colonne,
                                    '=',
                                    'parent.' . $colonnesParent[$index]
                                );
                            }
                        })
                        ->where('parent.ecole_id', $ecoleId)
                        ->where(function ($query) use ($ecoleId) {
                            $query->whereNull('enfant.ecole_id')
                                ->orWhere('enfant.ecole_id', '!=', $ecoleId);
                        })
                        ->exists();

                    if ($existe) {

                        throw \Illuminate\Validation\ValidationException::withMessages([
                            'suppression' => "Reference externe detectee dans {$enfant}.",
                        ]);
                    }
                }
            }


            // Relations indirectes.

            $pivots = [
                'classe_matiere' => [
                    'classe_id' => 'classes',
                    'matiere_id' => 'matieres',
                ],
                'classe_matiere_coefficients' => [
                    'classe_id' => 'classes',
                    'matiere_id' => 'matieres',
                ],
                'eleve_parent' => [
                    'eleve_id' => 'eleves',
                    'parent_id' => 'parents',
                ],
                'annonce_parent_lues' => [
                    'annonce_id' => 'annonces',
                    'parent_id' => 'parents',
                ],
                'message_user_hides' => [
                    'message_id' => 'messages',
                    'user_id' => 'users',
                ],
            ];

            foreach ($pivots as $table => $colonnes) {

                $query = DB::table($table);

                foreach ($colonnes as $colonne => $parent) {
                    $query->whereIn(
                        $colonne,
                        DB::table($parent)
                            ->where('ecole_id', $ecoleId)
                            ->select('id')
                    );
                }

                $query->delete();

                // Bloquer si une liaison externe subsiste.

                foreach ($colonnes as $colonne => $parent) {

                    if (DB::table($table)
                        ->whereIn(
                            $colonne,
                            DB::table($parent)
                                ->where('ecole_id', $ecoleId)
                                ->select('id')
                        )
                        ->exists()) {

                        throw \Illuminate\Validation\ValidationException::withMessages([
                            'suppression' => "Liaison externe détectée dans {$table}.",
                        ]);
                    }
                }
            }

            $idsEcole = $utilisateurs->pluck('id')->all();

            foreach (['model_has_roles', 'model_has_permissions'] as $pivot) {

                $affectationExterne = DB::table($pivot)
                    ->where('model_type', User::class)
                    ->whereIn('model_id', $idsEcole)
                    ->where(function ($query) use ($ecoleId) {
                        $query->whereNull('team_id')
                            ->orWhere('team_id', '!=', $ecoleId);
                    })
                    ->exists();

                $utilisateurExterne = DB::table($pivot)
                    ->where('team_id', $ecoleId)
                    ->where(function ($query) use ($idsEcole) {
                        $query->where('model_type', '!=', User::class)
                            ->orWhereNotIn('model_id', $idsEcole);
                    })
                    ->exists();

                if ($affectationExterne || $utilisateurExterne) {

                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'suppression' => "Affectation externe detectee dans {$pivot}.",
                    ]);
                }
            }

            $roleIdsEcole = DB::table('roles')
                ->where('team_id', $ecoleId)
                ->pluck('id');

            if (DB::table('model_has_roles')
                ->whereIn('role_id', $roleIdsEcole)
                ->where(function ($query) use ($ecoleId) {
                    $query->whereNull('team_id')
                        ->orWhere('team_id', '!=', $ecoleId);
                })
                ->exists()) {

                throw \Illuminate\Validation\ValidationException::withMessages([
                    'suppression' => "Un role de cet etablissement est utilise dans un autre contexte.",
                ]);
            }


            // Sessions, notifications et réinitialisations.

            $userIds = $utilisateurs->pluck('id')->all();
            $emails = $utilisateurs->pluck('email')->all();

            DB::table('sessions')
                ->whereIn('user_id', $userIds)
                ->delete();

            DB::table('push_subscriptions')
                ->whereIn('user_id', $userIds)
                ->delete();

            DB::table('password_reset_tokens')
                ->whereIn('email', $emails)
                ->delete();

            // Permissions individuelles.

            foreach (['model_has_roles', 'model_has_permissions'] as $table) {

                DB::table($table)
                    ->where('model_type', User::class)
                    ->whereIn('model_id', $userIds)
                    ->delete();

                DB::table($table)
                    ->where('team_id', $ecoleId)
                    ->delete();
            }

            // Rôles propres à l'établissement.

            $roleIds = DB::table('roles')
                ->where('team_id', $ecoleId)
                ->pluck('id');

            DB::table('role_has_permissions')
                ->whereIn('role_id', $roleIds)
                ->delete();

            DB::table('roles')
                ->where('team_id', $ecoleId)
                ->delete();

            // Suppression définitive des données scolaires.

            foreach ($tables as $table) {
                DB::table($table)
                    ->where('ecole_id', $ecoleId)
                    ->delete();
            }

            // Vérification finale.

            foreach ($tables as $table) {
                if (DB::table($table)
                    ->where('ecole_id', $ecoleId)
                    ->exists()) {

                    throw new \RuntimeException(
                        "Des données subsistent dans {$table}."
                    );
                }
            }

            // Supprimer définitivement l'établissement.

            if (! $ecole->forceDelete()) {
                throw new \RuntimeException(
                    "La suppression définitive a échoué."
                );
            }
        });

        app(\Spatie\Permission\PermissionRegistrar::class)
            ->forgetCachedPermissions();

        Log::warning('Suppression définitive établissement SaaS', [
            'super_admin_id' => $request->user()->id,
            'ecole_id' => $id,
        ]);

        return redirect()
            ->route('super-admin.corbeille.index')
            ->with(
                'success',
                "L'établissement et ses données SQL ont été supprimés définitivement."
            );
    }
}