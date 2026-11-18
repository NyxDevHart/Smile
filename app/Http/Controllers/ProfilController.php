<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

class ProfilController extends Controller
{
    public function show(Request $request)
    {
        $compte = $request->user()->load(['operateur.equipe', 'collaborateur.ateliers', 'collaborateur.equipes']);

        return view('profil', compact('compte'));
    }

    public function motDePasse(Request $request)
    {
        $data = $request->validate([
            'mot_de_passe_actuel' => ['required', 'current_password'],
            'mot_de_passe'        => ['required', 'confirmed', Password::min(8)->letters()->numbers(), 'different:mot_de_passe_actuel'],
        ]);

        $request->user()->update(['mot_de_passe_hache' => $data['mot_de_passe']]);

        return back()->with('succes', 'Mot de passe modifié.');
    }
}
