<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Image extends Model
{
    protected $fillable = [
        'image_path',
        'produit_id'
    ];
    
    public function produit(): BelongsTo
    {
        return $this->belongsTo(Produit::class);
    }
    
    // Accessor for full image URL
    public function getUrlAttribute()
    {
        return asset('storage/' . $this->image_path);
    }
}