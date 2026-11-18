<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

// compte de connexion. roles : ADMINISTRATEUR, RESPONSABLE_ATELIER, COLLABORATEUR_RESPONSABLE, OPERATEUR
class CompteUtilisateur extends Authenticatable
{
    public const ROLES = [
        'ADMINISTRATEUR'            => 'Administrateur',
        'RESPONSABLE_ATELIER'       => 'Responsable des ateliers',
        'COLLABORATEUR_RESPONSABLE' => 'Collaborateur responsable',
        'OPERATEUR'                 => 'Opérateur',
    ];

    protected $table = 'comptes_utilisateurs';
    protected $primaryKey = 'id_compte';

    // le mot de passe est dans la colonne mot_de_passe_hache
    protected $authPasswordName = 'mot_de_passe_hache';

    protected $fillable = ['identifiant', 'mot_de_passe_hache', 'role', 'actif', 'matricule', 'id_collaborateur'];
    protected $hidden = ['mot_de_passe_hache', 'remember_token'];

    protected function casts(): array
    {
        return [
            'actif' => 'boolean',
            'mot_de_passe_hache' => 'hashed',
        ];
    }

    public function operateur()
    {
        return $this->belongsTo(Operateur::class, 'matricule', 'matricule');
    }

    public function collaborateur()
    {
        return $this->belongsTo(CollaborateurResponsable::class, 'id_collaborateur', 'id_collaborateur');
    }

    public function aRole(string ...$roles): bool
    {
        return $this->role === 'ADMINISTRATEUR' || in_array($this->role, $roles, true);
    }

    public function libelleRole(): string
    {
        return self::ROLES[$this->role] ?? $this->role;
    }

    public function nomAffiche(): string
    {
        if ($this->operateur) {
            return $this->operateur->prenom.' '.$this->operateur->nom;
        }
        if ($this->collaborateur) {
            return $this->collaborateur->prenom.' '.$this->collaborateur->nom;
        }
        return $this->identifiant;
    }
}
