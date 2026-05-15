<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Star extends Model
{
    protected $fillable = [
        'produit_id',
        'user_id',
        'value',
        'comment'
    ];
    
    protected $casts = [
        'value' => 'integer'
    ];
    
    public function produit(): BelongsTo
    {
        return $this->belongsTo(Produit::class);
    }
    
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    
    // Validation helper
    public static function isValidRating($value): bool
    {
        return $value >= 1 && $value <= 5;
    }
}