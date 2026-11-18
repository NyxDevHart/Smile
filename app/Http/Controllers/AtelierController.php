<?php

namespace App\Http\Controllers;

use App\Models\Atelier;
use App\Models\CollaborateurResponsable;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AtelierController extends Controller
{
    public function index(Request $request)
    {
        $ateliers = Atelier::with('responsable')->withCount('lignes')
            ->when($request->q, fn ($q, $t) => $q->where('libelle', 'ilike', "%$t%")->orWhereRaw('CAST(numero_atelier AS TEXT) LIKE ?', ["%$t%"]))
            ->orderBy('numero_atelier')->paginate(15)->withQueryString();

        return view('ateliers.index', compact('ateliers'));
    }

    public function create()
    {
        return view('ateliers.form', ['atelier' => new Atelier, 'responsables' => CollaborateurResponsable::orderBy('nom')->get()]);
    }

    public function store(Request $request)
    {
        $donnees = $request->validate([
            'numero_atelier'   => ['required', 'integer', 'min:1', 'unique:ateliers,numero_atelier'],
            'libelle'          => ['required', 'string', 'max:150'],
            'id_collaborateur' => ['required', 'exists:collaborateurs_responsables,id_collaborateur'],
        ]);
        $atelier = Atelier::create($donnees);

        return redirect()->route('ateliers.show', $atelier)->with('succes', 'Atelier créé.');
    }

    public function show(Atelier $atelier)
    {
        $atelier->load(['responsable', 'lignes.machines']);

        return view('ateliers.show', compact('atelier'));
    }

    public function edit(Atelier $atelier)
    {
        return view('ateliers.form', ['atelier' => $atelier, 'responsables' => CollaborateurResponsable::orderBy('nom')->get()]);
    }

    public function update(Request $request, Atelier $atelier)
    {
        $atelier->update($request->validate([
            'libelle'          => ['required', 'string', 'max:150'],
            'id_collaborateur' => ['required', 'exists:collaborateurs_responsables,id_collaborateur'],
        ]));

        return redirect()->route('ateliers.show', $atelier)->with('succes', 'Atelier modifié.');
    }

    public function destroy(Atelier $atelier)
    {
        return $this->supprimerSiPossible($atelier, [
            'lignes' => 'cet atelier comporte encore des lignes de fabrication (supprimez-les ou déplacez-les d\'abord)',
        ], 'ateliers.index', 'Atelier supprimé.');
    }
}
