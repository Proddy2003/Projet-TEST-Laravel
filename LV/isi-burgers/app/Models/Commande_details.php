<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commande_details extends Model
{
    protected $fillable = [
        'commande_id',
        'burger_id',
        'quantite',
        'prix'
    ];

    // Relation vers la commande
    public function commande()
    {
        return $this->belongsTo(Commande::class);
    }

    // Relation vers le burger
    public function burger()
    {
        return $this->belongsTo(Burger::class);
    }
}
