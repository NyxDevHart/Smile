<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipe extends Model
{
    protected $table = 'equipes';
    protected $primaryKey = 'numero_equipe';
    public $incrementing = false;
    protected $fillable = ['numero_equipe', 'libelle', 'id_collaborateur'];

    public function responsable()
    {
        return $this->belongsTo(CollaborateurResponsable::class, 'id_collaborateur', 'id_collaborateur');
    }

    public function operateurs()
    {
        return $this->hasMany(Operateur::class, 'numero_equipe', 'numero_equipe');
    }
}
