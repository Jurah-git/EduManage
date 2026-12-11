<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        abort_unless(
            $user && $user->ecole_id && $user->hasRole('Administrateur'),
            403,
            'Accès réservé à l’administrateur de cet établissement.'
        );

        return $next($request);
    }
}
