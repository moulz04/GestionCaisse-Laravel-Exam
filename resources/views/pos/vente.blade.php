@extends('layouts.app')

@section('content')
<div class="flex h-screen bg-gray-100 overflow-hidden" x-data="posSystem()">
    <!-- Left Side: Product Selection -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <!-- Header: Search and Categories -->
        <div class="bg-white p-4 shadow-sm z-10">
            <div class="flex items-center space-x-4 mb-4">
                <div class="relative flex-1">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </span>
                    <input type="text" x-model="searchQuery" @input.debounce.300ms="searchProducts()" class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-gray-50 placeholder-gray-500 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 sm:text-sm" placeholder="Rechercher par nom ou code-barres">
                </div>
                <div class="flex items-center space-x-2">
                    <button @click="currentCategoryId = null" :class="currentCategoryId === null ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700'" class="px-4 py-2 rounded-md text-sm font-medium transition-colors">Tous</button>
                    @foreach($categories as $cat)
                        <button @click="currentCategoryId = {{ $cat->id }}" :class="currentCategoryId === {{ $cat->id }} ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700'" class="px-4 py-2 rounded-md text-sm font-medium transition-colors">{{ $cat->name }}</button>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="flex-1 overflow-y-auto p-4 custom-scrollbar">
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
                <template x-for="product in filteredProducts" :key="product.id">
                    <div @click="addToCart(product)" class="bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow cursor-pointer overflow-hidden border border-gray-100 group">
                        <div class="p-4">
                            <h3 class="font-bold text-gray-800 group-hover:text-blue-600 transition-colors" x-text="product.nom"></h3>
                            <p class="text-sm text-gray-500" x-text="product.category ? product.category.name : 'Sans catégorie'"></p>
                            <div class="mt-2 flex justify-between items-center">
                                <span class="text-blue-600 font-bold" x-text="formatPrice(product.prix_vente)"></span>
                                <span :class="product.stock_actuel <= product.seuil_alerte ? 'text-red-500 bg-red-50' : 'text-green-500 bg-green-50'" class="text-xs px-2 py-1 rounded" x-text="'Stock: ' + product.stock_actuel"></span>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <!-- Right Side: Cart -->
    <div class="w-96 bg-white shadow-xl flex flex-col z-20">
        <div class="p-6 border-b">
            <h2 class="text-xl font-bold text-gray-800">Panier</h2>
            <p class="text-sm text-gray-500">{{ Auth::user()->name }}</p>
        </div>

        <div class="flex-1 overflow-y-auto p-4 space-y-4 custom-scrollbar">
            <template x-if="cart.length === 0">
                <div class="flex flex-col items-center justify-center h-full text-gray-400">
                    <svg class="w-16 h-16 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    <p>Le panier est vide</p>
                </div>
            </template>
            <template x-for="(item, index) in cart" :key="item.id">
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg border border-gray-100">
                    <div class="flex-1">
                        <h4 class="font-medium text-gray-800" x-text="item.nom"></h4>
                        <p class="text-sm text-gray-500" x-text="formatPrice(item.prix_vente)"></p>
                    </div>
                    <div class="flex items-center space-x-3">
                        <div class="flex items-center bg-white border rounded">
                            <button @click="updateQty(index, -1)" class="px-2 py-1 text-gray-500 hover:text-red-500">-</button>
                            <span class="px-2 font-bold" x-text="item.quantity"></span>
                            <button @click="updateQty(index, 1)" class="px-2 py-1 text-gray-500 hover:text-blue-500">+</button>
                        </div>
                        <button @click="removeFromCart(index)" class="text-gray-400 hover:text-red-500 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </div>
                </div>
            </template>
        </div>

        <!-- Cart Footer -->
        <div class="p-6 bg-gray-50 border-t">
            <div class="space-y-2 mb-6">
                <div class="flex justify-between text-gray-600">
                    <span>Sous-total</span>
                    <span x-text="formatPrice(totalPrice())"></span>
                </div>
                <div class="flex justify-between text-2xl font-bold text-gray-800">
                    <span>Total</span>
                    <span x-text="formatPrice(totalPrice())"></span>
                </div>
            </div>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Mode de Paiement</label>
                    <select x-model="paymentMethod" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                        @foreach($moyenPaiements as $mp)
                            <option value="{{ $mp->id }}">{{ $mp->nom }}</option>
                        @endforeach
                    </select>
                </div>
                <button @click="processPayment()" :disabled="cart.length === 0 || isProcessing" class="w-full bg-blue-600 text-white font-bold py-4 rounded-xl shadow-lg hover:bg-blue-700 transition-all transform active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed">
                    <span x-show="!isProcessing">VALIDER LA VENTE</span>
                    <span x-show="isProcessing">Traitement...</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Modals & Notifications -->
    <div x-show="showReceipt" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4" x-cloak>
        <div class="bg-white rounded-xl shadow-2xl max-w-md w-full overflow-hidden">
            <div class="p-6 border-b flex justify-between items-center">
                <h3 class="text-xl font-bold">Vente Réussie</h3>
                <button @click="showReceipt = false" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="p-6 space-y-4">
                <p class="text-center text-gray-600">La vente a été enregistrée avec succès.</p>
                <div class="flex space-x-4">
                    <button @click="printReceipt()" class="flex-1 bg-gray-800 text-white py-2 rounded-lg hover:bg-gray-900 transition-colors">Imprimer Reçu</button>
                    <button @click="showReceipt = false" class="flex-1 border border-gray-300 py-2 rounded-lg hover:bg-gray-50 transition-colors">Nouvelle Vente</button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 5px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
    [x-cloak] { display: none !important; }
</style>

<script>
    function posSystem() {
        return {
            products: @json($products),
            cart: [],
            searchQuery: '',
            currentCategoryId: null,
            paymentMethod: {{ $moyenPaiements->first()->id ?? 'null' }},
            isProcessing: false,
            showReceipt: false,
            lastVenteId: null,

            get filteredProducts() {
                return this.products.filter(p => {
                    const matchCategory = !this.currentCategoryId || p.category_id === this.currentCategoryId;
                    const matchSearch = p.nom.toLowerCase().includes(this.searchQuery.toLowerCase()) || 
                                      (p.code_barres && p.code_barres.includes(this.searchQuery));
                    return matchCategory && matchSearch;
                });
            },

            addToCart(product) {
                if (product.stock_actuel <= 0) {
                    alert('Produit en rupture de stock !');
                    return;
                }
                const existing = this.cart.find(c => c.id === product.id);
                if (existing) {
                    if (existing.quantity >= product.stock_actuel) {
                        alert('Stock insuffisant !');
                        return;
                    }
                    existing.quantity++;
                } else {
                    this.cart.push({ ...product, quantity: 1 });
                }
            },

            updateQty(index, delta) {
                const item = this.cart[index];
                if (delta > 0 && item.quantity >= item.stock_actuel) {
                    alert('Stock insuffisant !');
                    return;
                }
                item.quantity += delta;
                if (item.quantity <= 0) this.removeFromCart(index);
            },

            removeFromCart(index) {
                this.cart.splice(index, 1);
            },

            totalPrice() {
                return this.cart.reduce((sum, item) => sum + (item.prix_vente * item.quantity), 0);
            },

            formatPrice(price) {
                return new Intl.NumberFormat('fr-FR', { style: 'currency', currency: 'XOF' }).format(price);
            },

            async processPayment() {
                this.isProcessing = true;
                try {
                    const response = await fetch('{{ route("pos.store") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            moyen_paiement_id: this.paymentMethod,
                            items: this.cart.map(i => ({ id: i.id, quantity: i.quantity }))
                        })
                    });
                    const res = await response.json();
                    if (res.success) {
                        this.lastVenteId = res.vente_id;
                        this.showReceipt = true;
                        this.cart = [];
                        // Update local stocks
                        this.products = this.products.map(p => {
                            const sold = res.items_stocks?.find(s => s.id === p.id);
                            if (sold) p.stock_actuel = sold.new_stock;
                            return p;
                        });
                        window.location.reload(); // Refresh to get latest stock from DB easily
                    }
                } catch (e) {
                    console.error(e);
                    alert('Erreur lors de la validation');
                } finally {
                    this.isProcessing = false;
                }
            },

            printReceipt() {
                window.open('/vente/receipt/' + this.lastVenteId, '_blank');
            },

            searchProducts() {
                // Barcode auto-add logic
                const search = this.searchQuery;
                const found = this.products.find(p => p.code_barres === search);
                if (found) {
                    this.addToCart(found);
                    this.searchQuery = '';
                }
            }
        }
    }
</script>
@endsection
