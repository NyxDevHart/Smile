<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // ex : ->middleware('role:OPERATEUR')
        $middleware->alias([
            'role' => \App\Http\Middleware\VerifierRole::class,
        ]);
        $middleware->web(append: [\App\Http\Middleware\EntetesSecurite::class]);
        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo(fn () => route('dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // 419 : la session a expire pendant qu'on remplissait un formulaire
        // on revient sur la page en gardant ce qui a ete saisi (sauf les mots de passe)
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\HttpException $e, \Illuminate\Http\Request $request) {
            if ($e->getStatusCode() !== 419 || $request->expectsJson()) {
                return null;
            }

            return redirect()->back()
                ->withInput($request->except(['password', 'mot_de_passe', 'mot_de_passe_confirmation', 'mot_de_passe_actuel', '_token']))
                ->with('erreur', 'La page avait expiré. Vérifiez les informations et renvoyez le formulaire.');
        });

        // A3 : element introuvable -> retour a la liste avec un message
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\NotFoundHttpException $e, \Illuminate\Http\Request $request) {
            if (! $e->getPrevious() instanceof \Illuminate\Database\Eloquent\ModelNotFoundException || ! $request->user()) {
                return null;
            }
            $nom = (string) $request->route()?->getName();
            $liste = preg_replace('/\.[^.]+$/', '.index', $nom);
            $cible = \Illuminate\Support\Facades\Route::has($liste) ? route($liste) : route('dashboard');

            return redirect($cible)->with('erreur', "Élément introuvable : il n'existe pas ou a été supprimé. La liste a été actualisée.");
        });
    })->create();
