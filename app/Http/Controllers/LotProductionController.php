<?php

namespace App\Http\Controllers;

use App\Models\LigneProduction;
use App\Models\LotProduction;
use App\Models\Operateur;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// lots de production (un lot = une ligne + un produit + au moins un operateur)
class LotProductionController extends Controller
{
    public function index(Request $request)
    {
        $lots = LotProduction::with(['ligne', 'produit'])->withCount(['operateurs', 'incidents'])
            ->when($request->ligne, fn ($q, $l) => $q->where('numero_ligne', $l))
            ->latest('date_production')->latest('id_lot')->paginate(15)->withQueryString();

        return view('lots.index', ['lots' => $lots, 'lignes' => LigneProduction::orderBy('numero_ligne')->get()]);
    }

    public function create()
    {
        return view('lots.form', $this->listes() + ['lot' => new LotProduction(['date_production' => now()])]);
    }

    public function store(Request $request)
    {
        $donnees = $this->valider($request);

        $lot = DB::transaction(function () use ($donnees) {
            $lot = LotProduction::create($donnees);
            $lot->operateurs()->sync($donnees['operateurs']);

            return $lot;
        });

        return redirect()->route('lots.show', $lot)->with('succes', 'Lot de production enregistré.');
    }

    public function show(LotProduction $lot)
    {
        $lot->load(['ligne.atelier', 'produit', 'operateurs.equipe', 'incidents.type']);

        return view('lots.show', compact('lot'));
    }

    public function edit(LotProduction $lot)
    {
        $lot->load('operateurs');

        return view('lots.form', $this->listes() + ['lot' => $lot]);
    }

    public function update(Request $request, LotProduction $lot)
    {
        $donnees = $this->valider($request);

        DB::transaction(function () use ($lot, $donnees) {
            $lot->update($donnees);
            $lot->operateurs()->sync($donnees['operateurs']);
        });

        return redirect()->route('lots.show', $lot)->with('succes', 'Lot modifié.');
    }

    public function destroy(LotProduction $lot)
    {
        return $this->supprimerSiPossible($lot, [
            'incidents' => 'des incidents de production concernent ce lot',
        ], 'lots.index', 'Lot supprimé.');
    }

    private function valider(Request $request): array
    {
        return $request->validate([
            'date_production'   => ['required', 'date'],
            'numero_ligne'      => ['required', 'exists:lignes_production,numero_ligne'],
            'reference_produit' => ['required', 'exists:produits,reference_produit'],
            'operateurs'        => ['required', 'array', 'min:1'],
            'operateurs.*'      => ['exists:operateurs,matricule'],
        ], ['operateurs.required' => 'Sélectionnez au moins un opérateur ayant œuvré sur ce lot.']);
    }

    private function listes(): array
    {
        return [
            'lignes'     => LigneProduction::with('atelier')->orderBy('numero_ligne')->get(),
            'produits'   => Produit::orderBy('designation')->get(),
            'operateurs' => Operateur::with('equipe')->orderBy('nom')->get(),
        ];
    }
}
