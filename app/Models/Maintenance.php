<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Maintenance extends Model
{
    protected $table = 'maintenances';
    protected $primaryKey = 'id_maintenance';
    protected $fillable = ['debut', 'duree_minutes', 'id_machine'];
    protected $casts = ['debut' => 'datetime', 'duree_minutes' => 'integer'];

    public function machine()
    {
        return $this->belongsTo(Machine::class, 'id_machine', 'id_machine');
    }

    public function interventions()
    {
        return $this->hasMany(Intervention::class, 'id_maintenance', 'id_maintenance');
    }
}
