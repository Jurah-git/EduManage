<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ], [
            'email.required' => 'Veuillez saisir votre adresse email.',
            'email.email' => 'Veuillez saisir une adresse email valide.',
            'email.max' => 'Cette adresse email est trop longue.',
        ]);

        $email = trim((string) $request->input('email'));

        $key = 'password-reset-ip:'.hash(
            'sha256',
            (string) $request->ip()
        );

        if (RateLimiter::tooManyAttempts($key, 10)) {
            return back()->withErrors([
                'email' => 'Trop de demandes. Veuillez réessayer dans quelques minutes.',
            ])->withInput($request->only('email'));
        }

        RateLimiter::hit($key, 600);

        try {
            Password::sendResetLink(['email' => $email]);
        } catch (\Throwable $exception) {
            // Ne pas journaliser le message SMTP ou le jeton.
            \Illuminate\Support\Facades\Log::warning(
                'Echec du service de récupération de mot de passe.',
                ['exception_type' => get_class($exception)]
            );
        }

        // Réponse identique pour éviter de révéler les comptes existants.
        return back()->with(
            'status',
            'Si un compte correspond à cette adresse, un lien de récupération vous sera envoyé.'
        );
    }
}