<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\PermissionRegistrar;

class BootstrapSuperAdminController extends Controller
{
    private const ROLE_NAME = 'Super Administrateur SaaS';

    private function isAvailable(): bool
    {
        if (! app()->environment('production')) {
            return false;
        }

        if (! config('app.superadmin_bootstrap_token')) {
            return false;
        }

        $role = Role::query()
            ->where('name', self::ROLE_NAME)
            ->where('guard_name', 'web')
            ->whereNull('team_id')
            ->first();

        if (! $role) {
            return true;
        }

        return ! DB::table('model_has_roles')
            ->where('role_id', $role->id)
            ->where('model_type', User::class)
            ->exists();
    }

    public function create()
    {
        abort_unless($this->isAvailable(), 404);

        return view('bootstrap-super-admin');
    }

    public function store(Request $request)
    {
        abort_unless($this->isAvailable(), 404);

        $expectedToken = (string) config('app.superadmin_bootstrap_token');
        $providedToken = (string) $request->input('bootstrap_token');

        if (! hash_equals($expectedToken, $providedToken)) {
            return back()
                ->withErrors(['bootstrap_token' => 'Code de sécurité incorrect.'])
                ->withInput($request->only('name', 'email'));
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:12', 'confirmed'],
        ]);

        if (User::withTrashed()->where('email', $validated['email'])->exists()) {
            return back()
                ->withErrors(['email' => 'Cette adresse email est déjà utilisée.'])
                ->withInput($request->only('name', 'email'));
        }

        $registrar = app(PermissionRegistrar::class);

        $registrar->setPermissionsTeamId(0);

        try {
            DB::transaction(function () use ($validated) {
                $role = Role::query()
                    ->where('name', self::ROLE_NAME)
                    ->where('guard_name', 'web')
                    ->whereNull('team_id')
                    ->first();

                if (! $role) {
                    $role = Role::create([
                        'name' => self::ROLE_NAME,
                        'guard_name' => 'web',
                        'team_id' => null,
                    ]);
                }

                $alreadyAssigned = DB::table('model_has_roles')
                    ->where('role_id', $role->id)
                    ->where('model_type', User::class)
                    ->exists();

                if ($alreadyAssigned) {
                    abort(409, 'Un Super Administrateur SaaS existe déjà.');
                }

                $user = User::create([
                    'name' => $validated['name'],
                    'email' => strtolower(trim($validated['email'])),
                    'password' => Hash::make($validated['password']),
                    'ecole_id' => null,
                    'statut' => true,
                ]);

                $user->assignRole($role);
            });
        } finally {
            $registrar->setPermissionsTeamId(null);
        }

        return redirect()
            ->route('login')
            ->with('status', 'Super Administrateur SaaS créé avec succès. Vous pouvez vous connecter.');
    }
}