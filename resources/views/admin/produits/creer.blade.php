@extends('admin.structure')

@section('admin_content')
<div class="max-w-3xl" x-data="form()">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Ajouter un nouveau produit</h1>

    <div class="bg-white rounded-xl shadow-sm border p-8">
        <form action="{{ route('products.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-2 gap-6">
                <div class="col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nom du produit</label>
                    <input type="text" name="nom" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Catégorie</label>
                    <select name="category_id" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Sans catégorie</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Code-barres</label>
                    <input type="text" name="code_barres" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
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
                    <label class="block text-sm font-medium text-gray-700 mb-1">Stock Initial</label>
                    <input type="number" name="stock_initial" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Seuil d'alerte</label>
                    <input type="number" name="seuil_alerte" value="5" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Fournisseur</label>
                    <input type="text" name="fournisseur" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Téléphone Fournisseur</label>
                    <input type="text" name="telephone_fournisseur" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>

            <div class="mt-8 flex justify-end space-x-4">
                <a href="{{ route('products.index') }}" class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">Annuler</a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg font-bold hover:bg-blue-700">Enregistrer</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('form', () => ({
            purchasePrice: 0,
            sellingPrice: 0,
            margin: 0,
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
