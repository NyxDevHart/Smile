<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LotProduction extends Model
{
    protected $table = 'lots_production';
    protected $primaryKey = 'id_lot';
    protected $fillable = ['date_production', 'numero_ligne', 'reference_produit'];
    protected $casts = ['date_production' => 'date'];

    public function ligne()
    {
        return $this->belongsTo(LigneProduction::class, 'numero_ligne', 'numero_ligne');
    }

    public function produit()
    {
        return $this->belongsTo(Produit::class, 'reference_produit', 'reference_produit');
    }

    public function operateurs()
    {
        return $this->belongsToMany(Operateur::class, 'lot_operateur', 'id_lot', 'matricule');
    }

    public function incidents()
    {
        return $this->hasMany(IncidentProduction::class, 'id_lot', 'id_lot');
    }

    public function getLibelleAttribute(): string
    {
        return 'Lot #'.$this->id_lot.' - '.$this->reference_produit.' ('.$this->date_production?->format('d/m/Y').')';
    }
}
