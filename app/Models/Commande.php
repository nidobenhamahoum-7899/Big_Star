<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Commande extends Model
{
    protected $table = 'commands';
    
    protected $fillable = [
        'etat',
        'Qte',
        'toggale',
        'etat_de_livraison',
        'type_de_livraison',
        'user_id',
        'produit_id',
    ];
    
    
    
    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    
    
    public function produit()
    {
        return $this->belongsTo(Produit::class, 'produit_id');
    }
    
    
    
    // Calculate total
    public function calculateTotal(): float
    {
        
        return $this->produit->prix * $this->Qte;
        
        
        
    }
    
    // Status helpers
    public function isPending(): bool
    {
        return $this->etat === 'pending';
    }
    
    public function isCompleted(): bool
    {
        return $this->etat === 'completed';
    }
    
    
}