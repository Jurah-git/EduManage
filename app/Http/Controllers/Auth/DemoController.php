<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Ecole;
use App\Models\Role;
use App\Models\User;
use App\Services\DemoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\PermissionRegistrar;

class DemoController extends Controller
{
    public function create()
    {
        $settings = DemoService::settings();
        return view('demo.request', compact('settings'));
    }

    public function store(Request $request)
    {
        if (is_string($request->input('email'))) {
            $request->merge(['email' => Str::lower(trim($request->input('email')))]);
        }
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'school' => ['required', 'string', 'max:160'],
            'email' => ['required', 'email:rfc', 'max:191'],
            'phone' => ['nullable', 'string', 'max:30'],
            'accept' => ['required', 'accepted'],
        ]);

        $token = bin2hex(random_bytes(32));
        $hash = hash('sha256', $token);
        $accepted = DB::transaction(function () use ($data, $hash) {
            $settings = DemoService::settings(true);
            abort_unless($settings->enabled, 403, 'Les inscriptions démo sont fermées.');
            $day = now()->toDateString();
            $sent = $settings->request_day === $day ? (int) $settings->sent_today : 0;
            if ($sent >= $settings->daily_limit || DemoService::activeCount() >= $settings->max_active ||
                Ecole::whereNotNull('demo_started_at')->whereNull('demo_converted_at')->count() >= 100) {
                throw ValidationException::withMessages(['email' => 'Capacité temporairement atteinte. Réessayez plus tard.']);
            }

            // Une demande ne peut jamais créer ou remplacer un compte existant.
            if (User::withTrashed()->whereRaw('LOWER(email) = ?', [$data['email']])->exists()) {
                return false;
            }
            $previous = DB::table('demo_requests')->where('email', $data['email'])->first();
            if ($previous && ($previous->activated_at || now()->subMinutes(10)->lt($previous->updated_at))) {
                return false;
            }
            $values = [
                'name' => $data['name'], 'school' => $data['school'],
                'phone' => $data['phone'] ?? null, 'token_hash' => $hash,
                'expires_at' => now()->addHour(), 'updated_at' => now(),
            ];
            if ($previous) {
                DB::table('demo_requests')->where('id', $previous->id)->update($values);
            } else {
                DB::table('demo_requests')->insert($values + ['email' => $data['email'], 'created_at' => now()]);
            }

            DB::table('demo_settings')->where('id', 1)->update([
                'request_day' => $day, 'sent_today' => $sent + 1,
            ]);
            return true;
        }, 3);

        if ($accepted) {
            try {
                $base = rtrim((string) config('app.url'), '/');
                if (!filter_var($base, FILTER_VALIDATE_URL) ||
                    (app()->environment('production') && !str_starts_with($base, 'https://'))) {
                    throw new \RuntimeException('APP_URL doit être une URL HTTPS publique en production.');
                }
                $url = $base.route('demo.confirm', ['token' => $token], false);
                // Utiliser le transport Laravel/Brevo déjà configuré.
                Mail::send('demo.mail', ['url' => $url], function ($message) use ($data) {
                    $message->to($data['email'])->subject('EduManage — Activez votre essai gratuit');
                });
            } catch (\Throwable $e) {
                report($e);
                DB::table('demo_requests')->where('token_hash', $hash)->whereNull('activated_at')
                    ->update(['token_hash' => null, 'expires_at' => now(), 'updated_at' => now()->subMinutes(11)]);
                return back()->withInput()->withErrors(['email' => 'Envoi momentanément indisponible. Réessayez plus tard.']);
            }
        }
        return redirect()->route('demo.request')->with('status',
            'Si cette adresse est éligible, un lien d’activation vous sera envoyé. Consultez aussi les courriers indésirables.');
    }

    private function pending(string $token, bool $lock = false): ?object
    {
        $query = DB::table('demo_requests')->where('token_hash', hash('sha256', $token))
            ->whereNull('activated_at')->where('expires_at', '>', now());
        return ($lock ? $query->lockForUpdate() : $query)->first();
    }

    public function confirm(string $token)
    {
        $settings = DemoService::settings();
        abort_unless($settings->enabled && $this->pending($token), 410, 'Lien expiré ou déjà utilisé.');
        return response()->view('demo.confirm', compact('token', 'settings'))
            ->header('Cache-Control', 'no-store')->header('Referrer-Policy', 'no-referrer');
    }

    public function activate(Request $request, string $token)
    {
        $data = $request->validate(['password' => ['required', 'string', 'min:10', 'max:72', 'confirmed']]);
        $registrar = app(PermissionRegistrar::class);
        $oldTeam = $registrar->getPermissionsTeamId();
        try {
            DB::transaction(function () use ($data, $token, $registrar) {
                $settings = DemoService::settings(true);
                $pending = $this->pending($token, true);
                abort_unless($settings->enabled && $pending, 410, 'Lien expiré ou déjà utilisé.');
                if (DemoService::activeCount() >= $settings->max_active ||
                    Ecole::whereNotNull('demo_started_at')->whereNull('demo_converted_at')->count() >= 100) {
                    throw ValidationException::withMessages(['password' => 'Capacité temporairement atteinte.']);
                }
                abort_if(User::withTrashed()->whereRaw('LOWER(email) = ?', [$pending->email])->exists(), 409,
                    'Cette adresse ne peut plus être utilisée pour cet essai.');

                $start = now();
                $ecole = Ecole::create([
                    'nom' => $pending->school, 'slug' => 'demo-'.Str::uuid(),
                    'email' => $pending->email, 'telephone' => $pending->phone,
                    'statut' => 'active', 'date_expiration' => null,
                ]);
                $ecole->forceFill([
                    'demo_started_at' => $start,
                    'demo_expires_at' => $start->copy()->addHours((int) $settings->hours),
                ])->save();

                $registrar->setPermissionsTeamId($ecole->id);
                $role = Role::create(['name' => 'Administrateur', 'guard_name' => 'web', 'team_id' => $ecole->id]);
                foreach (['Parent', 'eleve'] as $name) {
                    Role::create(['name' => $name, 'guard_name' => 'web', 'team_id' => $ecole->id]);
                }
                $admin = User::create([
                    'name' => $pending->name, 'email' => $pending->email,
                    'password' => $data['password'], 'telephone' => $pending->phone,
                    'ecole_id' => $ecole->id,
                    'statut' => true,
                ] + (
                    \Illuminate\Support\Facades\Schema::hasColumn('users', 'role')
                        ? ['role' => 'administrateur']
                        : []
                ));
                $admin->forceFill(['email_verified_at' => $start])->save();
                $admin->assignRole($role);
                DB::table('demo_requests')->where('id', $pending->id)->update([
                    'token_hash' => null, 'activated_at' => $start, 'updated_at' => $start,
                ]);
            }, 3);
        } finally {
            $registrar->setPermissionsTeamId($oldTeam);
            $registrar->forgetCachedPermissions();
        }

        // Connexion normale après activation, sans ouvrir une session à l'insu du navigateur.
        return redirect()->route('login')->with('status', 'Votre compte démo est prêt. Connectez-vous pour commencer.');
    }
}
