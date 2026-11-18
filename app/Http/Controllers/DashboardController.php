<?php

namespace App\Http\Controllers;

use App\Models\Atelier;
use App\Models\CompteUtilisateur;
use App\Models\IncidentProduction;
use App\Models\LigneProduction;
use App\Models\LotProduction;
use App\Models\Machine;
use App\Models\Maintenance;
use App\Models\Operateur;
use App\Models\Piece;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $stats = [
            'ateliers'      => Atelier::count(),
            'lignes'        => LigneProduction::count(),
            'operateurs'    => Operateur::count(),
            'machines'      => Machine::count(),
            'lots_mois'     => LotProduction::whereBetween('date_production', [now()->startOfMonth(), now()->endOfMonth()])->count(),
            'incidents'     => IncidentProduction::count(),
            'arret_total'   => (int) IncidentProduction::sum('temps_arret_minutes'),
            'stock_bas'     => Piece::where('quantite_stock', '<=', Piece::SEUIL_STOCK_BAS)->count(),
            'maint_ouvertes'=> Maintenance::whereNull('duree_minutes')->count(),
            'en_attente'    => CompteUtilisateur::where('actif', false)->count(),
        ];

        $arretParType = DB::table('incidents_production as i')
            ->join('types_incident as t', 't.code_type', '=', 'i.code_type')
            ->select('t.libelle', DB::raw('SUM(i.temps_arret_minutes) as total'), DB::raw('COUNT(*) as nombre'))
            ->groupBy('t.libelle')->orderByDesc('total')->get();

        return view('dashboard', [
            'stats'         => $stats,
            'arretParType'  => $arretParType,
            'incidents'     => IncidentProduction::with(['type', 'lot.ligne'])->latest()->take(5)->get(),
            'piecesBasses'  => Piece::where('quantite_stock', '<=', Piece::SEUIL_STOCK_BAS)->orderBy('quantite_stock')->take(6)->get(),
            'maintenances'  => Maintenance::with(['machine.ligne', 'interventions.operateur'])->latest('debut')->take(5)->get(),
        ]);
    }
}
