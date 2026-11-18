<?php

namespace App\Http\Controllers;

use App\Models\CollaborateurResponsable;
use Illuminate\Http\Request;

class CollaborateurController extends Controller
{
    public function index()
    {
        return view('collaborateurs.index', [
            'collaborateurs' => CollaborateurResponsable::withCount(['ateliers', 'equipes'])->with('compte')->orderBy('nom')->get(),
        ]);
    }

    public function store(Request $request)
    {
        CollaborateurResponsable::create($this->valider($request));

        return redirect()->route('collaborateurs.index')->with('succes', 'Responsable ajouté.');
    }

    public function edit(CollaborateurResponsable $collaborateur)
    {
        return view('collaborateurs.edit', compact('collaborateur'));
    }

    public function update(Request $request, CollaborateurResponsable $collaborateur)
    {
        $collaborateur->update($this->valider($request));

        return redirect()->route('collaborateurs.index')->with('succes', 'Responsable modifié.');
    }

    public function destroy(CollaborateurResponsable $collaborateur)
    {
        return $this->supprimerSiPossible($collaborateur, [
            'ateliers' => 'cette personne dirige encore un atelier',
            'equipes'  => 'cette personne encadre encore une équipe',
        ], 'collaborateurs.index', 'Responsable supprimé.');
    }

    private function valider(Request $request): array
    {
        return $request->validate([
            'nom'    => ['required', 'string', 'max:100'],
            'prenom' => ['required', 'string', 'max:100'],
        ]);
    }
}
