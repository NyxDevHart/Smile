<?php

namespace App\Http\Controllers;

use App\Models\ConsommationPiece;
use App\Models\Intervention;
use App\Models\Machine;
use App\Models\Maintenance;
use App\Models\Operateur;
use App\Models\Piece;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

// maintenances des machines : declaration, temps, operateurs, pieces consommees
class MaintenanceController extends Controller
{
    public function index(Request $request)
    {
        $maintenances = Maintenance::with(['machine.ligne', 'interventions.operateur'])
            ->when($request->statut === 'ouverte', fn ($q) => $q->whereNull('duree_minutes'))
            ->when($request->statut === 'terminee', fn ($q) => $q->whereNotNull('duree_minutes'))
            ->latest('debut')->paginate(15)->withQueryString();

        return view('maintenances.index', compact('maintenances'));
    }

    public function create(Request $request)
    {
        return view('maintenances.form', [
            'maintenance' => new Maintenance(['id_machine' => $request->machine, 'debut' => now()]),
            'machines'    => Machine::with('ligne')->orderBy('id_machine')->get(),
            'operateurs'  => Operateur::orderBy('nom')->get(),
            'matriculeConnecte' => $request->user()->matricule,
        ]);
    }

    // il faut au moins un operateur
    public function store(Request $request)
    {
        $donnees = $request->validate([
            'id_machine'    => ['required', 'exists:machines,id_machine'],
            'debut'         => ['required', 'date'],
            'duree_minutes' => ['nullable', 'integer', 'min:0'],
            'operateurs'    => ['required', 'array', 'min:1'],
            'operateurs.*'  => ['exists:operateurs,matricule'],
        ], ['operateurs.required' => 'Une maintenance comprend au moins une intervention : choisissez au moins un opérateur.']);

        $maintenance = DB::transaction(function () use ($donnees) {
            $m = Maintenance::create($donnees);
            foreach (array_unique($donnees['operateurs']) as $matricule) {
                $m->interventions()->create(['matricule' => $matricule]);
            }

            return $m;
        });

        return redirect()->route('maintenances.show', $maintenance)->with('succes', 'Maintenance déclarée.');
    }

    public function show(Maintenance $maintenance)
    {
        $maintenance->load(['machine.ligne.atelier', 'interventions.operateur', 'interventions.consommations.piece']);

        return view('maintenances.show', [
            'maintenance' => $maintenance,
            'operateurs'  => Operateur::whereNotIn('matricule', $maintenance->interventions->pluck('matricule'))->orderBy('nom')->get(),
            'pieces'      => Piece::where('quantite_stock', '>', 0)->orderBy('libelle')->get(),
        ]);
    }

    public function edit(Maintenance $maintenance)
    {
        return view('maintenances.edit', ['maintenance' => $maintenance, 'machines' => Machine::with('ligne')->orderBy('id_machine')->get()]);
    }

    public function update(Request $request, Maintenance $maintenance)
    {
        $maintenance->update($request->validate([
            'id_machine'    => ['required', 'exists:machines,id_machine'],
            'debut'         => ['required', 'date'],
            'duree_minutes' => ['nullable', 'integer', 'min:0'],
        ]));

        return redirect()->route('maintenances.show', $maintenance)->with('succes', 'Temps de maintenance noté.');
    }

    // on remet les pieces en stock avant de supprimer
    public function destroy(Maintenance $maintenance)
    {
        DB::transaction(function () use ($maintenance) {
            foreach ($maintenance->interventions()->with('consommations')->get() as $intervention) {
                foreach ($intervention->consommations as $c) {
                    Piece::whereKey($c->reference_piece)->increment('quantite_stock', $c->quantite_consommee);
                }
            }
            $maintenance->delete();
        });

        return redirect()->route('maintenances.index')->with('succes', 'Maintenance supprimée (pièces consommées remises en stock).');
    }

    // un operateur ne peut intervenir qu'une fois par maintenance
    public function ajouterIntervention(Request $request, Maintenance $maintenance)
    {
        $donnees = $request->validate(['matricule' => ['required', 'exists:operateurs,matricule']]);

        if ($maintenance->interventions()->where('matricule', $donnees['matricule'])->exists()) {
            return back()->with('info', 'Cet opérateur intervient déjà sur cette maintenance.');
        }
        $maintenance->interventions()->create($donnees);

        return back()->with('succes', 'Opérateur associé à la maintenance.');
    }

    public function retirerIntervention(Intervention $intervention)
    {
        if ($intervention->maintenance->interventions()->count() <= 1) {
            return back()->with('erreur', 'Impossible : une maintenance comprend au moins une intervention.');
        }
        if ($intervention->consommations()->exists()) {
            return back()->with('erreur', 'Impossible : cette intervention a des pièces consommées. Annulez-les d\'abord.');
        }
        $intervention->delete();

        return back()->with('succes', 'Intervention retirée.');
    }

    // on bloque la ligne de la piece pendant la mise a jour du stock
    public function consommer(Request $request)
    {
        $donnees = $request->validate([
            'id_intervention'    => ['required', 'exists:interventions,id_intervention'],
            'reference_piece'    => ['required', 'exists:pieces,reference_piece'],
            'quantite_consommee' => ['required', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($donnees) {
            $piece = Piece::whereKey($donnees['reference_piece'])->lockForUpdate()->first();

            if ($piece->quantite_stock < $donnees['quantite_consommee']) {
                throw ValidationException::withMessages([
                    'quantite_consommee' => "Stock insuffisant : il reste {$piece->quantite_stock} {$piece->libelle}.",
                ]);
            }

            $piece->decrement('quantite_stock', $donnees['quantite_consommee']);
            ConsommationPiece::create($donnees);
        });

        return back()->with('succes', 'Pièce consommée - stock mis à jour.');
    }

    public function annulerConsommation(ConsommationPiece $consommation)
    {
        DB::transaction(function () use ($consommation) {
            Piece::whereKey($consommation->reference_piece)->increment('quantite_stock', $consommation->quantite_consommee);
            $consommation->delete();
        });

        return back()->with('succes', 'Consommation annulée - pièces remises en stock.');
    }
}
