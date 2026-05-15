<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Livraison extends Model
{
    protected $table = 'livrisions';
    
    protected $fillable = [
        'nom_entreprise',
        'wilaya',
        'tarif',
        'stop_desk',
        'annule'
    ];
    
    protected $casts = [
        'tarif' => 'integer',
        'stop_desk' => 'integer',
        'annule' => 'boolean'
    ];
    
    public function wilaya(): BelongsTo
    {
        return $this->belongsTo(Wilaya::class, 'wilaya', 'name');
    }
    
    public function isAvailable(): bool
    {
        // A delivery is available if it stop_desk is not null
        return $this->stop_desk !== null;
    }
}