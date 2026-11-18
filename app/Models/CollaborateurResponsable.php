<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CollaborateurResponsable extends Model
{
    protected $table = 'collaborateurs_responsables';
    protected $primaryKey = 'id_collaborateur';
    protected $fillable = ['nom', 'prenom'];

    // ateliers qu'il dirige
    public function ateliers()
    {
        return $this->hasMany(Atelier::class, 'id_collaborateur', 'id_collaborateur');
    }

    // equipes qu'il encadre
    public function equipes()
    {
        return $this->hasMany(Equipe::class, 'id_collaborateur', 'id_collaborateur');
    }

    public function compte()
    {
        return $this->hasOne(CompteUtilisateur::class, 'id_collaborateur', 'id_collaborateur');
    }

    public function getNomCompletAttribute(): string
    {
        return $this->prenom.' '.$this->nom;
    }
}
