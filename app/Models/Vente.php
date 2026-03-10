<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vente extends Model
{
    protected $fillable = [
        'numero_recu',
        'user_id',
        'moyen_paiement_id',
        'total'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function moyenPaiement()
    {
        return $this->belongsTo(MoyenPaiement::class, 'moyen_paiement_id');
    }

    public function items()
    {
        return $this->hasMany(DetailVente::class);
    }
}
