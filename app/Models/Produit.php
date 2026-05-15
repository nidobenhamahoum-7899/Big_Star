<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Produit extends Model
{
    use SoftDeletes;
    
    protected $table = 'produits';
    
    protected $fillable = [
        'nom_produit',
        'prix',
        'description',
        'nb_rest',
        'categorie_id'
    ];
    
    protected $casts = [
        'prix' => 'decimal:2',
    ];
    
    // Relationships
    public function categorie(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'categorie_id');
    }
    
    public function images(): HasMany
    {
        return $this->hasMany(Image::class);
    }
    
    public function stars(): HasMany
    {
        return $this->hasMany(Star::class);
    }
    
    public function Commandes(): HasMany
    {
        return $this->hasMany(Commande::class);
    }
    
    
    
    // Accessors
    
    
    public function getAverageRatingAttribute()
    {
        return $this->stars()->avg('value') ?? 0;
    }
    
    public function getStockStatusAttribute()
    {
        if ($this->nb_rest > 10) return 'in_stock';
        if ($this->nb_rest > 0) return 'low_stock';
        return 'out_of_stock';
    }
    
    // Check if product is in stock
    public function isInStock($quantity = 1): bool
    {
        return $this->nb_rest >= $quantity;
    }
    
    // Decrease stock
    public function decreaseStock($quantity): void
    {
        $this->decrement('nb_rest', $quantity);
    }
}