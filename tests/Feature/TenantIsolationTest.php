<?php

use App\Models\Classe;
use App\Models\Ecole;
use App\Models\Eleve;
use App\Models\Role;
use App\Models\User;
use App\Models\Livre;
use Spatie\Permission\PermissionRegistrar;
use App\Models\Emprunt;
use App\Models\AnneeScolaire;
use App\Models\Inscription;

beforeEach(function () {
    // Deux établissements indépendants.
    $this->ecoleA = Ecole::create([
        'nom' => 'Ecole Test A',
        'slug' => 'ecole-test-a',
        'statut' => 'active',
    ]);

    $this->ecoleB = Ecole::create([
        'nom' => 'Ecole Test B',
        'slug' => 'ecole-test-b',
        'statut' => 'active',
    ]);

    // Administrateur de chaque établissement.
    $this->adminA = User::factory()->create([
        'name' => 'Admin Ecole A',
        'ecole_id' => $this->ecoleA->id,
    ]);

    $this->adminB = User::factory()->create([
        'name' => 'Admin Ecole B',
        'ecole_id' => $this->ecoleB->id,
    ]);

    $registrar = app(PermissionRegistrar::class);

    $registrar->setPermissionsTeamId($this->ecoleA->id);

    $roleA = Role::firstOrCreate([
        'name' => 'Administrateur',
        'guard_name' => 'web',
        'team_id' => $this->ecoleA->id,
    ]);

    $this->adminA->assignRole($roleA);

    $registrar->setPermissionsTeamId($this->ecoleB->id);

    $roleB = Role::firstOrCreate([
        'name' => 'Administrateur',
        'guard_name' => 'web',
        'team_id' => $this->ecoleB->id,
    ]);

    $this->adminB->assignRole($roleB);

    $registrar->setPermissionsTeamId(null);
});

test('une ecole ne voit que ses propres classes', function () {
    $classeA = Classe::create([
        'nom' => 'Classe Confidentielle A',
        'ecole_id' => $this->ecoleA->id,
    ]);

    Classe::create([
        'nom' => 'Classe Confidentielle B',
        'ecole_id' => $this->ecoleB->id,
    ]);

    $this->actingAs($this->adminA)
        ->get('/classes')
        ->assertOk()
        ->assertSee('Classe Confidentielle A')
        ->assertDontSee('Classe Confidentielle B');
});

test('une ecole ne voit que ses propres eleves', function () {
    $classeA = Classe::create([
        'nom' => 'Classe Eleves A',
        'ecole_id' => $this->ecoleA->id,
    ]);

    $classeB = Classe::create([
        'nom' => 'Classe Eleves B',
        'ecole_id' => $this->ecoleB->id,
    ]);

    Eleve::create([
        'nom' => 'ELEVE CONFIDENTIEL A',
        'prenom' => 'Test',
        'classe_id' => $classeA->id,
        'ecole_id' => $this->ecoleA->id,
    ]);

    Eleve::create([
        'nom' => 'ELEVE CONFIDENTIEL B',
        'prenom' => 'Test',
        'classe_id' => $classeB->id,
        'ecole_id' => $this->ecoleB->id,
    ]);

    $this->actingAs($this->adminA)
        ->get('/eleves')
        ->assertOk()
        ->assertSee('ELEVE CONFIDENTIEL A')
        ->assertDontSee('ELEVE CONFIDENTIEL B');
});

test('une ecole ne peut pas ouvrir la modification d une classe appartenant a une autre ecole', function () {
    $classeB = Classe::create([
        'nom' => 'Classe Privee B',
        'ecole_id' => $this->ecoleB->id,
    ]);

    $this->actingAs($this->adminA)
        ->get("/classes/{$classeB->id}/edit")
        ->assertNotFound();
});

test('une ecole ne peut pas ouvrir la modification d un eleve appartenant a une autre ecole', function () {
    $classeB = Classe::create([
        'nom' => 'Classe Eleve Prive B',
        'ecole_id' => $this->ecoleB->id,
    ]);

    $eleveB = Eleve::create([
        'nom' => 'ELEVE PRIVE B',
        'prenom' => 'Test',
        'classe_id' => $classeB->id,
        'ecole_id' => $this->ecoleB->id,
    ]);

    $this->actingAs($this->adminA)
        ->get("/eleves/{$eleveB->id}/edit")
        ->assertNotFound();
});// Une école ne peut pas consulter un livre d'un autre établissement.
test('une ecole ne peut pas consulter un livre appartenant a une autre ecole', function () {
    $livreB = Livre::create([
        'titre' => 'LIVRE CONFIDENTIEL B',
        'auteur' => 'Auteur Test',
        'quantite_totale' => 5,
        'quantite_disponible' => 5,
        'actif' => true,
        'ecole_id' => $this->ecoleB->id,
    ]);

    $this->actingAs($this->adminA)
        ->get("/livres/{$livreB->id}")
        ->assertNotFound();
});

// Une école ne peut pas modifier un livre d'un autre établissement.
test('une ecole ne peut pas modifier un livre appartenant a une autre ecole', function () {
    $livreB = Livre::create([
        'titre' => 'LIVRE A PROTEGER B',
        'auteur' => 'Auteur Test',
        'quantite_totale' => 5,
        'quantite_disponible' => 5,
        'actif' => true,
        'ecole_id' => $this->ecoleB->id,
    ]);

    $this->actingAs($this->adminA)
        ->get("/livres/{$livreB->id}/edit")
        ->assertNotFound();
});// Une école ne peut pas retourner l'emprunt d'une autre école.
test('une ecole ne peut pas retourner un emprunt appartenant a une autre ecole', function () {
    $classeB = Classe::create([
        'nom' => 'Classe Emprunt B',
        'ecole_id' => $this->ecoleB->id,
    ]);

    $eleveB = Eleve::create([
        'nom' => 'ELEVE EMPRUNT B',
        'prenom' => 'Test',
        'classe_id' => $classeB->id,
        'ecole_id' => $this->ecoleB->id,
    ]);

    $livreB = Livre::create([
        'titre' => 'LIVRE EMPRUNT B',
        'auteur' => 'Auteur Test',
        'quantite_totale' => 5,
        'quantite_disponible' => 4,
        'actif' => true,
        'ecole_id' => $this->ecoleB->id,
    ]);

    $empruntB = Emprunt::create([
        'ecole_id' => $this->ecoleB->id,
        'livre_id' => $livreB->id,
        'eleve_id' => $eleveB->id,
        'user_id' => $this->adminB->id,
        'date_emprunt' => today(),
        'date_retour_prevue' => today()->addDays(7),
        'statut' => 'en_cours',
    ]);

    $this->actingAs($this->adminA)
        ->post("/biblio/emprunt/{$empruntB->id}/retour")
        ->assertNotFound();

    expect($empruntB->fresh()->statut)->toBe('en_cours')
        ->and($livreB->fresh()->quantite_disponible)->toBe(4);
});

// Une école ne voit pas les emprunts d'une autre école.
test('une ecole ne voit pas les emprunts appartenant a une autre ecole', function () {
    $classeB = Classe::create([
        'nom' => 'Classe Liste Emprunt B',
        'ecole_id' => $this->ecoleB->id,
    ]);

    $eleveB = Eleve::create([
        'nom' => 'ELEVE LISTE EMPRUNT B',
        'prenom' => 'Test',
        'classe_id' => $classeB->id,
        'ecole_id' => $this->ecoleB->id,
    ]);

    $livreB = Livre::create([
        'titre' => 'LIVRE LISTE EMPRUNT B',
        'auteur' => 'Auteur Test',
        'quantite_totale' => 5,
        'quantite_disponible' => 4,
        'actif' => true,
        'ecole_id' => $this->ecoleB->id,
    ]);

    Emprunt::create([
        'ecole_id' => $this->ecoleB->id,
        'livre_id' => $livreB->id,
        'eleve_id' => $eleveB->id,
        'user_id' => $this->adminB->id,
        'date_emprunt' => today(),
        'date_retour_prevue' => today()->addDays(7),
        'statut' => 'en_cours',
    ]);

    $this->actingAs($this->adminA)
        ->get('/biblio/emprunt')
        ->assertOk()
        ->assertDontSee('LIVRE LISTE EMPRUNT B')
        ->assertDontSee('ELEVE LISTE EMPRUNT B');
});

test('une ecole ne peut pas consulter une inscription appartenant a une autre ecole', function () {
    $classeB = Classe::create([
        'nom' => 'Classe Inscription B',
        'ecole_id' => $this->ecoleB->id,
    ]);

    $eleveB = Eleve::create([
        'nom' => 'ELEVE INSCRIPTION B',
        'prenom' => 'Test',
        'classe_id' => $classeB->id,
        'ecole_id' => $this->ecoleB->id,
    ]);

    $anneeB = AnneeScolaire::create([
        'nom' => '2026-2027',
        'date_debut' => '2026-09-01',
        'date_fin' => '2027-06-30',
        'active' => true,
        'ecole_id' => $this->ecoleB->id,
    ]);

    $inscriptionB = Inscription::create([
        'eleve_id' => $eleveB->id,
        'classe_id' => $classeB->id,
        'annee_scolaire_id' => $anneeB->id,
        'date_inscription' => today(),
        'type' => 'nouvelle_inscription',
        'statut' => 'validee',
        'frais_inscription' => 0,
        'ecole_id' => $this->ecoleB->id,
    ]);

    $this->actingAs($this->adminA)
        ->get("/inscriptions/{$inscriptionB->id}")
        ->assertNotFound();
});

test('une ecole ne peut pas modifier une inscription appartenant a une autre ecole', function () {
    $classeB = Classe::create([
        'nom' => 'Classe Modification B',
        'ecole_id' => $this->ecoleB->id,
    ]);

    $eleveB = Eleve::create([
        'nom' => 'ELEVE MODIFICATION B',
        'prenom' => 'Test',
        'classe_id' => $classeB->id,
        'ecole_id' => $this->ecoleB->id,
    ]);

    $anneeB = AnneeScolaire::create([
        'nom' => '2027-2028',
        'date_debut' => '2027-09-01',
        'date_fin' => '2028-06-30',
        'active' => true,
        'ecole_id' => $this->ecoleB->id,
    ]);

    $inscriptionB = Inscription::create([
        'eleve_id' => $eleveB->id,
        'classe_id' => $classeB->id,
        'annee_scolaire_id' => $anneeB->id,
        'date_inscription' => today(),
        'type' => 'nouvelle_inscription',
        'statut' => 'validee',
        'frais_inscription' => 0,
        'ecole_id' => $this->ecoleB->id,
    ]);

    $this->actingAs($this->adminA)
        ->get("/inscriptions/{$inscriptionB->id}/edit")
        ->assertNotFound();
});

test('seul le super administrateur SaaS peut acceder au tableau de bord global', function () {
    // Un administrateur d'école ne doit pas accéder au portail SaaS.
    $this->actingAs($this->adminA)
        ->get('/super-admin')
        ->assertForbidden();

    // Créer le rôle réservé à la plateforme.
    $registrar = app(PermissionRegistrar::class);
    $registrar->setPermissionsTeamId(0);

    $role = Role::firstOrCreate([
        'name' => 'Super Administrateur SaaS',
        'guard_name' => 'web',
        'team_id' => 0,
    ]);

    $superAdmin = User::factory()->create([
        'name' => 'Super Admin Test',
        'ecole_id' => null,
    ]);

    $superAdmin->assignRole($role);

    $registrar->setPermissionsTeamId(null);

    $this->actingAs($superAdmin)
        ->get('/super-admin')
        ->assertOk();
});