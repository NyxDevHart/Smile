<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AchatPiece extends Model
{
    protected $table = 'achats_pieces';
    protected $primaryKey = 'id_achat';
    protected $fillable = ['reference_piece', 'code_fournisseur', 'date_achat', 'prix_achat_unitaire'];
    protected $casts = ['date_achat' => 'date', 'prix_achat_unitaire' => 'decimal:2'];

    public function piece()
    {
        return $this->belongsTo(Piece::class, 'reference_piece', 'reference_piece');
    }

    public function fournisseur()
    {
        return $this->belongsTo(Fournisseur::class, 'code_fournisseur', 'code_fournisseur');
    }
}
