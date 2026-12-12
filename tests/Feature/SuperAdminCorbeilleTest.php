<?php

use App\Models\Ecole;
use App\Models\User;
use App\Models\Role;
use App\Models\AbonnementSaas;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\PermissionRegistrar;

beforeEach(function () {

    $this->ecole = Ecole::forceCreate([
        'id' => 100,
        'nom' => 'Ecole Test Corbeille',
        'slug' => 'ecole-test-corbeille',
        'statut' => 'active',
    ]);

    $this->autreEcole = Ecole::forceCreate([
        'id' => 200,
        'nom' => 'Ecole a conserver',
        'slug' => 'ecole-a-conserver',
        'statut' => 'active',
    ]);

    expect((int) $this->ecole->id)->toBe(100);
    expect((int) $this->autreEcole->id)->toBe(200);

$registrar = app(PermissionRegistrar::class);

    $registrar->setPermissionsTeamId(0);

    $role = Role::firstOrCreate([
        'name' => 'Super Administrateur SaaS',
        'guard_name' => 'web',
        'team_id' => null,
    ]);

    $this->superAdmin = User::factory()->create([
        'ecole_id' => null,
    ]);

    $this->superAdmin->assignRole($role);

    $registrar->setPermissionsTeamId($this->ecole->id);

    $this->roleAdmin = Role::firstOrCreate([
        'name' => 'Administrateur',
        'guard_name' => 'web',
        'team_id' => $this->ecole->id,
    ]);

    $this->admin = User::factory()->create([
        'id' => 100,
        'ecole_id' => $this->ecole->id,
    ]);

    $this->admin->assignRole($this->roleAdmin);

    $registrar->setPermissionsTeamId($this->autreEcole->id);

    $roleAutre = Role::firstOrCreate([
        'name' => 'Administrateur',
        'guard_name' => 'web',
        'team_id' => $this->autreEcole->id,
    ]);

    $this->autreAdmin = User::factory()->create([
        'id' => 200,
        'ecole_id' => $this->autreEcole->id,
    ]);

    $this->autreAdmin->assignRole($roleAutre);

    $registrar->setPermissionsTeamId(null);

    foreach ([
        $this->superAdmin,
        $this->admin,
        $this->autreAdmin
    ] as $user) {
        $user->unsetRelation('roles');
        $user->unsetRelation('permissions');
    }
});

afterEach(function () {
    app(PermissionRegistrar::class)
        ->setPermissionsTeamId(null);
});

test('le super administrateur peut consulter la corbeille', function () {

    $this->admin->delete();

    $this->actingAs($this->superAdmin)
        ->get(route('super-admin.corbeille.index'))
        ->assertOk()
        ->assertSee($this->admin->name);
});

test('un visiteur ne peut pas consulter la corbeille', function () {

    $this->get(route('super-admin.corbeille.index'))
        ->assertRedirect(route('login'));
});

test('un administrateur ecole ne peut pas consulter la corbeille', function () {

    $this->actingAs($this->admin)
        ->get(route('super-admin.corbeille.index'))
        ->assertForbidden();
});

test('un compte rattache a une ecole ne peut pas acceder au SaaS', function () {

    $this->superAdmin->update([
        'ecole_id' => $this->ecole->id,
    ]);

    $this->actingAs($this->superAdmin)
        ->get(route('super-admin.corbeille.index'))
        ->assertForbidden();
});

test('un compte administrateur supprime peut etre restaure', function () {

    $this->admin->delete();

    $this->actingAs($this->superAdmin)
        ->patch(route(
            'super-admin.corbeille.comptes.restore',
            $this->admin->id
        ))
        ->assertRedirect(route('super-admin.corbeille.index'))
        ->assertSessionHas('success');

    $this->assertNotSoftDeleted('users', [
        'id' => $this->admin->id,
    ]);
});

test('un etablissement supprime peut etre restaure', function () {

    $this->ecole->delete();

    $this->actingAs($this->superAdmin)
        ->patch(route(
            'super-admin.corbeille.ecoles.restore',
            $this->ecole->id
        ))
        ->assertRedirect(route('super-admin.corbeille.index'))
        ->assertSessionHas('success');

    $this->assertNotSoftDeleted('ecoles', [
        'id' => $this->ecole->id,
    ]);
});

test('la restauration du compte exige aussi celle de son ecole', function () {

    $this->admin->delete();
    $this->ecole->delete();

    $this->actingAs($this->superAdmin)
        ->patchJson(route(
            'super-admin.corbeille.comptes.restore',
            $this->admin->id
        ))
        ->assertUnprocessable()
        ->assertJsonValidationErrors('restauration');

    $this->assertSoftDeleted('users', [
        'id' => $this->admin->id,
    ]);

    $this->assertSoftDeleted('ecoles', [
        'id' => $this->ecole->id,
    ]);
});

test('le compte et son ecole peuvent etre restaures ensemble', function () {

    $this->admin->delete();
    $this->ecole->delete();

    $this->actingAs($this->superAdmin)
        ->patch(route(
            'super-admin.corbeille.comptes.restore',
            $this->admin->id
        ), [
            'restaurer_ecole' => true,
        ])
        ->assertRedirect(route('super-admin.corbeille.index'))
        ->assertSessionHas('success');

    $this->assertNotSoftDeleted('users', [
        'id' => $this->admin->id,
    ]);

    $this->assertNotSoftDeleted('ecoles', [
        'id' => $this->ecole->id,
    ]);
});

test('un compte non supprime ne peut pas etre restaure', function () {

    $this->actingAs($this->superAdmin)
        ->patch(route(
            'super-admin.corbeille.comptes.restore',
            $this->admin->id
        ))
        ->assertNotFound();
});

test('un etablissement non supprime ne peut pas etre restaure', function () {

    $this->actingAs($this->superAdmin)
        ->patch(route(
            'super-admin.corbeille.ecoles.restore',
            $this->ecole->id
        ))
        ->assertNotFound();
});

test('la suppression du compte exige une confirmation exacte', function ($confirmation) {

    $this->admin->delete();

    $this->actingAs($this->superAdmin)
        ->deleteJson(route(
            'super-admin.corbeille.comptes.force-delete',
            $this->admin->id
        ), [
            'confirmation' => $confirmation,
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('confirmation');

    $this->assertSoftDeleted('users', [
        'id' => $this->admin->id,
    ]);

})->with(['', 'supprimer', 'OUI', 'DELETE']);

test('la suppression de ecole exige une confirmation exacte', function ($confirmation) {

    $this->ecole->delete();

    $this->actingAs($this->superAdmin)
        ->deleteJson(route(
            'super-admin.corbeille.ecoles.force-delete',
            $this->ecole->id
        ), [
            'confirmation' => $confirmation,
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('confirmation');

    $this->assertSoftDeleted('ecoles', [
        'id' => $this->ecole->id,
    ]);

})->with(['', 'supprimer', 'OUI', 'DELETE']);

test('un compte actif ne peut pas etre supprime definitivement', function () {

    $this->actingAs($this->superAdmin)
        ->deleteJson(route(
            'super-admin.corbeille.comptes.force-delete',
            $this->admin->id
        ), [
            'confirmation' => 'SUPPRIMER',
        ])
        ->assertNotFound();

    $this->assertNotSoftDeleted('users', [
        'id' => $this->admin->id,
    ]);
});

test('une ecole active ne peut pas etre supprimee definitivement', function () {

    $this->actingAs($this->superAdmin)
        ->deleteJson(route(
            'super-admin.corbeille.ecoles.force-delete',
            $this->ecole->id
        ), [
            'confirmation' => 'SUPPRIMER',
        ])
        ->assertNotFound();
});

test('un compte protege ne peut pas etre supprime definitivement', function () {

    $this->admin->update([
        'email' => 'jurah@gmail.com',
    ]);

    $this->admin->delete();

    $this->actingAs($this->superAdmin)
        ->deleteJson(route(
            'super-admin.corbeille.comptes.force-delete',
            $this->admin->id
        ), [
            'confirmation' => 'SUPPRIMER',
        ])
        ->assertForbidden();

    $this->assertSoftDeleted('users', [
        'id' => $this->admin->id,
    ]);
});

test('une ecole contenant un compte protege ne peut pas etre purgee', function () {

    $this->admin->update([
        'email' => 'jurah@gmail.com',
    ]);

    $this->admin->delete();
    $this->ecole->delete();

    $this->actingAs($this->superAdmin)
        ->deleteJson(route(
            'super-admin.corbeille.ecoles.force-delete',
            $this->ecole->id
        ), [
            'confirmation' => 'SUPPRIMER',
        ])
        ->assertForbidden();

    $this->assertSoftDeleted('ecoles', [
        'id' => $this->ecole->id,
    ]);
});

test('etablissement principal est protege', function () {

    $this->actingAs($this->superAdmin)
        ->deleteJson(route(
            'super-admin.corbeille.ecoles.force-delete',
            1
        ), [
            'confirmation' => 'SUPPRIMER',
        ])
        ->assertForbidden();
});

test('un administrateur ecole ne peut pas purger un compte', function () {

    $this->admin->delete();

    $this->actingAs($this->autreAdmin)
        ->deleteJson(route(
            'super-admin.corbeille.comptes.force-delete',
            $this->admin->id
        ), [
            'confirmation' => 'SUPPRIMER',
        ])
        ->assertForbidden();
});

test('un administrateur ecole ne peut pas purger un etablissement', function () {

    $this->ecole->delete();

    $this->actingAs($this->autreAdmin)
        ->deleteJson(route(
            'super-admin.corbeille.ecoles.force-delete',
            $this->ecole->id
        ), [
            'confirmation' => 'SUPPRIMER',
        ])
        ->assertForbidden();
});

test('un compte peut etre purge sans supprimer les autres comptes', function () {

    $this->admin->delete();

    $this->actingAs($this->superAdmin)
        ->delete(route(
            'super-admin.corbeille.comptes.force-delete',
            $this->admin->id
        ), [
            'confirmation' => 'SUPPRIMER',
        ])
        ->assertRedirect(route('super-admin.corbeille.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseMissing('users', [
        'id' => $this->admin->id,
    ]);

    $this->assertDatabaseMissing('model_has_roles', [
        'model_id' => $this->admin->id,
        'model_type' => User::class,
    ]);

    $this->assertDatabaseHas('users', [
        'id' => $this->autreAdmin->id,
    ]);

    $this->assertDatabaseHas('ecoles', [
        'id' => $this->ecole->id,
    ]);
});

test('une ecole peut etre purgee avec ses utilisateurs et abonnements', function () {

    $abonnement = AbonnementSaas::create([
        'ecole_id' => $this->ecole->id,
        'super_admin_id' => $this->superAdmin->id,
        'nouvelle_expiration' => '2027-12-12',
        'duree_mois' => 12,
        'montant' => 500000,
    ]);

    $autreAbonnement = AbonnementSaas::create([
        'ecole_id' => $this->autreEcole->id,
        'super_admin_id' => $this->superAdmin->id,
        'nouvelle_expiration' => '2027-12-12',
        'duree_mois' => 12,
        'montant' => 600000,
    ]);

    $this->admin->delete();
    $this->ecole->delete();

    $this->actingAs($this->superAdmin)
        ->delete(route(
            'super-admin.corbeille.ecoles.force-delete',
            $this->ecole->id
        ), [
            'confirmation' => 'SUPPRIMER',
        ])
        ->assertRedirect(route('super-admin.corbeille.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseMissing('ecoles', [
        'id' => $this->ecole->id,
    ]);

    $this->assertDatabaseMissing('users', [
        'id' => $this->admin->id,
    ]);

    $this->assertDatabaseMissing('abonnements_saas', [
        'id' => $abonnement->id,
    ]);

    $this->assertDatabaseMissing('roles', [
        'team_id' => $this->ecole->id,
    ]);

    $this->assertDatabaseHas('ecoles', [
        'id' => $this->autreEcole->id,
    ]);

    $this->assertDatabaseHas('users', [
        'id' => $this->autreAdmin->id,
    ]);

    $this->assertDatabaseHas('abonnements_saas', [
        'id' => $autreAbonnement->id,
    ]);
});

test('une affectation externe de role bloque la purge', function () {

    DB::table('model_has_roles')->insert([
        'role_id' => $this->roleAdmin->id,
        'model_type' => User::class,
        'model_id' => $this->autreAdmin->id,
        'team_id' => $this->ecole->id,
    ]);

    $this->ecole->delete();

    $this->actingAs($this->superAdmin)
        ->deleteJson(route(
            'super-admin.corbeille.ecoles.force-delete',
            $this->ecole->id
        ), [
            'confirmation' => 'SUPPRIMER',
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('suppression');

    $this->assertSoftDeleted('ecoles', [
        'id' => $this->ecole->id,
    ]);

    $this->assertDatabaseHas('users', [
        'id' => $this->autreAdmin->id,
    ]);

    $this->assertDatabaseHas('model_has_roles', [
        'role_id' => $this->roleAdmin->id,
        'model_id' => $this->autreAdmin->id,
        'team_id' => $this->ecole->id,
    ]);
});