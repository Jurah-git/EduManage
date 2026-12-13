<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class NewPasswordController extends Controller
{
    public function create(Request $request): View
    {
        return view('auth.reset-password', ['request' => $request]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'password' => [
                'required',
                'confirmed',
                Rules\Password::defaults(),
            ],
        ], [
            'token.required' => 'Le lien de récupération est invalide.',
            'email.required' => 'Veuillez saisir votre adresse email.',
            'email.email' => 'Cette adresse email est invalide.',
            'password.required' => 'Veuillez saisir votre nouveau mot de passe.',
            'password.confirmed' => 'Les mots de passe ne correspondent pas.',
            'password.min' => 'Le mot de passe doit contenir au moins :min caractères.',
        ]);

        $key = 'password-reset-submit:'.hash(
            'sha256',
            (string) $request->ip()
        );

        if (RateLimiter::tooManyAttempts($key, 15)) {
            return back()->withErrors([
                'email' => 'Trop de tentatives. Veuillez patienter.',
            ])->withInput($request->only('email'));
        }

        RateLimiter::hit($key, 600);

        $status = Password::reset(
            $request->only(
                'email',
                'password',
                'password_confirmation',
                'token'
            ),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            RateLimiter::clear($key);

            return redirect()->route('login')->with(
                'status',
                'Votre mot de passe a été modifié avec succès. Vous pouvez maintenant vous connecter.'
            );
        }

        return back()->withErrors([
            'email' => 'Ce lien est invalide ou expiré. Veuillez demander un nouveau lien de récupération.',
        ])->withInput($request->only('email'));
    }
}