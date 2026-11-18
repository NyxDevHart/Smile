<?php

namespace App\Http\Controllers;

use App\Models\CompteUtilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

// cas d'utilisation "S'authentifier"
class AuthController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {
        $identifiants = $request->validate([
            'identifiant' => ['required', 'string'],
            'password'    => ['required', 'string'],
        ]);

        // seul un compte actif peut se connecter
        if (Auth::attempt([...$identifiants, 'actif' => true], $request->boolean('souvenir'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'));
        }

        // A1 : echec. On precise si le compte attend juste la validation
        $compte = CompteUtilisateur::where('identifiant', $identifiants['identifiant'])->first();
        $message = ($compte && ! $compte->actif && Hash::check($identifiants['password'], $compte->getAuthPassword()))
            ? "Votre compte n'est pas encore activé. Contactez l'administrateur."
            : 'Identifiant ou mot de passe incorrect.';

        return back()->withInput($request->only('identifiant'))->withErrors(['identifiant' => $message]);
    }

    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('succes', 'Vous êtes déconnecté.');
    }
}
