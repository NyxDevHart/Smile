<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConsommationPiece extends Model
{
    protected $table = 'consommations_pieces';
    protected $primaryKey = 'id_consommation';
    protected $fillable = ['id_intervention', 'reference_piece', 'quantite_consommee'];

    public function intervention()
    {
        return $this->belongsTo(Intervention::class, 'id_intervention', 'id_intervention');
    }

    public function piece()
    {
        return $this->belongsTo(Piece::class, 'reference_piece', 'reference_piece');
    }
}
