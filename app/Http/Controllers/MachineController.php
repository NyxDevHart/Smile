<?php

namespace App\Http\Controllers;

use App\Models\LigneProduction;
use App\Models\Machine;
use Illuminate\Http\Request;

class MachineController extends Controller
{
    public function index(Request $request)
    {
        $machines = Machine::with(['ligne.atelier'])->withCount('maintenances')
            ->withMax('maintenances', 'debut')
            ->when($request->ligne, fn ($q, $l) => $q->where('numero_ligne', $l))
            ->orderBy('id_machine')->paginate(15)->withQueryString();

        return view('machines.index', ['machines' => $machines, 'lignes' => LigneProduction::orderBy('numero_ligne')->get()]);
    }

    public function create(Request $request)
    {
        return view('machines.form', [
            'machine' => new Machine(['numero_ligne' => $request->ligne]),
            'lignes'  => LigneProduction::with('atelier')->orderBy('numero_ligne')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $machine = Machine::create($this->valider($request));

        return redirect()->route('machines.show', $machine)->with('succes', 'Machine affectée à la ligne '.$machine->numero_ligne.'.');
    }

    public function show(Machine $machine)
    {
        $machine->load(['ligne.atelier', 'maintenances' => fn ($q) => $q->with('interventions.operateur')->latest('debut')]);

        return view('machines.show', compact('machine'));
    }

    public function edit(Machine $machine)
    {
        return view('machines.form', ['machine' => $machine, 'lignes' => LigneProduction::with('atelier')->orderBy('numero_ligne')->get()]);
    }

    public function update(Request $request, Machine $machine)
    {
        $machine->update($this->valider($request));

        return redirect()->route('machines.show', $machine)->with('succes', 'Machine mise à jour.');
    }

    public function destroy(Machine $machine)
    {
        return $this->supprimerSiPossible($machine, [
            'maintenances' => 'cette machine possède un historique de maintenances',
        ], 'machines.index', 'Machine supprimée.');
    }

    private function valider(Request $request): array
    {
        return $request->validate([
            'libelle'      => ['nullable', 'string', 'max:150'],
            'numero_ligne' => ['required', 'exists:lignes_production,numero_ligne'],
        ]);
    }
}
