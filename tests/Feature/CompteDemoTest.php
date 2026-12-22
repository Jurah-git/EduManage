<?php

use App\Models\Ecole;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Spatie\Permission\PermissionRegistrar;

beforeEach(function () {
    config(['app.url' => 'http://localhost']);
    $this->travelTo(\Illuminate\Support\Carbon::parse('2026-12-21 12:00:00'));
});

test('les inscriptions demo sont fermees par defaut', function () {
    $this->post(route('demo.store'), [
        'name'=>'Visiteur','school'=>'Ecole Test','email'=>'demo@example.test','accept'=>1,
    ])->assertForbidden();
    expect(Ecole::whereNotNull('demo_started_at')->count())->toBe(0);
});

test('activation unique apres reception du lien et expiration exacte', function () {
    DB::table('demo_settings')->where('id',1)->update(['enabled'=>true]);
    $link = null;
    Mail::shouldReceive('send')->once()->withArgs(function ($view, $data, $callback) use (&$link) {
        $link = $data['url'];
        return $view === 'demo.mail' && is_callable($callback);
    });
    $this->post(route('demo.store'), [
        'name'=>'Visiteur','school'=>'Ecole Test','email'=>'demo@example.test','accept'=>1,
    ])->assertRedirect(route('demo.request'));
    expect(User::where('email','demo@example.test')->exists())->toBeFalse();
    expect($link)->not->toBeNull();
    $token = basename(parse_url($link, PHP_URL_PATH));
    $this->get(route('demo.confirm',$token))->assertOk();
    $payload = ['password'=>'secret-demo-123','password_confirmation'=>'secret-demo-123'];
    $this->post(route('demo.activate',$token),$payload)->assertRedirect(route('login'));
    $admin = User::where('email','demo@example.test')->firstOrFail();
    $school = $admin->ecole;
    expect($school->isDemo())->toBeTrue()
        ->and($school->demo_expires_at->equalTo(now()->addHours(48)))->toBeTrue()
        ->and($admin->email_verified_at)->not->toBeNull();
    $this->post(route('demo.activate',$token),$payload)->assertStatus(410);

    $registrar = app(PermissionRegistrar::class);
    $old = $registrar->getPermissionsTeamId();
    try {
        $registrar->setPermissionsTeamId($school->id);
        expect($admin->hasRole('Administrateur'))->toBeTrue();
    } finally {
        $registrar->setPermissionsTeamId($old);
        $admin->unsetRelation('roles');
    }

    $this->actingAs($admin)->get(route('super-admin.dashboard'))->assertForbidden();
    $this->get('/users')->assertForbidden();
    $this->travel(47)->hours();
    expect($school->fresh()->abonnementExpire())->toBeFalse();
    $this->travel(1)->hours();
    $this->get('/dashboard')->assertRedirect(route('demo.expired'));
    $this->assertGuest();
});

test('un super admin peut suspendre prolonger et convertir un essai', function () {
    $school = Ecole::create(['nom'=>'Demo administration','slug'=>'demo-administration','statut'=>'active']);
    $school->forceFill(['demo_started_at'=>now(),'demo_expires_at'=>now()->addHours(48)])->save();
    $registrar = app(PermissionRegistrar::class);
    $registrar->setPermissionsTeamId(0);
    $admin = User::factory()->create(['ecole_id'=>null]);
    $role = Role::firstOrCreate(['name'=>'Super Administrateur SaaS','guard_name'=>'web','team_id'=>null]);
    $admin->assignRole($role);
    $registrar->setPermissionsTeamId(null);
    $admin->unsetRelation('roles');
    $this->actingAs($admin)->get(route('super-admin.demo.index'))->assertOk()->assertSee('Demo administration');
    $this->patch(route('super-admin.demo.update',$school->id),['action'=>'suspend'])->assertRedirect();
    expect($school->fresh()->statut)->toBe('suspendue');
    $this->patch(route('super-admin.demo.update',$school->id),['action'=>'extend','hours'=>24])->assertRedirect();
    expect($school->fresh()->demo_expires_at->equalTo(now()->addHours(72)))->toBeTrue();
    $this->patch(route('super-admin.demo.update',$school->id),[
        'action'=>'convert','date_expiration'=>'2027-01-21','confirmation'=>1,
    ])->assertRedirect();
    expect($school->fresh()->isDemo())->toBeFalse();
});

test('un administrateur demo ne peut pas voir une classe externe', function () {
    $trial = Ecole::create(['nom'=>'Demo','slug'=>'demo-isolation','statut'=>'active']);
    $trial->forceFill(['demo_started_at'=>now(),'demo_expires_at'=>now()->addHours(48)])->save();
    $other = Ecole::create(['nom'=>'Ecole réelle','slug'=>'reelle-test','statut'=>'active']);
    $class = \App\Models\Classe::create(['nom'=>'Classe confidentielle','ecole_id'=>$other->id]);
    $admin = User::factory()->create(['ecole_id'=>$trial->id]);
    $registrar = app(PermissionRegistrar::class);
    $registrar->setPermissionsTeamId($trial->id);
    $admin->assignRole(Role::create(['name'=>'Administrateur','guard_name'=>'web','team_id'=>$trial->id]));
    $registrar->setPermissionsTeamId(null);
    $admin->unsetRelation('roles');

    $this->actingAs($admin)->get('/classes')->assertOk()->assertDontSee('Classe confidentielle');
    $this->get('/classes/'.$class->id.'/edit')->assertNotFound();
    $this->put('/classes/'.$class->id,['nom'=>'Modification interdite'])->assertNotFound();
    $this->delete('/classes/'.$class->id)->assertNotFound();
    $this->get(route('super-admin.demo.index'))->assertForbidden();
});
