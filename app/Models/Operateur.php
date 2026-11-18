<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// operateur = ouvrier dans le sujet
class Operateur extends Model
{
    protected $table = 'operateurs';
    protected $primaryKey = 'matricule';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['matricule', 'nom', 'prenom', 'date_entree', 'numero_equipe'];
    protected $casts = ['date_entree' => 'date'];

    public function equipe()
    {
        return $this->belongsTo(Equipe::class, 'numero_equipe', 'numero_equipe');
    }

    public function lots()
    {
        return $this->belongsToMany(LotProduction::class, 'lot_operateur', 'matricule', 'id_lot');
    }

    public function interventions()
    {
        return $this->hasMany(Intervention::class, 'matricule', 'matricule');
    }

    public function compte()
    {
        return $this->hasOne(CompteUtilisateur::class, 'matricule', 'matricule');
    }

    public function getNomCompletAttribute(): string
    {
        return $this->prenom.' '.$this->nom;
    }
}
