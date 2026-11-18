<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Piece extends Model
{
    public const SEUIL_STOCK_BAS = 5;

    protected $table = 'pieces';
    protected $primaryKey = 'reference_piece';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['reference_piece', 'libelle', 'prix_unitaire_ht', 'quantite_stock'];
    protected $casts = ['prix_unitaire_ht' => 'decimal:2', 'quantite_stock' => 'integer'];

    public function fournisseurs()
    {
        return $this->belongsToMany(Fournisseur::class, 'piece_fournisseur', 'reference_piece', 'code_fournisseur');
    }

    // historique des prix d'achat
    public function achats()
    {
        return $this->hasMany(AchatPiece::class, 'reference_piece', 'reference_piece');
    }

    // nomenclature : les composants de la piece
    public function composants()
    {
        return $this->belongsToMany(Piece::class, 'compositions_pieces', 'piece_composee', 'piece_composant')
            ->withPivot('quantite_composant')->withTimestamps();
    }

    // pieces dans lesquelles elle entre
    public function composes()
    {
        return $this->belongsToMany(Piece::class, 'compositions_pieces', 'piece_composant', 'piece_composee')
            ->withPivot('quantite_composant')->withTimestamps();
    }

    public function consommations()
    {
        return $this->hasMany(ConsommationPiece::class, 'reference_piece', 'reference_piece');
    }

    public function stockBas(): bool
    {
        return $this->quantite_stock <= self::SEUIL_STOCK_BAS;
    }

    // true si ajouter $composant dans cette piece fait une boucle dans la nomenclature
    // (cette piece est deja dans les sous-composants de $composant)
    public function creeraitUnCycle(string $composant): bool
    {
        if ($composant === $this->reference_piece) {
            return true;
        }

        $resultat = DB::selectOne(<<<'SQL'
            WITH RECURSIVE descendants(ref) AS (
                SELECT piece_composant FROM compositions_pieces WHERE piece_composee = ?
                UNION
                SELECT c.piece_composant FROM compositions_pieces c
                JOIN descendants d ON c.piece_composee = d.ref
            )
            SELECT EXISTS (SELECT 1 FROM descendants WHERE ref = ?) AS cycle
        SQL, [$composant, $this->reference_piece]);

        return (bool) $resultat->cycle;
    }
}
