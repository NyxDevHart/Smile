<?php

namespace App\Http\Controllers;

use App\Models\TypeIncident;
use Illuminate\Http\Request;

// types d'incident
class TypeIncidentController extends Controller
{
    public function index()
    {
        return view('types-incident.index', ['types' => TypeIncident::withCount('incidents')->orderBy('code_type')->get()]);
    }

    public function store(Request $request)
    {
        TypeIncident::create($request->validate([
            'code_type' => ['required', 'string', 'max:20', 'alpha_dash', 'unique:types_incident,code_type'],
            'libelle'   => ['required', 'string', 'max:150'],
        ]));

        return redirect()->route('types-incident.index')->with('succes', "Type d'incident ajouté.");
    }

    public function edit(TypeIncident $type)
    {
        return view('types-incident.edit', compact('type'));
    }

    public function update(Request $request, TypeIncident $type)
    {
        $type->update($request->validate(['libelle' => ['required', 'string', 'max:150']]));

        return redirect()->route('types-incident.index')->with('succes', "Type d'incident modifié.");
    }

    public function destroy(TypeIncident $type)
    {
        return $this->supprimerSiPossible($type, [
            'incidents' => 'des incidents sont enregistrés avec ce type',
        ], 'types-incident.index', "Type d'incident supprimé.");
    }
}
