<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produit;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Produit::with('category');
        if ($request->has('search')) {
            $query->where('nom', 'LIKE', "%{$request->search}%")
                  ->orWhere('code_barres', $request->search);
        }
        $produits = $query->paginate(15);
        return view('admin.produits.liste', compact('produits'));
    }

    public function create()
    {
        $categories = \App\Models\Categorie::all();
        return view('admin.produits.creer', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'prix_achat' => 'required|numeric|min:0',
            'prix_vente' => 'required|numeric|min:0',
            'stock_initial' => 'required|integer|min:0',
            'seuil_alerte' => 'required|integer|min:0',
            'fournisseur' => 'nullable|string|max:255',
            'telephone_fournisseur' => 'nullable|string|max:20',
            'code_barres' => 'nullable|string|unique:produits,code_barres',
        ]);

        $data['stock_actuel'] = $data['stock_initial'];
        Produit::create($data);

        return redirect()->route('products.index')->with('success', 'Produit ajouté avec succès.');
    }

    public function edit(Produit $produit)
    {
        $categories = \App\Models\Categorie::all();
        return view('admin.produits.modifier', compact('produit', 'categories'));
    }

    public function update(Request $request, Produit $produit)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'prix_achat' => 'required|numeric|min:0',
            'prix_vente' => 'required|numeric|min:0',
            'stock_actuel' => 'required|integer|min:0',
            'seuil_alerte' => 'required|integer|min:0',
            'fournisseur' => 'nullable|string|max:255',
            'telephone_fournisseur' => 'nullable|string|max:20',
            'code_barres' => 'nullable|string|unique:produits,code_barres,' . $produit->id,
        ]);

        $produit->update($data);

        return redirect()->route('products.index')->with('success', 'Produit mis à jour.');
    }

    public function destroy(Produit $produit)
    {
        $produit->delete();
        return redirect()->route('products.index')->with('success', 'Produit supprimé.');
    }
}
