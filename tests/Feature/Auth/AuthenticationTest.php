<?php

use App\Models\Ecole;
use App\Models\Role;
use App\Models\User;
use Spatie\Permission\PermissionRegistrar;

test('login screen can be rendered', function () {
    $this->get('/login')->assertOk();
});

test('users can authenticate using the login screen', function () {
    $ecole = Ecole::create([
        'nom' => 'Ecole Authentification',
        'slug' => 'ecole-authentification',
        'statut' => 'active',
        'date_expiration' => today()->addMonths(3),
    ]);

    $user = User::factory()->create([
        'ecole_id' => $ecole->id,
    ]);

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $this->assertAuthenticatedAs($user);

    $response->assertRedirect(route('dashboard'));
});

test('users can not authenticate with invalid password', function () {
    $ecole = Ecole::create([
        'nom' => 'Ecole Mot de Passe',
        'slug' => 'ecole-mot-de-passe',
        'statut' => 'active',
    ]);

    $user = User::factory()->create([
        'ecole_id' => $ecole->id,
    ]);

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'wrong-password',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('users can logout', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/logout');

    $this->assertGuest();

    $response->assertRedirect('/');
});

test('un utilisateur sans etablissement ne peut pas se connecter', function () {
    $user = User::factory()->create([
        'ecole_id' => null,
    ]);

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $this->assertGuest();

    $response->assertRedirect(route('login'))
        ->assertSessionHasErrors('email');
});

test('un utilisateur avec un abonnement expire ne peut pas se connecter', function () {
    $ecole = Ecole::create([
        'nom' => 'Ecole Expiree',
        'slug' => 'ecole-expiree',
        'statut' => 'active',
        'date_expiration' => today()->subDay(),
    ]);

    $user = User::factory()->create([
        'ecole_id' => $ecole->id,
    ]);

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $this->assertGuest();

    $response->assertRedirect(route('abonnement.expire'));
});

test('un utilisateur avec un etablissement suspendu ne peut pas se connecter', function () {
    $ecole = Ecole::create([
        'nom' => 'Ecole Suspendue',
        'slug' => 'ecole-suspendue',
        'statut' => 'suspendue',
        'date_expiration' => today()->addYear(),
    ]);

    $user = User::factory()->create([
        'ecole_id' => $ecole->id,
    ]);

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $this->assertGuest();

    $response->assertRedirect(route('login'))
        ->assertSessionHasErrors('email');
});

test('un abonnement reste valide le dernier jour', function () {
    $ecole = Ecole::create([
        'nom' => 'Ecole Dernier Jour',
        'slug' => 'ecole-dernier-jour',
        'statut' => 'active',
        'date_expiration' => today(),
    ]);

    $user = User::factory()->create([
        'ecole_id' => $ecole->id,
    ]);

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $this->assertAuthenticatedAs($user);

    $response->assertRedirect(route('dashboard'));
});

test('un etablissement sans date expiration reste accessible', function () {
    $ecole = Ecole::create([
        'nom' => 'Ecole Sans Expiration',
        'slug' => 'ecole-sans-expiration',
        'statut' => 'active',
        'date_expiration' => null,
    ]);

    $user = User::factory()->create([
        'ecole_id' => $ecole->id,
    ]);

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $this->assertAuthenticatedAs($user);

    $response->assertRedirect(route('dashboard'));
});

test('un super administrateur SaaS peut se connecter sans etablissement', function () {
    $registrar = app(PermissionRegistrar::class);

    $previousTeam = $registrar->getPermissionsTeamId();

    $registrar->setPermissionsTeamId(0);

    try {
        $role = Role::firstOrCreate([
            'name' => 'Super Administrateur SaaS',
            'guard_name' => 'web',
            'team_id' => null,
        ]);

        $user = User::factory()->create([
            'ecole_id' => null,
        ]);

        $user->assignRole($role);

    } finally {
        $registrar->setPermissionsTeamId($previousTeam);
    }

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $this->assertAuthenticatedAs($user);

    $response->assertRedirect(route('super-admin.dashboard'));
});

test('un utilisateur avec un etablissement supprime ne peut pas se connecter', function () {
    $ecole = Ecole::create([
        'nom' => 'Ecole Supprimee',
        'slug' => 'ecole-supprimee',
        'statut' => 'active',
    ]);

    $user = User::factory()->create([
        'ecole_id' => $ecole->id,
    ]);

    $ecole->delete();

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $this->assertGuest();

    $response->assertRedirect(route('login'))
        ->assertSessionHasErrors('email');
});