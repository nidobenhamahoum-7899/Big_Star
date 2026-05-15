<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Wilaya extends Model
{
    protected $table = 'wilayas'; // Change to plural if you rename
    
    protected $fillable = [
        'name',
        
    ];
    
    public function communes(): HasMany
    {
        return $this->hasMany(Commune::class);
    }
    
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
    
    public function livraisons(): HasMany
    {
        return $this->hasMany(Livraison::class);
    }
}