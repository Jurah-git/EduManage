<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ParentOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            abort(403, 'Vous devez etre connecte.');
        }

        if (! $user->parentEleve) {
            abort(403, 'Acces reserve aux comptes parents.');
        }

        return $next($request);
    }
}