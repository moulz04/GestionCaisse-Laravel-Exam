<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Produit;
use App\Models\Categorie;
use App\Models\Vente;
use App\Models\DetailVente;
use App\Models\MoyenPaiement;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class POSController extends Controller
{
    public function index(Request $request)
    {
        $categories = Categorie::all();
        $query = Produit::query();

        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nom', 'LIKE', "%{$search}%")
                  ->orWhere('code_barres', $search);
            });
        }

        $products = $query->get();
        $moyenPaiements = MoyenPaiement::all();

        return view('pos.vente', compact('categories', 'products', 'moyenPaiements'));
    }

    public function search(Request $request)
    {
        $search = $request->search;
        $product = Produit::where('code_barres', $search)->first();
        
        if ($product) {
            return response()->json([
                'success' => true,
                'product' => $product
            ]);
        }

        return response()->json(['success' => false]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'moyen_paiement_id' => 'required|exists:moyen_paiements,id',
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|exists:produits,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        return DB::transaction(function () use ($request) {
            $total = 0;
            foreach ($request->items as $item) {
                $product = Produit::find($item['id']);
                $total += $product->prix_vente * $item['quantity'];
            }

            $vente = Vente::create([
                'numero_recu' => 'REC-' . strtoupper(uniqid()),
                'user_id' => Auth::id(),
                'moyen_paiement_id' => $request->moyen_paiement_id,
                'total' => $total,
            ]);

            foreach ($request->items as $item) {
                $product = Produit::find($item['id']);
                
                DetailVente::create([
                    'vente_id' => $vente->id,
                    'produit_id' => $product->id,
                    'quantite' => $item['quantity'],
                    'prix_unitaire' => $product->prix_vente,
                    'prix_total' => $product->prix_vente * $item['quantity'],
                ]);

                // Update stock
                $product->stock_actuel -= $item['quantity'];
                $product->save();
            }

            return response()->json([
                'success' => true,
                'vente_id' => $vente->id,
                'message' => 'Vente enregistrée avec succès'
            ]);
        });
    }

    public function showReceipt($id)
    {
        $vente = Vente::with(['items.produit', 'user', 'moyenPaiement'])->findOrFail($id);
        return view('pos.recu', compact('vente'));
    }

    public function endOfDay()
    {
        $today = now()->startOfDay();
        $sales = Vente::where('user_id', Auth::id())
            ->where('created_at', '>=', $today)
            ->get();
        
        $totalSold = $sales->sum('total');
        
        return view('pos.fin-journee', compact('totalSold', 'sales'));
    }
}
