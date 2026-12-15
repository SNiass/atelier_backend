<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;



class VerifierRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $fonction = trim(auth()->user()->fonction ?? '');

        if (!in_array($fonction, $roles, true)) {
            abort(403, 'Vous n’avez pas l’autorisation d’accéder à cette page.');
        }

        return $next($request);
    }
}
