<?php
namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Spatie\Permission\Models\Role;

class CreateSuperAdmin extends Command
{
    protected $signature = 'superadmin:create';

    protected $description = 'Créer le premier Super Administrateur SaaS';

    public function handle(): int
    {
        $this->info('Création du Super Administrateur SaaS');

        $name  = trim($this->ask('Nom complet'));
        $email = strtolower(trim($this->ask('Adresse email')));

        if ($name === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Nom ou adresse email invalide.');
            return self::FAILURE;
        }

        if (User::withTrashed()->where('email', $email)->exists()) {
            $this->error('Cette adresse email est déjà utilisée.');
            return self::FAILURE;
        }

        $password     = $this->secret('Mot de passe');
        $confirmation = $this->secret('Confirmer le mot de passe');

        if (! $password || strlen($password) < 12 || $password !== $confirmation) {
            $this->error('Mot de passe invalide ou confirmation incorrecte. Minimum 12 caractères.');
            return self::FAILURE;
        }

        $role = Role::firstOrCreate([
            'name'       => 'Super Administrateur SaaS',
            'guard_name' => 'web',
        ]);

        $user = User::create([
            'name'     => $name,
            'email'    => $email,
            'password' => $password,
            'statut'   => true,
        ]);

        $user->assignRole($role);

        $this->newLine();
        $this->info('Super Administrateur créé avec succès.');
        $this->line('Email : ' . $email);
        $this->line('Accès : /super-admin');

        return self::SUCCESS;
    }
}