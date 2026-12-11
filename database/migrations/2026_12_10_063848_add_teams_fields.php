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
            throw new RuntimeException('Activez permission.teams avant cette migration.');
        }

        $tables = config('permission.table_names');
        $columns = config('permission.column_names');

        $team = $columns['team_foreign_key'] ?? 'team_id';
        $role = $columns['role_pivot_key'] ?? 'role_id';
        $permission = $columns['permission_pivot_key'] ?? 'permission_id';
        $model = $columns['model_morph_key'] ?? 'model_id';

        $roles = $tables['roles'];
        $modelRoles = $tables['model_has_roles'];
        $modelPermissions = $tables['model_has_permissions'];

        $schoolId = 1;

        if (Schema::hasTable('ecoles')) {
            $schoolId = (int) (DB::table('ecoles')->value('id') ?? 1);
        }

        // 1. Configurer les rôles.
        if (! Schema::hasColumn($roles, $team)) {
            Schema::table($roles, function (Blueprint $table) use ($team) {
                $table->unsignedBigInteger($team)->nullable();
            });

            Schema::table($roles, function (Blueprint $table) use ($team) {
                $table->dropUnique('roles_name_guard_name_unique');
                $table->index($team, 'roles_team_foreign_key_index');
                $table->unique(
                    [$team, 'name', 'guard_name'],
                    'roles_team_name_guard_unique'
                );
            });
        }

        // 2. Ajouter team_id et son index aux tables pivot.
        // TiDB interdit la suppression des clés primaires clusterisées.
        // On conserve donc les clés primaires originales.
        $pivotDefinitions = [
            $modelPermissions => [
                'pivot' => $permission,
                'index' => 'model_has_permissions_team_foreign_key_index',
                'referenced' => $tables['permissions'],
            ],
            $modelRoles => [
                'pivot' => $role,
                'index' => 'model_has_roles_team_foreign_key_index',
                'referenced' => $roles,
            ],
        ];

        foreach ($pivotDefinitions as $tableName => $definition) {
            $pivot = $definition['pivot'];

            if (! Schema::hasColumn($tableName, $team)) {
                Schema::table($tableName, function (Blueprint $table) use ($team) {
                    $table->unsignedBigInteger($team)->default(1);
                });
            }

            $indexExists = DB::table('information_schema.STATISTICS')
                ->where('TABLE_SCHEMA', DB::getDatabaseName())
                ->where('TABLE_NAME', $tableName)
                ->where('INDEX_NAME', $definition['index'])
                ->exists();

            if (! $indexExists) {
                Schema::table($tableName, function (Blueprint $table) use ($team, $definition) {
                    $table->index($team, $definition['index']);
                });
            }

            // Restaurer une éventuelle clé étrangère supprimée
            // lors de la précédente tentative.
            if (DB::getDriverName() !== 'sqlite') {
                $foreignKeyExists = DB::table('information_schema.KEY_COLUMN_USAGE')
                    ->where('TABLE_SCHEMA', DB::getDatabaseName())
                    ->where('TABLE_NAME', $tableName)
                    ->where('COLUMN_NAME', $pivot)
                    ->whereNotNull('REFERENCED_TABLE_NAME')
                    ->exists();

                if (! $foreignKeyExists) {
                    Schema::table($tableName, function (Blueprint $table) use ($pivot, $definition) {
                        $table->foreign($pivot)
                            ->references('id')
                            ->on($definition['referenced'])
                            ->onDelete('cascade');
                    });
                }
            }
        }

        // 3. Affecter les rôles aux établissements.
        DB::table($roles)
            ->where('name', '!=', 'Super Administrateur SaaS')
            ->update([$team => $schoolId]);

        DB::table($roles)
            ->where('name', 'Super Administrateur SaaS')
            ->update([$team => null]);

        // 4. Affecter les pivots selon l'établissement des utilisateurs.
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