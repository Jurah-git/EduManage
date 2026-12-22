<?php

use App\Models\Ecole;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\PermissionRegistrar;

beforeEach(function () {
    $this->travelTo(\Illuminate\Support\Carbon::parse('2026-12-21 12:00:00','Indian/Antananarivo'));
    $this->schools = [];
    $this->admins = [];
    $this->sheets = [];
    $this->lines = [];
    $registrar = app(PermissionRegistrar::class);
    foreach ([100,200] as $id) {
        $school = Ecole::forceCreate(['id'=>$id,'nom'=>'Ecole test '.$id,'slug'=>'presence-test-'.$id,'statut'=>'active']);
        $registrar->setPermissionsTeamId($id);
        $role = Role::firstOrCreate(['name'=>'Administrateur','guard_name'=>'web','team_id'=>$id]);
        $admin = User::factory()->create(['id'=>$id,'ecole_id'=>$id]);
        $admin->assignRole($role);
        $admin->unsetRelation('roles')->unsetRelation('permissions');
        $sheet = DB::table('presence_seances')->insertGetId([
            'ecole_id'=>$id,'classe_id'=>$id,'annee_scolaire_id'=>$id,'date_cours'=>'2026-12-21',
            'heure_debut'=>'08:00:00','heure_fin'=>'09:00:00','classe_nom'=>'Classe test',
            'annee_nom'=>'2026-2027','matiere_nom'=>'Maths','enseignant_nom'=>'Enseignant test',
            'created_by'=>$id,'created_at'=>now(),'updated_at'=>now(),
        ]);
        $line = DB::table('presence_lignes')->insertGetId([
            'ecole_id'=>$id,'seance_id'=>$sheet,'eleve_id'=>$id,'nom'=>'Eleve '.$id,'prenom'=>'Test',
            'ordre'=>1,'created_at'=>now(),'updated_at'=>now(),
        ]);
        $this->schools[$id] = $school;
        $this->admins[$id] = $admin;
        $this->sheets[$id] = $sheet;
        $this->lines[$id] = $line;
    }
    $registrar->setPermissionsTeamId(null);
});

afterEach(function () {
    app(PermissionRegistrar::class)->setPermissionsTeamId(null);
    $this->travelBack();
});

test('la fiche papier est vierge et ne montre que les eleves de son etablissement', function () {
    $this->actingAs($this->admins[100])
        ->get(route('presences.imprimer',$this->sheets[100]))
        ->assertOk()->assertSee('Eleve 100')->assertDontSee('Eleve 200')->assertSee('class="case"',false);
    $this->assertDatabaseHas('presence_lignes',['id'=>$this->lines[100],'statut'=>null]);
    $this->get(route('presences.imprimer',$this->sheets[200]))->assertNotFound();
    $this->get(route('presences.show',$this->sheets[200]))->assertNotFound();
    $this->get(route('presences.saisie',$this->sheets[200]))->assertNotFound();
    $this->patch(route('presences.annuler',$this->sheets[200]))->assertNotFound();
});

test('la saisie avant la fin du cours est bloquee', function () {
    DB::table('presence_seances')->where('id',$this->sheets[100])->update(['heure_fin'=>'13:00:00']);
    $this->actingAs($this->admins[100])->get(route('presences.saisie',$this->sheets[100]))->assertStatus(409);
    $this->post(route('presences.enregistrer',$this->sheets[100]),[
        'version'=>1,'statuts'=>[$this->lines[100]=>'present'],
    ])->assertStatus(409);
    $this->assertDatabaseHas('presence_lignes',['id'=>$this->lines[100],'statut'=>null]);
});

test('la saisie rejette les lignes et seances etrangeres', function () {
    $this->actingAs($this->admins[100])->post(route('presences.enregistrer',$this->sheets[100]),[
        'version'=>1,'statuts'=>[$this->lines[200]=>'absent'],
    ])->assertSessionHasErrors('statuts');
    $this->post(route('presences.enregistrer',$this->sheets[200]),[
        'version'=>1,'statuts'=>[$this->lines[200]=>'present'],
    ])->assertNotFound();
    $this->assertDatabaseHas('presence_lignes',['id'=>$this->lines[200],'statut'=>null]);
});

test('une fiche peut etre enregistree corrigee et annulee sans perdre son historique', function () {
    $this->actingAs($this->admins[100])->get(route('presences.saisie',$this->sheets[100]))->assertOk();
    $this->post(route('presences.enregistrer',$this->sheets[100]),[
        'version'=>1,'statuts'=>[$this->lines[100]=>'absent'],
        'justifications'=>[$this->lines[100]=>'Motif test'],
    ])->assertRedirect(route('presences.index'));
    $this->assertDatabaseHas('presence_seances',['id'=>$this->sheets[100],'statut'=>'validee','version'=>2]);
    $this->assertDatabaseHas('presence_lignes',['id'=>$this->lines[100],'statut'=>'absent','justification'=>'Motif test']);
    $this->get(route('presences.rapports'))->assertOk()->assertSee('Eleve 100')->assertDontSee('Eleve 200');
    $this->post(route('presences.enregistrer',$this->sheets[100]),[
        'version'=>1,'statuts'=>[$this->lines[100]=>'present'],
    ])->assertSessionHasErrors('version');
    $this->post(route('presences.enregistrer',$this->sheets[100]),[
        'version'=>2,'statuts'=>[$this->lines[100]=>'present'],
    ])->assertRedirect(route('presences.index'));
    $this->assertDatabaseHas('presence_lignes',['id'=>$this->lines[100],'statut'=>'present','justification'=>null]);
    $this->patch(route('presences.annuler',$this->sheets[100]))->assertRedirect();
    $this->get(route('presences.rapports'))->assertOk()->assertDontSee('Eleve 100');
    $this->assertDatabaseHas('presence_lignes',['id'=>$this->lines[100],'statut'=>'present']);
});

test('un personnel sans permission ne peut pas consulter ni enregistrer les fiches', function () {
    $user = User::factory()->create(['ecole_id'=>100]);
    $this->actingAs($user)->get(route('presences.index'))->assertForbidden();
    $this->get(route('presences.imprimer',$this->sheets[100]))->assertForbidden();
    $this->post(route('presences.enregistrer',$this->sheets[100]),[
        'version'=>1,'statuts'=>[$this->lines[100]=>'present'],
    ])->assertForbidden();
});
