<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TypeIncident extends Model
{
    protected $table = 'types_incident';
    protected $primaryKey = 'code_type';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['code_type', 'libelle'];

    public function incidents()
    {
        return $this->hasMany(IncidentProduction::class, 'code_type', 'code_type');
    }
}
