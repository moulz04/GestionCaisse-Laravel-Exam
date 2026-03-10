<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MoyenPaiement extends Model
{
    protected $table = 'moyen_paiements';
    protected $fillable = ['nom'];
}
