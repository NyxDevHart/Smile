<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Machine extends Model
{
    protected $table = 'machines';
    protected $primaryKey = 'id_machine';
    protected $fillable = ['libelle', 'numero_ligne'];

    public function ligne()
    {
        return $this->belongsTo(LigneProduction::class, 'numero_ligne', 'numero_ligne');
    }

    public function maintenances()
    {
        return $this->hasMany(Maintenance::class, 'id_machine', 'id_machine');
    }

    public function getNomAttribute(): string
    {
        return 'M'.str_pad((string) $this->id_machine, 3, '0', STR_PAD_LEFT).($this->libelle ? ' - '.$this->libelle : '');
    }
}
