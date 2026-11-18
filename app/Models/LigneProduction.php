<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// = ligne de fabrication
class LigneProduction extends Model
{
    protected $table = 'lignes_production';
    protected $primaryKey = 'numero_ligne';
    public $incrementing = false;
    protected $fillable = ['numero_ligne', 'nb_operateurs_necessaires', 'numero_atelier'];

    public function atelier()
    {
        return $this->belongsTo(Atelier::class, 'numero_atelier', 'numero_atelier');
    }

    public function machines()
    {
        return $this->hasMany(Machine::class, 'numero_ligne', 'numero_ligne');
    }

    public function lots()
    {
        return $this->hasMany(LotProduction::class, 'numero_ligne', 'numero_ligne');
    }
}
