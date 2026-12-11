<?php

use App\Models\User;

test('guest cannot access user management', function () {
    $response = $this->get('/users');

    $response->assertRedirect(route('login'));
});

test('non administrator cannot access user management', function () {
    // Le premier utilisateur reçoit l'ID 1 : administrateur.
    User::factory()->create();

    // Le deuxième utilisateur est un utilisateur ordinaire.
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->get('/users');

    $response->assertForbidden();
});
test('administrator can access user management', function () {
    setPermissionsTeamId(1);

    // Créer l'établissement nécessaire au test.
    $ecoleId = \Illuminate\Support\Facades\DB::table('ecoles')
        ->insertGetId([
            'nom'        => 'Etablissement Test',
            'slug'       => 'etablissement-test',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

    $role = \App\Models\Role::firstOrCreate([
        'name'       => 'Administrateur',
        'guard_name' => 'web',
        'team_id'    => $ecoleId,
    ]);

    $admin = User::factory()->create([
        'ecole_id' => $ecoleId,
    ]);

    setPermissionsTeamId($ecoleId);
    $admin->assignRole($role);

    $this->actingAs($admin)
        ->get('/users')
        ->assertOk();

    setPermissionsTeamId(null);
});