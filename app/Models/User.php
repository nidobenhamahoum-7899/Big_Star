<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class User extends Authenticatable
{
    use HasFactory, Notifiable;
    
    protected $fillable = [
        'name',
        'tel',
        'email',
        'password',
        'wilaya_id',
        'commune_id'
    ];
    
    protected $hidden = [
        'password',
        'remember_token',
    ];
    
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
    
    // Relationships
    public function wilaya(): BelongsTo
    {
        return $this->belongsTo(Wilaya::class);
    }
    
    public function commune(): BelongsTo
    {
        return $this->belongsTo(Commune::class);
    }
    
    public function commandes(): HasMany
    {
        return $this->hasMany(Commande::class);
    }
    
    public function stars(): HasMany
    {
        return $this->hasMany(Star::class);
    }
    
    
    
    
    
}