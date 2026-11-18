<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Atelier extends Model
{
    protected $table = 'ateliers';
    protected $primaryKey = 'numero_atelier';
    public $incrementing = false;
    protected $fillable = ['numero_atelier', 'libelle', 'id_collaborateur'];

    public function responsable()
    {
        return $this->belongsTo(CollaborateurResponsable::class, 'id_collaborateur', 'id_collaborateur');
    }

    public function lignes()
    {
        return $this->hasMany(LigneProduction::class, 'numero_atelier', 'numero_atelier');
    }
}
