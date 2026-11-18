<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fournisseur extends Model
{
    protected $table = 'fournisseurs';
    protected $primaryKey = 'code_fournisseur';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['code_fournisseur', 'raison_sociale', 'adresse', 'telephone'];

    public function pieces()
    {
        return $this->belongsToMany(Piece::class, 'piece_fournisseur', 'code_fournisseur', 'reference_piece');
    }

    public function achats()
    {
        return $this->hasMany(AchatPiece::class, 'code_fournisseur', 'code_fournisseur');
    }
}
