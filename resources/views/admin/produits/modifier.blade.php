@extends('admin.structure')

@section('admin_content')
<div class="max-w-3xl" x-data="form()">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Modifier le produit : {{ $produit->nom }}</h1>

    <div class="bg-white rounded-xl shadow-sm border p-8">
        <form action="{{ route('products.update', $produit->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-2 gap-6">
                <div class="col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nom du produit</label>
                    <input type="text" name="nom" value="{{ old('nom', $produit->nom) }}" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Catégorie</label>
                    <select name="category_id" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Sans catégorie</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $produit->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Code-barres</label>
                    <input type="text" name="code_barres" value="{{ old('code_barres', $produit->code_barres) }}" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Prix d'achat</label>
                    <input type="number" step="0.01" name="prix_achat" x-model="purchasePrice" @input="calculateMargin()" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Prix de vente</label>
                    <input type="number" step="0.01" name="prix_vente" x-model="sellingPrice" @input="calculateMargin()" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div class="col-span-2 bg-gray-50 p-4 rounded-lg">
                    <p class="text-sm text-gray-500 uppercase tracking-widest font-bold">Bénéfice estimé</p>
                    <p class="text-2xl font-black text-blue-600" x-text="margin + '%'"></p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Stock Actuel</label>
                    <input type="number" name="stock_actuel" value="{{ old('stock_actuel', $produit->stock_actuel) }}" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Seuil d'alerte</label>
                    <input type="number" name="seuil_alerte" value="{{ old('seuil_alerte', $produit->seuil_alerte) }}" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Fournisseur</label>
                    <input type="text" name="fournisseur" value="{{ old('fournisseur', $produit->fournisseur) }}" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Téléphone Fournisseur</label>
                    <input type="text" name="telephone_fournisseur" value="{{ old('telephone_fournisseur', $produit->telephone_fournisseur) }}" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>

            <div class="mt-8 flex justify-end space-x-4">
                <a href="{{ route('products.index') }}" class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">Annuler</a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg font-bold hover:bg-blue-700">Mettre à jour</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('form', () => ({
            purchasePrice: {{ old('prix_achat', $produit->prix_achat) }},
            sellingPrice: {{ old('prix_vente', $produit->prix_vente) }},
            margin: 0,
            init() {
                this.calculateMargin();
            },
            calculateMargin() {
                if (this.sellingPrice > 0) {
                    this.margin = (((this.sellingPrice - this.purchasePrice) / this.sellingPrice) * 100).toFixed(2);
                } else {
                    this.margin = 0;
                }
            }
        }))
    })
</script>
@endsection
