@extends('admin.structure')

@section('admin_content')
<h1 class="text-2xl font-bold text-gray-800 mb-6">Réinitialisation du Système</h1>

<div class="grid grid-cols-1 md:grid-cols-3 gap-8">
    <!-- Option 1: Transactions Only -->
    <div class="bg-white p-8 rounded-2xl shadow-sm border border-orange-100 flex flex-col items-center text-center">
        <div class="w-16 h-16 bg-orange-100 text-orange-600 rounded-full flex items-center justify-center mb-6">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <h3 class="text-xl font-bold mb-2">Vider l'historique</h3>
        <p class="text-gray-500 mb-8">Supprime uniquement toutes les transactions et reçus. Conserve les produits, catégories et utilisateurs.</p>
        <form action="{{ route('system.reset-transactions') }}" method="POST" onsubmit="return confirm('Êtes-vous sûr ? Cette action est irréversible.')" class="mt-auto w-full">
            @csrf
            <button type="submit" class="w-full bg-orange-600 text-white py-3 rounded-xl font-bold hover:bg-orange-700 transition-colors">Réinitialiser les ventes</button>
        </form>
    </div>

    <!-- Option 2: Products & Categories -->
    <div class="bg-white p-8 rounded-2xl shadow-sm border border-red-100 flex flex-col items-center text-center">
        <div class="w-16 h-16 bg-red-100 text-red-600 rounded-full flex items-center justify-center mb-6">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
        </div>
        <h3 class="text-xl font-bold mb-2">Vider le catalogue</h3>
        <p class="text-gray-500 mb-8">Supprime tous les produits et catégories. Supprime également l'historique des ventes.</p>
        <form action="{{ route('system.reset-products') }}" method="POST" onsubmit="return confirm('Êtes-vous sûr ? Tous vos produits seront supprimés.')" class="mt-auto w-full">
            @csrf
            <button type="submit" class="w-full bg-red-600 text-white py-3 rounded-xl font-bold hover:bg-red-700 transition-colors">Réinitialiser le catalogue</button>
        </form>
    </div>

    <!-- Option 3: Full Reset -->
    <div class="bg-white p-8 rounded-2xl shadow-sm border border-red-200 bg-red-50 flex flex-col items-center text-center">
        <div class="w-16 h-16 bg-red-600 text-white rounded-full flex items-center justify-center mb-6 shadow-lg">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        </div>
        <h3 class="text-xl font-bold mb-2">Remise à zéro totale</h3>
        <p class="text-gray-900 font-bold mb-8">EFFACE TOUTES LES DONNÉES DU SYSTÈME.</p>
        <form action="{{ route('system.reset-all') }}" method="POST" onsubmit="return confirm('DANGER: Cette action effacera TOUT (ventes, produits, utilisateurs). Continuer ?')" class="mt-auto w-full">
            @csrf
            <button type="submit" class="w-full bg-red-900 text-white py-3 rounded-xl font-bold hover:bg-black transition-colors">RÉINITIALISATION TOTALE</button>
        </form>
    </div>
</div>
@endsection
