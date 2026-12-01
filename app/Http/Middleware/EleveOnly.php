<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EleveOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        abort_unless(
            $user && $user->hasRole('eleve'),
            403,
            'Cet espace est réservé aux élèves.'
        );

        abort_unless(
            $user->eleve()->exists(),
            403,
            'Aucune fiche élève n’est associée à ce compte.'
        );

        return $next($request);
    }
}