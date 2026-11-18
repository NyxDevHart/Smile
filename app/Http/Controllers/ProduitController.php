<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use Illuminate\Http\Request;

class ProduitController extends Controller
{
    public function index(Request $request)
    {
        $produits = Produit::withCount('lots')
            ->when($request->q, fn ($q, $t) => $q->where('designation', 'ilike', "%$t%")->orWhere('reference_produit', 'ilike', "%$t%"))
            ->orderBy('reference_produit')->paginate(15)->withQueryString();

        return view('produits.index', compact('produits'));
    }

    public function create()
    {
        return view('produits.form', ['produit' => new Produit(['quantite_stock' => 0])]);
    }

    public function store(Request $request)
    {
        $produit = Produit::create($request->validate([
            'reference_produit'   => ['required', 'string', 'max:50', 'unique:produits,reference_produit'],
            'designation'         => ['required', 'string', 'max:150'],
            'prix_vente_unitaire' => ['required', 'numeric', 'min:0'],
            'quantite_stock'      => ['required', 'integer', 'min:0'],
        ]));

        return redirect()->route('produits.show', $produit)->with('succes', 'Produit enregistré.');
    }

    public function show(Produit $produit)
    {
        $produit->load(['lots' => fn ($q) => $q->with('ligne')->withCount('incidents')->latest('date_production')]);

        return view('produits.show', compact('produit'));
    }

    public function edit(Produit $produit)
    {
        return view('produits.form', compact('produit'));
    }

    public function update(Request $request, Produit $produit)
    {
        $produit->update($request->validate([
            'designation'         => ['required', 'string', 'max:150'],
            'prix_vente_unitaire' => ['required', 'numeric', 'min:0'],
            'quantite_stock'      => ['required', 'integer', 'min:0'],
        ]));

        return redirect()->route('produits.show', $produit)->with('succes', 'Produit modifié.');
    }

    public function destroy(Produit $produit)
    {
        return $this->supprimerSiPossible($produit, [
            'lots' => 'ce produit a déjà été fabriqué dans des lots de production',
        ], 'produits.index', 'Produit supprimé.');
    }
}
