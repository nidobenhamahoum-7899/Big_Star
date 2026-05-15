<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Commune extends Model
{
    protected $table = 'communes';
    
    protected $fillable = [
        'name',
        'wilaya_id'
    ];
    
    public function wilaya(): BelongsTo
    {
        return $this->belongsTo(Wilaya::class);
    }
    
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
    
    
}