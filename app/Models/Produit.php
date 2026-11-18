<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    protected $table = 'produits';
    protected $primaryKey = 'reference_produit';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['reference_produit', 'designation', 'prix_vente_unitaire', 'quantite_stock'];
    protected $casts = ['prix_vente_unitaire' => 'decimal:2', 'quantite_stock' => 'integer'];

    public function lots()
    {
        return $this->hasMany(LotProduction::class, 'reference_produit', 'reference_produit');
    }
}
