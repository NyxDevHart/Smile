<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// verifie le role de l'utilisateur connecte (l'admin a acces a tout)
class VerifierRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $compte = $request->user();

        if (! $compte || ! $compte->aRole(...$roles)) {
            return redirect()->route('dashboard')
                ->with('erreur', "Accès refusé : votre rôle ne permet pas d'accéder à cette fonctionnalité.");
        }

        return $next($request);
    }
}
