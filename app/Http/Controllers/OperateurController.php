<?php

namespace App\Http\Controllers;

use App\Models\Equipe;
use App\Models\Operateur;
use Illuminate\Http\Request;

// operateurs / ouvriers
class OperateurController extends Controller
{
    public function index(Request $request)
    {
        $operateurs = Operateur::with('equipe')
            ->when($request->q, fn ($q, $t) => $q->where(fn ($w) => $w->where('nom', 'ilike', "%$t%")->orWhere('prenom', 'ilike', "%$t%")->orWhere('matricule', 'ilike', "%$t%")))
            ->when($request->equipe, fn ($q, $e) => $q->where('numero_equipe', $e))
            ->orderBy('nom')->paginate(15)->withQueryString();

        return view('operateurs.index', ['operateurs' => $operateurs, 'equipes' => Equipe::orderBy('numero_equipe')->get()]);
    }

    public function create(Request $request)
    {
        return view('operateurs.form', [
            'operateur' => new Operateur(['numero_equipe' => $request->equipe, 'date_entree' => now()]),
            'equipes'   => Equipe::orderBy('numero_equipe')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $operateur = Operateur::create($request->validate([
            'matricule'     => ['required', 'string', 'max:30', 'unique:operateurs,matricule'],
            'nom'           => ['required', 'string', 'max:100'],
            'prenom'        => ['required', 'string', 'max:100'],
            'date_entree'   => ['required', 'date', 'before_or_equal:today'],
            'numero_equipe' => ['required', 'exists:equipes,numero_equipe'],
        ]));

        return redirect()->route('operateurs.show', $operateur)->with('succes', 'Opérateur ajouté.');
    }

    public function show(Operateur $operateur)
    {
        $operateur->load(['equipe.responsable', 'lots.produit', 'interventions.maintenance.machine']);

        return view('operateurs.show', ['operateur' => $operateur, 'equipes' => Equipe::orderBy('numero_equipe')->get()]);
    }

    public function edit(Operateur $operateur)
    {
        return view('operateurs.form', ['operateur' => $operateur, 'equipes' => Equipe::orderBy('numero_equipe')->get()]);
    }

    public function update(Request $request, Operateur $operateur)
    {
        $operateur->update($request->validate([
            'nom'           => ['required', 'string', 'max:100'],
            'prenom'        => ['required', 'string', 'max:100'],
            'date_entree'   => ['required', 'date', 'before_or_equal:today'],
            'numero_equipe' => ['required', 'exists:equipes,numero_equipe'],
        ]));

        return redirect()->route('operateurs.show', $operateur)->with('succes', 'Opérateur modifié.');
    }

    // changer d'equipe (A6 si c'est deja la meme)
    public function affecter(Request $request, Operateur $operateur)
    {
        $donnees = $request->validate(['numero_equipe' => ['required', 'exists:equipes,numero_equipe']]);

        if ((int) $operateur->numero_equipe === (int) $donnees['numero_equipe']) {
            return back()->with('info', "L'opérateur appartient déjà à cette équipe : aucune modification.");
        }

        $operateur->update($donnees);

        return back()->with('succes', 'Opérateur affecté à l\'équipe '.$donnees['numero_equipe'].'.');
    }

    public function destroy(Operateur $operateur)
    {
        return $this->supprimerSiPossible($operateur, [
            'lots'          => 'cet opérateur a œuvré sur des lots de production',
            'interventions' => 'cet opérateur a réalisé des interventions de maintenance',
        ], 'operateurs.index', 'Opérateur supprimé.');
    }
}
