<?php

use App\Models\AbonnementSaas;
use App\Models\Ecole;
use App\Models\Role;
use App\Models\User;
use Spatie\Permission\PermissionRegistrar;

beforeEach(function () {

    $this->travelTo(
        \Illuminate\Support\Carbon::parse('2026-12-12 10:00:00')
    );

    $this->ecole = Ecole::create([
        'nom' => 'Ecole Test Abonnement',
        'slug' => 'ecole-test-abonnement',
        'statut' => 'active',
        'date_expiration' => '2027-01-12',
    ]);

    $this->autreEcole = Ecole::create([
        'nom' => 'Autre Ecole Test',
        'slug' => 'autre-ecole-test',
        'statut' => 'active',
        'date_expiration' => '2027-06-12',
    ]);

    $registrar = app(PermissionRegistrar::class);
    $ancienneEquipe = $registrar->getPermissionsTeamId();

    try {

        $registrar->setPermissionsTeamId(0);

        $roleSuperAdmin = Role::firstOrCreate([
            'name' => 'Super Administrateur SaaS',
            'guard_name' => 'web',
            'team_id' => null,
        ]);

        $this->superAdmin = User::factory()->create([
            'ecole_id' => null,
        ]);

        $this->superAdmin->assignRole($roleSuperAdmin);

        $registrar->setPermissionsTeamId($this->ecole->id);

        $roleAdmin = Role::firstOrCreate([
            'name' => 'Administrateur',
            'guard_name' => 'web',
            'team_id' => $this->ecole->id,
        ]);

        $this->adminEcole = User::factory()->create([
            'ecole_id' => $this->ecole->id,
        ]);

        $this->adminEcole->assignRole($roleAdmin);

    } finally {

        $registrar->setPermissionsTeamId($ancienneEquipe);
    }

    $this->superAdmin->unsetRelation('roles');
    $this->superAdmin->unsetRelation('permissions');

    $this->adminEcole->unsetRelation('roles');
    $this->adminEcole->unsetRelation('permissions');

    $this->payload = [
        'confirmation' => '1',
        'duree_mois' => 1,
        'expiration_attendue' => '2027-01-12',
        'montant' => 50000,
        'mode_paiement' => 'MVola',
        'reference_paiement' => 'TEST-001',
        'observation' => 'Renouvellement de test',
    ];
});

afterEach(function () {
    $this->travelBack();

    app(PermissionRegistrar::class)
        ->setPermissionsTeamId(null);
});

test('le super administrateur peut consulter les abonnements', function () {

    $this->actingAs($this->superAdmin)
        ->get(route('super-admin.abonnements.index'))
        ->assertOk()
        ->assertSee($this->ecole->nom);
});

test('toutes les durees de renouvellement sont autorisees', function (int $mois) {

    $payload = array_merge($this->payload, [
        'duree_mois' => $mois,
    ]);

    $dateAttendue = \Illuminate\Support\Carbon::parse('2027-01-12')
        ->addMonthsNoOverflow($mois)
        ->toDateString();

    $this->actingAs($this->superAdmin)
        ->post(route('super-admin.abonnements.renouveler', $this->ecole->id), $payload)
        ->assertRedirect(route('super-admin.abonnements.index'))
        ->assertSessionHas('success');

    expect($this->ecole->fresh()->date_expiration->toDateString())
        ->toBe($dateAttendue);

    $abonnement = AbonnementSaas::where('ecole_id', $this->ecole->id)
        ->sole();

    expect($abonnement->duree_mois)->toBe($mois)
        ->and($abonnement->nouvelle_expiration->toDateString())
        ->toBe($dateAttendue);

})->with(range(1, 12));

test('un abonnement expire repart de la date actuelle', function () {

    $this->ecole->update([
        'date_expiration' => '2026-11-12',
    ]);

    $payload = array_merge($this->payload, [
        'expiration_attendue' => '2026-11-12',
        'duree_mois' => 3,
    ]);

    $this->actingAs($this->superAdmin)
        ->post(route('super-admin.abonnements.renouveler', $this->ecole->id), $payload)
        ->assertRedirect(route('super-admin.abonnements.index'));

    expect($this->ecole->fresh()->date_expiration->toDateString())
        ->toBe('2027-03-12');
});

test('un abonnement sans expiration peut etre initialise', function () {

    $this->ecole->update([
        'date_expiration' => null,
    ]);

    $payload = array_merge($this->payload, [
        'expiration_attendue' => null,
        'duree_mois' => 6,
    ]);

    $this->actingAs($this->superAdmin)
        ->post(route('super-admin.abonnements.renouveler', $this->ecole->id), $payload)
        ->assertRedirect(route('super-admin.abonnements.index'));

    expect($this->ecole->fresh()->date_expiration->toDateString())
        ->toBe('2027-06-12');

    expect(AbonnementSaas::where('ecole_id', $this->ecole->id)->sole()->ancienne_expiration)
        ->toBeNull();
});

test('le renouvellement respecte la fin du mois', function () {

    $this->ecole->update([
        'date_expiration' => '2027-01-31',
    ]);

    $payload = array_merge($this->payload, [
        'expiration_attendue' => '2027-01-31',
    ]);

    $this->actingAs($this->superAdmin)
        ->post(route('super-admin.abonnements.renouveler', $this->ecole->id), $payload)
        ->assertRedirect(route('super-admin.abonnements.index'));

    expect($this->ecole->fresh()->date_expiration->toDateString())
        ->toBe('2027-02-28');
});

test('le renouvellement respecte les annees bissextiles', function () {

    $this->ecole->update([
        'date_expiration' => '2028-01-31',
    ]);

    $payload = array_merge($this->payload, [
        'expiration_attendue' => '2028-01-31',
    ]);

    $this->actingAs($this->superAdmin)
        ->post(route('super-admin.abonnements.renouveler', $this->ecole->id), $payload)
        ->assertRedirect(route('super-admin.abonnements.index'));

    expect($this->ecole->fresh()->date_expiration->toDateString())
        ->toBe('2028-02-29');
});

test('les durees invalides sont refusees', function ($duree) {

    $payload = array_merge($this->payload, [
        'duree_mois' => $duree,
    ]);

    $this->actingAs($this->superAdmin)
        ->postJson(route('super-admin.abonnements.renouveler', $this->ecole->id), $payload)
        ->assertUnprocessable()
        ->assertJsonValidationErrors('duree_mois');

    $this->assertDatabaseCount('abonnements_saas', 0);

    expect($this->ecole->fresh()->date_expiration->toDateString())
        ->toBe('2027-01-12');

})->with([0, -1, 13, 100, 1.5, 'abc', null]);

test('la confirmation du renouvellement est obligatoire', function () {

    $payload = $this->payload;

    unset($payload['confirmation']);

    $this->actingAs($this->superAdmin)
        ->postJson(route('super-admin.abonnements.renouveler', $this->ecole->id), $payload)
        ->assertUnprocessable()
        ->assertJsonValidationErrors('confirmation');

    $this->assertDatabaseCount('abonnements_saas', 0);
});

test('un montant negatif est refuse', function () {

    $payload = array_merge($this->payload, [
        'montant' => -50000,
    ]);

    $this->actingAs($this->superAdmin)
        ->postJson(route('super-admin.abonnements.renouveler', $this->ecole->id), $payload)
        ->assertUnprocessable()
        ->assertJsonValidationErrors('montant');

    $this->assertDatabaseCount('abonnements_saas', 0);
});

test('les informations du paiement sont enregistrees', function () {

    $this->actingAs($this->superAdmin)
        ->post(route('super-admin.abonnements.renouveler', $this->ecole->id), $this->payload)
        ->assertRedirect(route('super-admin.abonnements.index'));

    $abonnement = AbonnementSaas::where('ecole_id', $this->ecole->id)
        ->sole();

    expect($abonnement->montant)->toBe('50000.00')
        ->and($abonnement->mode_paiement)->toBe('MVola')
        ->and($abonnement->reference_paiement)->toBe('TEST-001')
        ->and($abonnement->observation)->toBe('Renouvellement de test')
        ->and((int) $abonnement->super_admin_id)->toBe((int) $this->superAdmin->id)
        ->and($abonnement->ancienne_expiration->toDateString())->toBe('2027-01-12')
        ->and($abonnement->nouvelle_expiration->toDateString())->toBe('2027-02-12');
});

test('une double soumission du renouvellement est refusee', function () {

    $url = route('super-admin.abonnements.renouveler', $this->ecole->id);

    $this->actingAs($this->superAdmin)
        ->post($url, $this->payload)
        ->assertRedirect(route('super-admin.abonnements.index'));

    $this->postJson($url, $this->payload)
        ->assertUnprocessable()
        ->assertJsonValidationErrors('renouvellement');

    $this->assertDatabaseCount('abonnements_saas', 1);

    expect($this->ecole->fresh()->date_expiration->toDateString())
        ->toBe('2027-02-12');
});

test('le renouvellement ne modifie pas les autres etablissements', function () {

    $this->actingAs($this->superAdmin)
        ->post(route('super-admin.abonnements.renouveler', $this->ecole->id), $this->payload)
        ->assertRedirect(route('super-admin.abonnements.index'));

    expect($this->autreEcole->fresh()->date_expiration->toDateString())
        ->toBe('2027-06-12');

    expect($this->autreEcole->abonnements()->count())
        ->toBe(0);
});

test('un etablissement suspendu reste suspendu apres renouvellement', function () {

    $this->ecole->update([
        'statut' => 'suspendue',
    ]);

    $this->actingAs($this->superAdmin)
        ->post(route('super-admin.abonnements.renouveler', $this->ecole->id), $this->payload)
        ->assertRedirect(route('super-admin.abonnements.index'));

    expect($this->ecole->fresh()->statut)
        ->toBe('suspendue');

    expect($this->ecole->fresh()->date_expiration->toDateString())
        ->toBe('2027-02-12');
});

test('un administrateur ecole ne peut pas renouveler un abonnement', function () {

    $this->actingAs($this->adminEcole)
        ->post(route('super-admin.abonnements.renouveler', $this->ecole->id), $this->payload)
        ->assertForbidden();

    $this->assertDatabaseCount('abonnements_saas', 0);
});

test('un administrateur ecole ne peut pas consulter les abonnements', function () {

    $this->actingAs($this->adminEcole)
        ->get(route('super-admin.abonnements.index'))
        ->assertForbidden();
});

test('un administrateur ecole ne peut pas consulter un historique SaaS', function () {

    $this->actingAs($this->adminEcole)
        ->get(route('super-admin.abonnements.historique', $this->ecole->id))
        ->assertForbidden();
});

test('un visiteur ne peut pas renouveler un abonnement', function () {

    $this->post(
        route('super-admin.abonnements.renouveler', $this->ecole->id),
        $this->payload
    )->assertRedirect(route('login'));

    $this->assertDatabaseCount('abonnements_saas', 0);
});

test('le super administrateur peut consulter historique du renouvellement', function () {

    $this->actingAs($this->superAdmin)
        ->post(route('super-admin.abonnements.renouveler', $this->ecole->id), $this->payload)
        ->assertRedirect(route('super-admin.abonnements.index'));

    $this->get(route('super-admin.abonnements.historique', $this->ecole->id))
        ->assertOk()
        ->assertSee($this->ecole->nom)
        ->assertSee('TEST-001');
});

test('un etablissement supprime ne peut pas etre renouvele', function () {

    $this->ecole->delete();

    $this->actingAs($this->superAdmin)
        ->post(route('super-admin.abonnements.renouveler', $this->ecole->id), $this->payload)
        ->assertNotFound();

    $this->assertDatabaseCount('abonnements_saas', 0);
});

test('une session ouverte est bloquee apres expiration', function () {

    $this->ecole->update([
        'date_expiration' => today(),
    ]);

    $this->actingAs($this->adminEcole)
        ->get(route('dashboard'))
        ->assertOk();

    $this->travel(1)->days();

    $this->adminEcole->unsetRelation('ecole');

    $this->get(route('dashboard'))
        ->assertRedirect(route('abonnement.expire'));

    $this->assertGuest();
});

test('un utilisateur retrouve son acces apres renouvellement', function () {

    $this->ecole->update([
        'date_expiration' => '2026-12-11',
    ]);

    $this->post('/login', [
        'email' => $this->adminEcole->email,
        'password' => 'password',
    ])->assertRedirect(route('abonnement.expire'));

    $this->assertGuest();

    $payload = array_merge($this->payload, [
        'expiration_attendue' => '2026-12-11',
    ]);

    $this->actingAs($this->superAdmin)
        ->post(route('super-admin.abonnements.renouveler', $this->ecole->id), $payload)
        ->assertRedirect(route('super-admin.abonnements.index'));

    $this->post('/logout');

    $this->assertGuest();

    $this->post('/login', [
        'email' => $this->adminEcole->email,
        'password' => 'password',
    ])->assertRedirect(route('dashboard'));

    $this->assertAuthenticatedAs($this->adminEcole);
});