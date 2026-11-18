<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IncidentProduction extends Model
{
    protected $table = 'incidents_production';
    protected $primaryKey = 'numero_incident';
    protected $fillable = ['temps_arret_minutes', 'id_lot', 'code_type'];
    protected $casts = ['temps_arret_minutes' => 'integer'];

    public function lot()
    {
        return $this->belongsTo(LotProduction::class, 'id_lot', 'id_lot');
    }

    public function type()
    {
        return $this->belongsTo(TypeIncident::class, 'code_type', 'code_type');
    }
}
