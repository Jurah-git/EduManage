<?php

use App\Models\Ecole;
use App\Models\User;
use App\Models\Role;
use App\Models\EleveFrais;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\PermissionRegistrar;

beforeEach(function () {

    $this->ecoles = [];
    $this->admins = [];
    $this->eleves = [];
    $this->tarifs = [];
    $this->frais = [];
    $this->classes = [];
    $this->annees = [];
    $this->types = [];

    $registrar = app(PermissionRegistrar::class);

    foreach ([1, 2] as $n) {

        $ecole = Ecole::create([
            'nom' => "Ecole Finance $n",
            'slug' => "ecole-finance-$n",
            'statut' => 'active',
            'date_expiration' => now()->addYear()->toDateString(),
        ]);

        $this->ecoles[$n] = $ecole;

        $registrar->setPermissionsTeamId($ecole->id);

        $role = Role::firstOrCreate([
            'name' => 'Administrateur',
            'guard_name' => 'web',
            'team_id' => $ecole->id,
        ]);

        $admin = User::factory()->create([
            'ecole_id' => $ecole->id,
            'statut' => true,
        ]);

        $admin->assignRole($role);

        $this->admins[$n] = $admin;

        $classe = DB::table('classes')->insertGetId([
            'nom' => "Classe Finance $n",
            'ecole_id' => $ecole->id,
        ]);

        $this->classes[$n] = $classe;

        $annee = DB::table('annee_scolaires')->insertGetId([
            'nom' => "Annee Finance $n",
            'date_debut' => '2026-09-01',
            'date_fin' => '2027-07-31',
            'active' => true,
            'ecole_id' => $ecole->id,
        ]);

        $this->annees[$n] = $annee;

        $eleve = DB::table('eleves')->insertGetId([
            'nom' => "Eleve $n",
            'prenom' => 'Finance',
            'matricule' => "FIN-TEST-$n",
            'classe_id' => $classe,
            'ecole_id' => $ecole->id,
        ]);

        $this->eleves[$n] = $eleve;

        $type = DB::table('types_frais')->insertGetId([
            'nom' => "Ecolage $n",
            'frequence' => 'mensuelle',
            'actif' => true,
            'ecole_id' => $ecole->id,
        ]);

        $this->types[$n] = $type;

        $tarif = DB::table('tarifs_frais')->insertGetId([
            'type_frais_id' => $type,
            'annee_scolaire_id' => $annee,
            'classe_id' => $classe,
            'montant' => 100000,
            'actif' => true,
            'ecole_id' => $ecole->id,
        ]);

        $this->tarifs[$n] = $tarif;

        $this->frais[$n] = EleveFrais::create([
            'eleve_id' => $eleve,
            'tarif_frais_id' => $tarif,
            'libelle' => 'Ecolage test',
            'cle_periode' => '2026-12',
            'montant_du' => 100000,
            'mois' => 12,
            'annee' => 2026,
            'statut' => 'impaye',
            'ecole_id' => $ecole->id,
        ]);
    }

    $registrar->setPermissionsTeamId(null);

    $this->payload = [
        'cle_idempotence' => (string) \Illuminate\Support\Str::uuid(),
        'eleve_id' => $this->eleves[1],
        'date_paiement' => '2026-12-12',
        'frais' => [
            $this->frais[1]->id => 100000,
        ],
    ];

    $this->nouveauFrais = [
        'eleve_id' => $this->eleves[1],
        'tarif_frais_id' => $this->tarifs[1],
        'libelle' => 'Nouveau frais test',
        'cle_periode' => '2027-01',
        'montant_du' => 100000,
        'statut' => 'impaye',
        'ecole_id' => $this->ecoles[1]->id,
    ];
});

afterEach(function () {
    app(PermissionRegistrar::class)
        ->setPermissionsTeamId(null);
});

test('un frais valide peut etre cree', function () {
    $frais = EleveFrais::create($this->nouveauFrais);

    expect($frais->exists)->toBeTrue();
});

test('un frais sans ecole est refuse', function () {
    $data = $this->nouveauFrais;
    $data['ecole_id'] = null;

    expect(fn () => EleveFrais::create($data))
        ->toThrow(ValidationException::class);
});

test('un eleve externe est refuse', function () {
    $data = $this->nouveauFrais;
    $data['eleve_id'] = $this->eleves[2];

    expect(fn () => EleveFrais::create($data))
        ->toThrow(ValidationException::class);
});

test('un tarif externe est refuse', function () {
    $data = $this->nouveauFrais;
    $data['tarif_frais_id'] = $this->tarifs[2];

    expect(fn () => EleveFrais::create($data))
        ->toThrow(ValidationException::class);
});

test('un type de frais externe est refuse', function () {
    DB::table('tarifs_frais')
        ->where('id', $this->tarifs[1])
        ->update([
            'type_frais_id' => $this->types[2],
        ]);

    expect(fn () => EleveFrais::create($this->nouveauFrais))
        ->toThrow(ValidationException::class);
});

test('un montant negatif est refuse', function () {
    $data = $this->nouveauFrais;
    $data['montant_du'] = -1000;

    expect(fn () => EleveFrais::create($data))
        ->toThrow(ValidationException::class);
});

test('un statut financier invalide est refuse', function () {
    $data = $this->nouveauFrais;
    $data['statut'] = 'invalide';

    expect(fn () => EleveFrais::create($data))
        ->toThrow(ValidationException::class);
});

test('un frais ne peut pas changer d ecole', function () {
    expect(fn () => $this->frais[1]->update([
        'ecole_id' => $this->ecoles[2]->id,
    ]))->toThrow(ValidationException::class);
});

test('un doublon de frais est refuse par SQL', function () {
    $data = $this->nouveauFrais;
    $data['cle_periode'] = '2026-12';

    expect(fn () => EleveFrais::create($data))
        ->toThrow(\Illuminate\Database\QueryException::class);
});

test('un paiement complet genere un recu', function () {

    $this->actingAs($this->admins[1])
        ->post(route('frais.paiements.store'), $this->payload)
        ->assertRedirect()
        ->assertSessionHasNoErrors();

    expect($this->frais[1]->fresh()->statut)->toBe('paye');

    $this->assertDatabaseCount('paiements', 1);
    $this->assertDatabaseCount('details_paiements', 1);
    $this->assertDatabaseCount('recus', 1);

    $this->assertDatabaseHas('paiements', [
        'ecole_id' => $this->ecoles[1]->id,
        'montant_total' => 100000,
        'statut' => 'valide',
    ]);
});

test('un paiement partiel actualise le statut', function () {

    $payload = $this->payload;
    $payload['frais'][$this->frais[1]->id] = 30000;

    $this->actingAs($this->admins[1])
        ->post(route('frais.paiements.store'), $payload)
        ->assertRedirect()
        ->assertSessionHasNoErrors();

    expect($this->frais[1]->fresh()->statut)->toBe('partiel');

    $this->assertDatabaseHas('details_paiements', [
        'eleve_frais_id' => $this->frais[1]->id,
        'montant_paye' => 30000,
    ]);
});

test('un paiement superieur au solde est refuse', function () {

    $payload = $this->payload;
    $payload['frais'][$this->frais[1]->id] = 150000;

    $this->actingAs($this->admins[1])
        ->post(route('frais.paiements.store'), $payload)
        ->assertStatus(422);

    $this->assertDatabaseCount('paiements', 0);
    $this->assertDatabaseCount('recus', 0);

    expect($this->frais[1]->fresh()->statut)->toBe('impaye');
});

test('un paiement negatif est refuse', function () {

    $payload = $this->payload;
    $payload['frais'][$this->frais[1]->id] = -1000;

    $this->actingAs($this->admins[1])
        ->post(route('frais.paiements.store'), $payload)
        ->assertSessionHasErrors();

    $this->assertDatabaseCount('paiements', 0);
});

test('un paiement sur un eleve externe est refuse', function () {

    $payload = $this->payload;
    $payload['eleve_id'] = $this->eleves[2];

    $this->actingAs($this->admins[1])
        ->post(route('frais.paiements.store'), $payload)
        ->assertSessionHasErrors('eleve_id');

    $this->assertDatabaseCount('paiements', 0);
});

test('un paiement sur un frais externe est refuse', function () {

    $payload = $this->payload;
    $payload['frais'] = [
        $this->frais[2]->id => 100000,
    ];

    $this->actingAs($this->admins[1])
        ->post(route('frais.paiements.store'), $payload)
        ->assertStatus(422);

    $this->assertDatabaseCount('paiements', 0);
});

test('un frais annule ne peut pas etre encaisse', function () {

    $this->frais[1]->update(['statut' => 'annule']);

    $this->actingAs($this->admins[1])
        ->post(route('frais.paiements.store'), $this->payload)
        ->assertStatus(422);

    $this->assertDatabaseCount('paiements', 0);
});

test('un paiement annule restaure le solde', function () {

    $this->actingAs($this->admins[1])
        ->post(route('frais.paiements.store'), $this->payload)
        ->assertSessionHasNoErrors();

    $id = DB::table('paiements')->value('id');

    $this->post(route('frais.paiements.annuler', $id), [
        'motif' => 'Annulation pour test',
    ])->assertRedirect()
      ->assertSessionHasNoErrors();

    expect($this->frais[1]->fresh()->statut)->toBe('impaye');

    $this->assertDatabaseHas('paiements', [
        'id' => $id,
        'statut' => 'annule',
    ]);

    $this->assertDatabaseCount('annulations_paiements', 1);
    $this->assertDatabaseCount('recus', 1);
    $this->assertDatabaseCount('details_paiements', 1);
});

test('une double annulation est refusee', function () {

    $this->actingAs($this->admins[1])
        ->post(route('frais.paiements.store'), $this->payload)
        ->assertSessionHasNoErrors();

    $id = DB::table('paiements')->value('id');

    $url = route('frais.paiements.annuler', $id);

    $this->post($url, [
        'motif' => 'Premiere annulation',
    ])->assertRedirect();

    $this->post($url, [
        'motif' => 'Deuxieme annulation',
    ])->assertStatus(422);

    $this->assertDatabaseCount('annulations_paiements', 1);
});

test('un paiement externe ne peut pas etre consulte', function () {

    $this->actingAs($this->admins[1])
        ->post(route('frais.paiements.store'), $this->payload)
        ->assertSessionHasNoErrors();

    $id = DB::table('paiements')->value('id');

    $this->actingAs($this->admins[2])
        ->get(route('frais.paiements.show', $id))
        ->assertNotFound();
});

test('un paiement externe ne peut pas etre annule', function () {

    $this->actingAs($this->admins[1])
        ->post(route('frais.paiements.store'), $this->payload)
        ->assertSessionHasNoErrors();

    $id = DB::table('paiements')->value('id');

    $this->actingAs($this->admins[2])
        ->post(route('frais.paiements.annuler', $id), [
            'motif' => 'Annulation interdite',
        ])->assertNotFound();

    $this->assertDatabaseCount('annulations_paiements', 0);
});

test('un visiteur ne peut pas encaisser', function () {

    $this->post(route('frais.paiements.store'), $this->payload)
        ->assertRedirect(route('login'));

    $this->assertDatabaseCount('paiements', 0);
});

test('deux versements identiques legitimes doivent etre acceptes', function () {

    $payload = $this->payload;
    $payload['frais'][$this->frais[1]->id] = 50000;

    $this->actingAs($this->admins[1])
        ->post(route('frais.paiements.store'), $payload)
        ->assertSessionHasNoErrors();

    $payload['date_paiement'] = '2026-12-13';
    $payload['cle_idempotence'] = (string) \Illuminate\Support\Str::uuid();

    $this->post(route('frais.paiements.store'), $payload)
        ->assertSessionHasNoErrors();

    $this->assertDatabaseCount('paiements', 2);

    expect($this->frais[1]->fresh()->statut)->toBe('paye');
});


test('une meme operation ne genere jamais deux paiements', function () {
    $payload = $this->payload;
    $payload['frais'][$this->frais[1]->id] = 25000;

    $this->actingAs($this->admins[1])
        ->post(route('frais.paiements.store'), $payload)
        ->assertRedirect()
        ->assertSessionHasNoErrors();

    $this->post(route('frais.paiements.store'), $payload)
        ->assertRedirect()
        ->assertSessionHasNoErrors();

    $this->assertDatabaseCount('paiements', 1);
    $this->assertDatabaseCount('details_paiements', 1);
    $this->assertDatabaseCount('recus', 1);

    expect($this->frais[1]->fresh()->statut)->toBe('partiel');
});

test('une cle reutilisee avec un montant different est refusee', function () {
    $payload = $this->payload;
    $payload['frais'][$this->frais[1]->id] = 25000;

    $this->actingAs($this->admins[1])
        ->post(route('frais.paiements.store'), $payload)
        ->assertRedirect()
        ->assertSessionHasNoErrors();

    $payload['frais'][$this->frais[1]->id] = 30000;

    $this->post(route('frais.paiements.store'), $payload)
        ->assertStatus(422);

    $this->assertDatabaseCount('paiements', 1);
});

test('un encaissement sans cle idempotence est refuse', function () {
    $payload = $this->payload;

    unset($payload['cle_idempotence']);

    $this->actingAs($this->admins[1])
        ->post(route('frais.paiements.store'), $payload)
        ->assertSessionHasErrors('cle_idempotence');

    $this->assertDatabaseCount('paiements', 0);
});
