<?php

namespace App\Http\Controllers;

use App\Models\CollaborateurResponsable;
use App\Models\Equipe;
use Illuminate\Http\Request;

class EquipeController extends Controller
{
    public function index()
    {
        $equipes = Equipe::with('responsable')->withCount('operateurs')->orderBy('numero_equipe')->paginate(15);

        return view('equipes.index', compact('equipes'));
    }

    public function create()
    {
        return view('equipes.form', ['equipe' => new Equipe, 'responsables' => CollaborateurResponsable::orderBy('nom')->get()]);
    }

    public function store(Request $request)
    {
        $equipe = Equipe::create($request->validate([
            'numero_equipe'    => ['required', 'integer', 'min:1', 'unique:equipes,numero_equipe'],
            'libelle'          => ['required', 'string', 'max:150'],
            'id_collaborateur' => ['required', 'exists:collaborateurs_responsables,id_collaborateur'],
        ]));

        return redirect()->route('equipes.show', $equipe)->with('succes', 'Équipe ajoutée.');
    }

    public function show(Equipe $equipe)
    {
        $equipe->load(['responsable', 'operateurs' => fn ($q) => $q->orderBy('nom')]);

        return view('equipes.show', compact('equipe'));
    }

    public function edit(Equipe $equipe)
    {
        return view('equipes.form', ['equipe' => $equipe, 'responsables' => CollaborateurResponsable::orderBy('nom')->get()]);
    }

    public function update(Request $request, Equipe $equipe)
    {
        $equipe->update($request->validate([
            'libelle'          => ['required', 'string', 'max:150'],
            'id_collaborateur' => ['required', 'exists:collaborateurs_responsables,id_collaborateur'],
        ]));

        return redirect()->route('equipes.show', $equipe)->with('succes', 'Équipe modifiée.');
    }

    public function destroy(Equipe $equipe)
    {
        return $this->supprimerSiPossible($equipe, [
            'operateurs' => 'cette équipe regroupe encore des opérateurs (réaffectez-les d\'abord)',
        ], 'equipes.index', 'Équipe supprimée.');
    }
}
