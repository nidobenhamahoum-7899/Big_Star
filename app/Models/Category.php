<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    
    
    protected $fillable = [
        'nom',
        'description'
    ];
    
    public function produits(): HasMany
    {
        return $this->hasMany(Produit::class, 'categorie_id');
    }
    
    // For subcategories (if needed)
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }
    
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }
}