<?php

namespace App\Http\Controllers;

use App\Models\AchatPiece;
use App\Models\Fournisseur;
use App\Models\Piece;
use Illuminate\Http\Request;

class FournisseurController extends Controller
{
    public function index(Request $request)
    {
        $fournisseurs = Fournisseur::withCount(['pieces', 'achats'])
            ->when($request->q, fn ($q, $t) => $q->where(fn ($w) => $w->where('raison_sociale', 'ilike', "%$t%")->orWhere('code_fournisseur', 'ilike', "%$t%")))
            ->orderBy('raison_sociale')->paginate(15)->withQueryString();

        return view('fournisseurs.index', compact('fournisseurs'));
    }

    public function create()
    {
        return view('fournisseurs.form', ['fournisseur' => new Fournisseur]);
    }

    public function store(Request $request)
    {
        $fournisseur = Fournisseur::create($request->validate([
            'code_fournisseur' => ['required', 'string', 'max:30', 'unique:fournisseurs,code_fournisseur'],
            'raison_sociale'   => ['required', 'string', 'max:150'],
            'adresse'          => ['required', 'string', 'max:255'],
            'telephone'        => ['required', 'string', 'max:30', 'regex:/^[0-9 +().-]{6,30}$/'],
        ]));

        return redirect()->route('fournisseurs.show', $fournisseur)->with('succes', 'Fournisseur ajouté.');
    }

    public function show(Fournisseur $fournisseur)
    {
        $fournisseur->load(['pieces', 'achats' => fn ($q) => $q->with('piece')->latest('date_achat')]);

        return view('fournisseurs.show', [
            'fournisseur' => $fournisseur,
            'piecesDispo' => Piece::whereNotIn('reference_piece', $fournisseur->pieces->pluck('reference_piece'))->orderBy('libelle')->get(),
        ]);
    }

    public function edit(Fournisseur $fournisseur)
    {
        return view('fournisseurs.form', compact('fournisseur'));
    }

    public function update(Request $request, Fournisseur $fournisseur)
    {
        $fournisseur->update($request->validate([
            'raison_sociale' => ['required', 'string', 'max:150'],
            'adresse'        => ['required', 'string', 'max:255'],
            'telephone'      => ['required', 'string', 'max:30', 'regex:/^[0-9 +().-]{6,30}$/'],
        ]));

        return redirect()->route('fournisseurs.show', $fournisseur)->with('succes', 'Fournisseur modifié.');
    }

    public function destroy(Fournisseur $fournisseur)
    {
        return $this->supprimerSiPossible($fournisseur, [
            'achats' => 'ce fournisseur possède un historique d\'achats',
            'pieces' => 'ce fournisseur est encore associé à des pièces (dissociez-les d\'abord)',
        ], 'fournisseurs.index', 'Fournisseur supprimé.');
    }

    public function associerPiece(Request $request, Fournisseur $fournisseur)
    {
        $d = $request->validate(['reference_piece' => ['required', 'exists:pieces,reference_piece']]);

        if ($fournisseur->pieces()->whereKey($d['reference_piece'])->exists()) {
            return back()->with('info', 'Cette pièce est déjà associée à ce fournisseur.');
        }
        $fournisseur->pieces()->attach($d['reference_piece']);

        return back()->with('succes', 'Fournisseur associé à la pièce.');
    }

    public function dissocierPiece(Fournisseur $fournisseur, Piece $piece)
    {
        $fournisseur->pieces()->detach($piece->reference_piece);

        return back()->with('succes', 'Association supprimée.');
    }

    public function ajouterAchat(Request $request, Fournisseur $fournisseur)
    {
        $d = $request->validate([
            'reference_piece'     => ['required', 'exists:pieces,reference_piece'],
            'date_achat'          => ['required', 'date', 'before_or_equal:today'],
            'prix_achat_unitaire' => ['required', 'numeric', 'min:0'],
        ]);

        AchatPiece::create($d + ['code_fournisseur' => $fournisseur->code_fournisseur]);
        $fournisseur->pieces()->syncWithoutDetaching([$d['reference_piece']]);

        return back()->with('succes', "Prix et date d'achat mémorisés.");
    }

    public function supprimerAchat(AchatPiece $achat)
    {
        $achat->delete();

        return back()->with('succes', "Achat supprimé de l'historique.");
    }

    public function exportHistorique(Request $request)
    {
        $achats = AchatPiece::with(['piece', 'fournisseur'])
            ->when($request->piece, fn ($q, $p) => $q->where('reference_piece', $p))
            ->when($request->fournisseur, fn ($q, $f) => $q->where('code_fournisseur', $f))
            ->latest('date_achat')->get();

        return $this->exporterCsv('historique_achats', ['Date', 'Référence pièce', 'Pièce', 'Code fournisseur', 'Fournisseur', "Prix d'achat unitaire"],
            $achats->map(fn ($a) => [
                $a->date_achat->format('d/m/Y'), $a->reference_piece, $a->piece->libelle,
                $a->code_fournisseur, $a->fournisseur->raison_sociale, number_format($a->prix_achat_unitaire, 2, ',', ''),
            ]));
    }

    // tous les achats
    public function historique(Request $request)
    {
        $achats = AchatPiece::with(['piece', 'fournisseur'])
            ->when($request->piece, fn ($q, $p) => $q->where('reference_piece', $p))
            ->when($request->fournisseur, fn ($q, $f) => $q->where('code_fournisseur', $f))
            ->latest('date_achat')->latest('id_achat')->paginate(20)->withQueryString();

        return view('fournisseurs.historique', [
            'achats'       => $achats,
            'pieces'       => Piece::orderBy('libelle')->get(),
            'fournisseurs' => Fournisseur::orderBy('raison_sociale')->get(),
        ]);
    }
}
