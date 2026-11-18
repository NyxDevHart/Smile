<?php

namespace App\Http\Controllers;

use App\Models\IncidentProduction;
use App\Models\LotProduction;
use App\Models\TypeIncident;
use Illuminate\Http\Request;

// incidents de production
class IncidentController extends Controller
{
    // historique avec filtres
    public function index(Request $request)
    {
        $requete = IncidentProduction::with(['type', 'lot.ligne', 'lot.produit'])
            ->when($request->type, fn ($q, $t) => $q->where('code_type', $t))
            ->when($request->lot, fn ($q, $l) => $q->where('id_lot', $l))
            ->when($request->du, fn ($q, $d) => $q->whereDate('created_at', '>=', $d))
            ->when($request->au, fn ($q, $d) => $q->whereDate('created_at', '<=', $d));

        $totalArret = (clone $requete)->sum('temps_arret_minutes');
        $incidents = $requete->latest()->paginate(15)->withQueryString();

        return view('incidents.index', [
            'incidents'  => $incidents,
            'totalArret' => (int) $totalArret,
            'types'      => TypeIncident::orderBy('libelle')->get(),
        ]);
    }

    public function export(Request $request)
    {
        $incidents = IncidentProduction::with(['type', 'lot.produit'])
            ->when($request->type, fn ($q, $t) => $q->where('code_type', $t))
            ->when($request->lot, fn ($q, $l) => $q->where('id_lot', $l))
            ->when($request->du, fn ($q, $d) => $q->whereDate('created_at', '>=', $d))
            ->when($request->au, fn ($q, $d) => $q->whereDate('created_at', '<=', $d))
            ->latest()->get();

        return $this->exporterCsv('incidents', ['N°', 'Date', 'Code type', 'Type', 'Lot', 'Produit', 'Ligne', "Temps d'arrêt (min)"],
            $incidents->map(fn ($i) => [
                $i->numero_incident, $i->created_at->format('d/m/Y H:i'), $i->code_type, $i->type->libelle,
                $i->id_lot, $i->lot->produit->designation, $i->lot->numero_ligne, $i->temps_arret_minutes,
            ]));
    }

    public function create(Request $request)
    {
        return view('incidents.form', $this->listes() + [
            'incident' => new IncidentProduction(['id_lot' => $request->lot, 'temps_arret_minutes' => 0]),
        ]);
    }

    public function store(Request $request)
    {
        $incident = IncidentProduction::create($this->valider($request));

        return redirect()->route('incidents.show', $incident)->with('succes', 'Incident n°'.$incident->numero_incident.' déclaré et associé au lot #'.$incident->id_lot.'.');
    }

    public function show(IncidentProduction $incident)
    {
        $incident->load(['type', 'lot.ligne.atelier', 'lot.produit', 'lot.operateurs']);

        return view('incidents.show', compact('incident'));
    }

    public function edit(IncidentProduction $incident)
    {
        return view('incidents.form', $this->listes() + ['incident' => $incident]);
    }

    public function update(Request $request, IncidentProduction $incident)
    {
        $incident->update($this->valider($request));

        return redirect()->route('incidents.show', $incident)->with('succes', 'Incident modifié.');
    }

    public function destroy(IncidentProduction $incident)
    {
        $incident->delete();

        return redirect()->route('incidents.index')->with('succes', 'Incident supprimé.');
    }

    private function valider(Request $request): array
    {
        return $request->validate([
            'id_lot'              => ['required', 'exists:lots_production,id_lot'],
            'code_type'           => ['required', 'exists:types_incident,code_type'],
            'temps_arret_minutes' => ['required', 'integer', 'min:0'],
        ]);
    }

    private function listes(): array
    {
        return [
            'lots'  => LotProduction::with('produit')->latest('date_production')->get(),
            'types' => TypeIncident::orderBy('libelle')->get(),
        ];
    }
}
