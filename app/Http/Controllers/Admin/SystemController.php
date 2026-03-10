<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Vente;
use App\Models\DetailVente;
use App\Models\Produit;
use App\Models\Categorie;
use App\Models\User;
use App\Models\MoyenPaiement;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class SystemController extends Controller
{
    public function index()
    {
        return view('admin.systeme.index');
    }

    public function resetTransactions()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;'); // For MySQL/MariaDB
        // For PostgreSQL, use TRUNCATE ... CASCADE
        DB::statement('TRUNCATE TABLE detail_ventes CASCADE');
        DB::statement('TRUNCATE TABLE ventes CASCADE');
        
        return back()->with('success', 'Toutes les transactions ont été supprimées.');
    }

    public function resetProducts()
    {
        DB::statement('TRUNCATE TABLE detail_ventes CASCADE');
        DB::statement('TRUNCATE TABLE ventes CASCADE');
        DB::statement('TRUNCATE TABLE produits CASCADE');
        DB::statement('TRUNCATE TABLE categories CASCADE');

        return back()->with('success', 'Tous les produits et catégories ont été supprimés.');
    }

    public function resetAll()
    {
        DB::statement('TRUNCATE TABLE detail_ventes CASCADE');
        DB::statement('TRUNCATE TABLE ventes CASCADE');
        DB::statement('TRUNCATE TABLE produits CASCADE');
        DB::statement('TRUNCATE TABLE categories CASCADE');
        DB::statement('TRUNCATE TABLE moyen_paiements CASCADE');
        
        // Delete all users except current admin
        User::where('id', '!=', Auth::id())->delete();

        return back()->with('success', 'Le système a été réinitialisé complètement.');
    }
}
