<?php

namespace App\Http\Controllers;

use App\Models\Atelier;
use App\Models\LigneProduction;
use Illuminate\Http\Request;

class LigneProductionController extends Controller
{
    public function index(Request $request)
    {
        $lignes = LigneProduction::with('atelier')->withCount(['machines', 'lots'])
            ->when($request->atelier, fn ($q, $a) => $q->where('numero_atelier', $a))
            ->orderBy('numero_ligne')->paginate(15)->withQueryString();

        return view('lignes.index', ['lignes' => $lignes, 'ateliers' => Atelier::orderBy('numero_atelier')->get()]);
    }

    public function create(Request $request)
    {
        $ligne = new LigneProduction(['numero_atelier' => $request->atelier]);

        return view('lignes.form', ['ligne' => $ligne, 'ateliers' => Atelier::orderBy('numero_atelier')->get()]);
    }

    public function store(Request $request)
    {
        $ligne = LigneProduction::create($request->validate([
            'numero_ligne'              => ['required', 'integer', 'min:1', 'unique:lignes_production,numero_ligne'],
            'nb_operateurs_necessaires' => ['required', 'integer', 'min:1'],
            'numero_atelier'            => ['required', 'exists:ateliers,numero_atelier'],
        ]));

        return redirect()->route('lignes.show', $ligne)->with('succes', 'Ligne ajoutée à l\'atelier '.$ligne->numero_atelier.'.');
    }

    public function show(LigneProduction $ligne)
    {
        $ligne->load(['atelier.responsable', 'machines', 'lots' => fn ($q) => $q->with('produit')->latest('date_production')->take(10)]);

        return view('lignes.show', compact('ligne'));
    }

    public function edit(LigneProduction $ligne)
    {
        return view('lignes.form', ['ligne' => $ligne, 'ateliers' => Atelier::orderBy('numero_atelier')->get()]);
    }

    public function update(Request $request, LigneProduction $ligne)
    {
        $ligne->update($request->validate([
            'nb_operateurs_necessaires' => ['required', 'integer', 'min:1'],
            'numero_atelier'            => ['required', 'exists:ateliers,numero_atelier'],
        ]));

        return redirect()->route('lignes.show', $ligne)->with('succes', 'Ligne modifiée.');
    }

    public function destroy(LigneProduction $ligne)
    {
        return $this->supprimerSiPossible($ligne, [
            'machines' => 'des machines sont encore affectées à cette ligne',
            'lots'     => 'des lots de production ont été fabriqués sur cette ligne (historique à conserver)',
        ], 'lignes.index', 'Ligne supprimée.');
    }
}
