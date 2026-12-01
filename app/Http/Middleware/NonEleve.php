<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class NonEleve
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        abort_unless($user, 401, 'Vous devez être connecté.');

        abort_if(
            $user->hasRole('eleve'),
            403,
            'Les élèves ne peuvent pas accéder à cet espace de gestion.'
        );

        return $next($request);
    }
}