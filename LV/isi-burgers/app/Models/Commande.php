<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    protected $fillable = [
        'client_nom',
        'client_tel',
        'statut'
    ];

    public function details()
    {
        return $this->hasMany(Commande_details::class);
    }

    public function paiement()
    {
        return $this->hasOne(Paiement::class);
    }
}
