<?php

namespace App\Http\Controllers;

use App\Models\AchatPiece;
use App\Models\Fournisseur;
use App\Models\Intervention;
use App\Models\Piece;
use Illuminate\Http\Request;

// gestion des pieces : stock, nomenclature, prix d'achat
class PieceController extends Controller
{
    public function index(Request $request)
    {
        $pieces = Piece::withCount(['fournisseurs', 'composants'])
            ->when($request->q, fn ($q, $t) => $q->where(fn ($w) => $w->where('libelle', 'ilike', "%$t%")->orWhere('reference_piece', 'ilike', "%$t%")))
            ->when($request->stock === 'bas', fn ($q) => $q->where('quantite_stock', '<=', Piece::SEUIL_STOCK_BAS))
            ->orderBy('reference_piece')->paginate(15)->withQueryString();

        return view('pieces.index', [
            'pieces'      => $pieces,
            'valeurStock' => (float) Piece::selectRaw('COALESCE(SUM(quantite_stock * prix_unitaire_ht),0) AS v')->value('v'),
        ]);
    }

    public function export()
    {
        $pieces = Piece::withCount('fournisseurs')->orderBy('reference_piece')->get();

        return $this->exporterCsv('stock_pieces', ['Référence', 'Libellé', 'Prix unitaire HT', 'Stock', 'Valeur stock HT', 'Nb fournisseurs', 'Stock bas'],
            $pieces->map(fn ($p) => [
                $p->reference_piece, $p->libelle, number_format($p->prix_unitaire_ht, 2, ',', ''), $p->quantite_stock,
                number_format($p->prix_unitaire_ht * $p->quantite_stock, 2, ',', ''), $p->fournisseurs_count, $p->stockBas() ? 'oui' : 'non',
            ]));
    }

    public function create()
    {
        return view('pieces.form', ['piece' => new Piece(['quantite_stock' => 0])]);
    }

    public function store(Request $request)
    {
        $piece = Piece::create($request->validate([
            'reference_piece'  => ['required', 'string', 'max:50', 'unique:pieces,reference_piece'],
            'libelle'          => ['required', 'string', 'max:150'],
            'prix_unitaire_ht' => ['required', 'numeric', 'min:0'],
            'quantite_stock'   => ['required', 'integer', 'min:0'],
        ]));

        return redirect()->route('pieces.show', $piece)->with('succes', 'Pièce enregistrée.');
    }

    public function show(Piece $piece)
    {
        $piece->load([
            'fournisseurs',
            'composants',
            'composes',
            'achats' => fn ($q) => $q->with('fournisseur')->latest('date_achat'),
            'consommations' => fn ($q) => $q->with('intervention.operateur', 'intervention.maintenance.machine')->latest()->take(10),
        ]);

        return view('pieces.show', [
            'piece'         => $piece,
            'tousFournisseurs' => Fournisseur::orderBy('raison_sociale')->get(),
            'autresPieces'  => Piece::where('reference_piece', '!=', $piece->reference_piece)->orderBy('libelle')->get(),
            'interventions' => Intervention::with(['operateur', 'maintenance.machine'])
                ->whereHas('maintenance', fn ($q) => $q->where('debut', '>=', now()->subDays(30)))
                ->latest()->get(),
        ]);
    }

    public function edit(Piece $piece)
    {
        return view('pieces.form', compact('piece'));
    }

    public function update(Request $request, Piece $piece)
    {
        $piece->update($request->validate([
            'libelle'          => ['required', 'string', 'max:150'],
            'prix_unitaire_ht' => ['required', 'numeric', 'min:0'],
            'quantite_stock'   => ['required', 'integer', 'min:0'],
        ]));

        return redirect()->route('pieces.show', $piece)->with('succes', 'Pièce modifiée.');
    }

    public function destroy(Piece $piece)
    {
        return $this->supprimerSiPossible($piece, [
            'consommations' => 'cette pièce a été consommée lors de maintenances',
            'achats'        => 'cette pièce possède un historique d\'achats',
            'composes'      => 'cette pièce entre dans la composition d\'autres pièces',
        ], 'pieces.index', 'Pièce supprimée.');
    }

    // ajout, retrait ou inventaire
    public function mettreAJourStock(Request $request, Piece $piece)
    {
        $d = $request->validate([
            'operation' => ['required', 'in:ajout,retrait,inventaire'],
            'quantite'  => ['required', 'integer', 'min:0'],
        ]);

        $nouveau = match ($d['operation']) {
            'ajout'      => $piece->quantite_stock + $d['quantite'],
            'retrait'    => $piece->quantite_stock - $d['quantite'],
            'inventaire' => $d['quantite'],
        };

        if ($nouveau < 0) {
            return back()->withErrors(['quantite' => "Retrait impossible : seulement {$piece->quantite_stock} en stock."])->withInput();
        }

        $piece->update(['quantite_stock' => $nouveau]);

        return back()->with('succes', "Stock mis à jour : {$nouveau} unité(s).");
    }

    public function ajouterComposant(Request $request, Piece $piece)
    {
        $d = $request->validate([
            'piece_composant'    => ['required', 'exists:pieces,reference_piece'],
            'quantite_composant' => ['required', 'integer', 'min:1'],
        ]);

        if ($piece->creeraitUnCycle($d['piece_composant'])) {
            return back()->withErrors(['piece_composant' => 'Ajout refusé : cette composition créerait un cycle dans la nomenclature.'])->withInput();
        }
        if ($piece->composants()->whereKey($d['piece_composant'])->exists()) {
            $piece->composants()->updateExistingPivot($d['piece_composant'], ['quantite_composant' => $d['quantite_composant']]);

            return back()->with('info', 'Ce composant était déjà présent : quantité mise à jour.');
        }

        $piece->composants()->attach($d['piece_composant'], ['quantite_composant' => $d['quantite_composant']]);

        return back()->with('succes', 'Composant ajouté à la nomenclature.');
    }

    public function modifierComposant(Request $request, Piece $piece, Piece $composant)
    {
        $d = $request->validate(['quantite_composant' => ['required', 'integer', 'min:1']]);
        $piece->composants()->updateExistingPivot($composant->reference_piece, $d);

        return back()->with('succes', 'Quantité du composant modifiée.');
    }

    public function retirerComposant(Piece $piece, Piece $composant)
    {
        $piece->composants()->detach($composant->reference_piece);

        return back()->with('succes', 'Composant retiré de la nomenclature.');
    }

    public function noterPrix(Request $request, Piece $piece)
    {
        $d = $request->validate([
            'code_fournisseur'    => ['required', 'exists:fournisseurs,code_fournisseur'],
            'date_achat'          => ['required', 'date', 'before_or_equal:today'],
            'prix_achat_unitaire' => ['required', 'numeric', 'min:0'],
        ]);

        AchatPiece::create($d + ['reference_piece' => $piece->reference_piece]);
        $piece->fournisseurs()->syncWithoutDetaching([$d['code_fournisseur']]);

        return back()->with('succes', "Prix d'achat noté.");
    }
}
