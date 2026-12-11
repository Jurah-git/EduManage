<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\PermissionRegistrar;

class CreateSuperAdmin extends Command
{
    protected $signature = 'superadmin:create';

    protected $description = 'Créer le premier Super Administrateur SaaS';

    public function handle(): int
    {
        $this->info('Création du Super Administrateur SaaS');

        $name = trim((string) $this->ask('Nom complet'));
        $email = strtolower(trim((string) $this->ask('Adresse email')));

        if ($name === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Nom ou adresse email invalide.');
            return self::FAILURE;
        }

        if (User::withTrashed()->where('email', $email)->exists()) {
            $this->error('Cette adresse email est déjà utilisée.');
            return self::FAILURE;
        }

        $password = (string) $this->secret('Mot de passe');
        $confirmation = (string) $this->secret('Confirmer le mot de passe');

        if (strlen($password) < 12 || $password !== $confirmation) {
            $this->error('Mot de passe invalide ou confirmation incorrecte. Minimum 12 caractères.');
            return self::FAILURE;
        }

        $registrar = app(PermissionRegistrar::class);

        // Contexte SaaS utilisé par les middlewares.
        $registrar->setPermissionsTeamId(0);

        try {
            DB::transaction(function () use ($name, $email, $password) {
                $role = Role::firstOrCreate(
                    [
                        'name' => 'Super Administrateur SaaS',
                        'guard_name' => 'web',
                        'team_id' => null,
                    ]
                );

                $alreadyAssigned = DB::table('model_has_roles')
                    ->where('role_id', $role->id)
                    ->where('model_type', User::class)
                    ->exists();

                if ($alreadyAssigned) {
                    throw new \RuntimeException(
                        'Un Super Administrateur SaaS est déjà associé à ce rôle.'
                    );
                }

                $user = User::create([
                    'name' => $name,
                    'email' => $email,
                    'password' => $password,
                    'ecole_id' => null,
                    'statut' => true,
                ]);

                $user->assignRole($role);
            });
        } catch (\Throwable $e) {
            $this->error($e->getMessage());
            return self::FAILURE;
        } finally {
            $registrar->setPermissionsTeamId(null);
        }

        $this->newLine();
        $this->info('Super Administrateur SaaS créé avec succès.');
        $this->line('Email : ' . $email);
        $this->line('Accès : /super-admin');

        return self::SUCCESS;
    }
}
