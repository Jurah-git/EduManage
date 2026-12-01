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
    $admin = User::factory()->create([
        'id' => 1,
    ]);

    $response = $this
        ->actingAs($admin)
        ->get('/users');

    $response->assertOk();
});