<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! config('permission.teams')) {
            throw new RuntimeException(
                'Activez permission.teams avant cette migration.'
            );
        }

        $tables  = config('permission.table_names');
        $columns = config('permission.column_names');

        $team       = $columns['team_foreign_key'] ?? 'team_id';
        $role       = $columns['role_pivot_key'] ?? 'role_id';
        $permission = $columns['permission_pivot_key'] ?? 'permission_id';
        $model      = $columns['model_morph_key'] ?? 'model_id';

        $roles            = $tables['roles'];
        $modelRoles       = $tables['model_has_roles'];
        $modelPermissions = $tables['model_has_permissions'];

        // SQLite : les tests peuvent démarrer sans établissement.
        $schoolId = 1;

        if (Schema::hasTable('ecoles')) {
            $schoolId = (int) (DB::table('ecoles')->value('id') ?? 1);
        }

        // 1. Configurer la table roles.
        if (! Schema::hasColumn($roles, $team)) {
            Schema::table($roles, function (Blueprint $table) use ($team) {
                $table->unsignedBigInteger($team)->nullable();
            });

            Schema::table($roles, function (Blueprint $table) use ($team) {
                $table->dropUnique('roles_name_guard_name_unique');

                $table->index(
                    $team,
                    'roles_team_foreign_key_index'
                );

                $table->unique(
                    [$team, 'name', 'guard_name'],
                    'roles_team_name_guard_unique'
                );
            });
        }

        // 2. Configurer les deux tables pivot.
        foreach ([
            $modelPermissions => [
                'pivot'   => $permission,
                'primary' => 'model_has_permissions_permission_model_type_primary',
                'index'   => 'model_has_permissions_team_foreign_key_index',
            ],
            $modelRoles       => [
                'pivot'   => $role,
                'primary' => 'model_has_roles_role_model_type_primary',
                'index'   => 'model_has_roles_team_foreign_key_index',
            ],
        ] as $tableName => $definition) {

            if (! Schema::hasColumn($tableName, $team)) {
                Schema::table($tableName, function (Blueprint $table) use ($team) {
                    $table->unsignedBigInteger($team)->default(1);
                });
            }

            Schema::table($tableName, function (Blueprint $table) use (
                $team,
                $definition,
                $model,
                $tableName,
                $modelRoles,
                $roles,
                $tables
            ) {
                if (DB::getDriverName() !== 'sqlite') {
                    $table->dropForeign([$definition['pivot']]);
                }

                $table->dropPrimary();

                if (DB::getDriverName() !== 'sqlite') {
                    $table->index($team, $definition['index']);
                }

                $table->primary(
                    [$team, $definition['pivot'], $model, 'model_type'],
                    $definition['primary']
                );

                if (DB::getDriverName() !== 'sqlite') {
                    $referencedTable = $tableName === $modelRoles
                        ? $roles
                        : $tables['permissions'];

                    $table->foreign($definition['pivot'])
                        ->references('id')
                        ->on($referencedTable)
                        ->onDelete('cascade');
                }
            });
        }

        // 3. Affecter les rôles aux établissements.
        DB::table($roles)
            ->where('name', '!=', 'Super Administrateur SaaS')
            ->update([$team => $schoolId]);

        DB::table($roles)
            ->where('name', 'Super Administrateur SaaS')
            ->update([$team => null]);

        // 4. Affecter les pivots selon l'établissement de chaque utilisateur.
        foreach ([$modelRoles, $modelPermissions] as $pivotTable) {
            $assignments = DB::table($pivotTable)
                ->where('model_type', 'App\\Models\\User')
                ->select($model, 'model_type')
                ->distinct()
                ->get();

            foreach ($assignments as $assignment) {
                $user = DB::table('users')
                    ->where('id', $assignment->{$model})
                    ->first(['ecole_id']);

                if (! $user) {
                    continue;
                }

                $teamId = $user->ecole_id === null
                    ? 0
                    : (int) $user->ecole_id;

                DB::table($pivotTable)
                    ->where($model, $assignment->{$model})
                    ->where('model_type', 'App\\Models\\User')
                    ->update([$team => $teamId]);
            }
        }

        // 5. Vider le cache des permissions.
        app('cache')
            ->store(
                config('permission.cache.store') !== 'default'
                    ? config('permission.cache.store')
                    : null
            )
            ->forget(config('permission.cache.key'));
    }

    public function down(): void
    {
        throw new RuntimeException(
            'Migration Teams non réversible automatiquement : restauration manuelle nécessaire.'
        );
    }
};