<?php

namespace App\Http\Controllers;

use App\Models\CollaborateurResponsable;
use App\Models\CompteUtilisateur;
use App\Models\Operateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class InscriptionController extends Controller
{
    // roles qu'on peut demander a l'inscription (pas admin)
    private const ROLES = ['RESPONSABLE_ATELIER', 'COLLABORATEUR_RESPONSABLE', 'OPERATEUR'];

    public function create()
    {
        return view('auth.inscription');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom'          => ['required', 'string', 'max:100'],
            'prenom'       => ['required', 'string', 'max:100'],
            'role'         => ['required', Rule::in(self::ROLES)],
            'matricule'    => ['required_if:role,OPERATEUR', 'nullable', 'exists:operateurs,matricule', 'unique:comptes_utilisateurs,matricule'],
            'identifiant'  => ['required', 'string', 'max:60', 'regex:/^[A-Za-z0-9._-]+$/', 'unique:comptes_utilisateurs,identifiant'],
            'mot_de_passe' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [
            'matricule.required_if' => 'Le matricule est obligatoire pour un opérateur.',
            'matricule.exists'      => "Ce matricule n'existe pas. Demandez à votre responsable de vous enregistrer d'abord.",
            'matricule.unique'      => 'Un compte existe déjà pour ce matricule.',
            'identifiant.regex'     => "L'identifiant ne doit contenir que des lettres, chiffres, points, tirets ou _.",
        ]);

        // un operateur doit donner le nom qui correspond a son matricule
        if ($data['role'] === 'OPERATEUR') {
            $op = Operateur::find($data['matricule']);
            if (mb_strtolower(trim($op->nom)) !== mb_strtolower(trim($data['nom']))) {
                throw ValidationException::withMessages(['nom' => 'Le nom ne correspond pas au matricule saisi.']);
            }
        }

        DB::transaction(function () use ($data) {
            $compte = [
                'identifiant'        => $data['identifiant'],
                'mot_de_passe_hache' => $data['mot_de_passe'],
                'role'               => $data['role'],
                'actif'              => false, // l'admin doit valider
            ];

            if ($data['role'] === 'OPERATEUR') {
                $compte['matricule'] = $data['matricule'];
            } else {
                $collab = CollaborateurResponsable::create(['nom' => $data['nom'], 'prenom' => $data['prenom']]);
                $compte['id_collaborateur'] = $collab->id_collaborateur;
            }

            CompteUtilisateur::create($compte);
        });

        return redirect()->route('login')
            ->with('succes', "Inscription envoyée ! Un administrateur doit valider votre compte avant que vous puissiez vous connecter.");
    }
}
