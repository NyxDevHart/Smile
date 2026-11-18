<?php

namespace App\Http\Controllers;

use App\Models\CollaborateurResponsable;
use App\Models\CompteUtilisateur;
use App\Models\Operateur;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

// gestion des comptes (admin)
class CompteController extends Controller
{
    public function index()
    {
        // les comptes en attente apparaissent en premier
        return view('comptes.index', ['comptes' => CompteUtilisateur::with(['operateur', 'collaborateur'])
            ->orderBy('actif')->orderBy('role')->orderBy('identifiant')->get()]);
    }

    public function activer(CompteUtilisateur $compte)
    {
        $compte->update(['actif' => true]);

        return back()->with('succes', 'Compte '.$compte->identifiant.' activé.');
    }

    public function create()
    {
        return view('comptes.form', $this->listes() + ['compte' => new CompteUtilisateur(['actif' => true])]);
    }

    public function store(Request $request)
    {
        $d = $this->valider($request);
        CompteUtilisateur::create($d);

        return redirect()->route('comptes.index')->with('succes', 'Compte créé.');
    }

    public function edit(CompteUtilisateur $compte)
    {
        return view('comptes.form', $this->listes() + ['compte' => $compte]);
    }

    public function update(Request $request, CompteUtilisateur $compte)
    {
        $d = $this->valider($request, $compte);

        if ($compte->is($request->user()) && (! $d['actif'] || $d['role'] !== 'ADMINISTRATEUR')) {
            return back()->with('erreur', 'Vous ne pouvez pas désactiver votre propre compte ni retirer votre rôle administrateur.');
        }
        $compte->update($d);

        return redirect()->route('comptes.index')->with('succes', 'Compte modifié.');
    }

    public function destroy(Request $request, CompteUtilisateur $compte)
    {
        if ($compte->is($request->user())) {
            return back()->with('erreur', 'Vous ne pouvez pas supprimer votre propre compte.');
        }
        $compte->delete();

        return redirect()->route('comptes.index')->with('succes', 'Compte supprimé.');
    }

    private function valider(Request $request, ?CompteUtilisateur $compte = null): array
    {
        $d = $request->validate([
            'identifiant'      => ['required', 'string', 'max:60', 'regex:/^[A-Za-z0-9._-]+$/', Rule::unique('comptes_utilisateurs', 'identifiant')->ignore($compte?->id_compte, 'id_compte')],
            'mot_de_passe'     => [$compte ? 'nullable' : 'required', 'confirmed', Password::min(8)->letters()->numbers()],
            'role'             => ['required', Rule::in(array_keys(CompteUtilisateur::ROLES))],
            'matricule'        => ['nullable', 'exists:operateurs,matricule', Rule::unique('comptes_utilisateurs', 'matricule')->ignore($compte?->id_compte, 'id_compte')],
            'id_collaborateur' => ['nullable', 'exists:collaborateurs_responsables,id_collaborateur', Rule::unique('comptes_utilisateurs', 'id_collaborateur')->ignore($compte?->id_compte, 'id_compte')],
        ], [
            'matricule.unique'        => 'Cet opérateur possède déjà un compte.',
            'id_collaborateur.unique' => 'Ce collaborateur possède déjà un compte.',
        ]);

        if ($d['role'] === 'OPERATEUR' && empty($d['matricule'])) {
            throw \Illuminate\Validation\ValidationException::withMessages(['matricule' => 'Un compte opérateur doit être lié à un profil opérateur.']);
        }

        $d['actif'] = $request->boolean('actif');
        if (! empty($d['mot_de_passe'])) {
            $d['mot_de_passe_hache'] = $d['mot_de_passe'];
        }
        unset($d['mot_de_passe']);

        return $d;
    }

    private function listes(): array
    {
        return [
            'operateurs'    => Operateur::orderBy('nom')->get(),
            'collaborateurs'=> CollaborateurResponsable::orderBy('nom')->get(),
        ];
    }
}
