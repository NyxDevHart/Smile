<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Intervention extends Model
{
    protected $table = 'interventions';
    protected $primaryKey = 'id_intervention';
    protected $fillable = ['id_maintenance', 'matricule'];

    public function maintenance()
    {
        return $this->belongsTo(Maintenance::class, 'id_maintenance', 'id_maintenance');
    }

    public function operateur()
    {
        return $this->belongsTo(Operateur::class, 'matricule', 'matricule');
    }

    public function consommations()
    {
        return $this->hasMany(ConsommationPiece::class, 'id_intervention', 'id_intervention');
    }
}
