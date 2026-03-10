<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    protected $fillable = [
        'nom',
        'category_id',
        'prix_achat',
        'prix_vente',
        'stock_initial',
        'stock_actuel',
        'seuil_alerte',
        'fournisseur',
        'telephone_fournisseur',
        'code_barres'
    ];

    public function category()
    {
        return $this->belongsTo(Categorie::class, 'category_id');
    }

    public function getProfitMarginAttribute()
    {
        if ($this->prix_vente == 0) return 0;
        return (($this->prix_vente - $this->prix_achat) / $this->prix_vente) * 100;
    }

    public function needsRestock()
    {
        return $this->stock_actuel <= $this->seuil_alerte;
    }
}
