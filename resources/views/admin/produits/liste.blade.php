@extends('admin.structure')

@section('admin_content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Gestion des Produits</h1>
    <a href="{{ route('products.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg font-bold hover:bg-blue-700 transition-colors">Ajouter un produit</a>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden border">
    <div class="p-4 border-b">
        <form action="{{ route('products.index') }}" method="GET" class="flex items-center space-x-4">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher un produit..." class="flex-1 border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
            <button type="submit" class="bg-gray-100 px-4 py-2 rounded-lg hover:bg-gray-200">Filtrer</button>
        </form>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gray-50 uppercase text-xs font-bold text-gray-500 border-b">
                <tr>
                    <th class="px-6 py-4">Nom</th>
                    <th class="px-6 py-4">Catégorie</th>
                    <th class="px-6 py-4 text-right">Prix Vente</th>
                    <th class="px-6 py-4 text-center">Stock Actuel</th>
                    <th class="px-6 py-4">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach($produits as $p)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 font-medium">{{ $p->nom }}</td>
                    <td class="px-6 py-4 text-gray-500">{{ $p->category->name ?? 'N/A' }}</td>
                    <td class="px-6 py-4 text-right font-bold">{{ number_format($p->prix_vente, 0, ',', ' ') }} F</td>
                    <td class="px-6 py-4 text-center">
                        <span class="px-3 py-1 rounded-full text-xs font-bold {{ $p->stock_actuel <= $p->seuil_alerte ? 'bg-red-100 text-red-600' : 'bg-green-100 text-green-600' }}">
                            {{ $p->stock_actuel }}
                        </span>
                    </td>
                    <td class="px-6 py-4 flex space-x-2">
                        <a href="{{ route('products.edit', $p->id) }}" class="text-blue-600 hover:text-blue-800">Modifier</a>
                        <form action="{{ route('products.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Supprimer ce produit ?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800">Supprimer</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t">
        {{ $produits->links() }}
    </div>
</div>
@endsection
