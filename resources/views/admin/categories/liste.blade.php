@extends('admin.structure')

@section('admin_content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Gestion des Catégories</h1>
    <button onclick="document.getElementById('addModal').classList.remove('hidden')" class="bg-blue-600 text-white px-4 py-2 rounded-lg font-bold hover:bg-blue-700 transition-colors">Ajouter une catégorie</button>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden border">
    <table class="w-full text-left">
        <thead class="bg-gray-50 uppercase text-xs font-bold text-gray-500 border-b">
            <tr>
                <th class="px-6 py-4">ID</th>
                <th class="px-6 py-4">Nom</th>
                <th class="px-6 py-4 text-center">Nombre de Produits</th>
                <th class="px-6 py-4">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @foreach($categories as $cat)
            <tr class="hover:bg-gray-50 transition-colors">
                <td class="px-6 py-4 text-gray-400">#{{ $cat->id }}</td>
                <td class="px-6 py-4 font-medium">{{ $cat->name }}</td>
                <td class="px-6 py-4 text-center">{{ $cat->produits_count ?? $cat->produits()->count() }}</td>
                <td class="px-6 py-4 flex space-x-2">
                    <button @click="editCategory({{ $cat->id }}, '{{ $cat->name }}')" class="text-blue-600 hover:text-blue-800">Modifier</button>
                    <form action="{{ route('categories.destroy', $cat->id) }}" method="POST" onsubmit="return confirm('Supprimer cette catégorie ?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-800">Supprimer</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Add Modal -->
<div id="addModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-2xl max-w-md w-full p-6">
        <h3 class="text-xl font-bold mb-4">Ajouter une catégorie</h3>
        <form action="{{ route('categories.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nom</label>
                <input type="text" name="name" required class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div class="flex justify-end space-x-4">
                <button type="button" onclick="document.getElementById('addModal').classList.add('hidden')" class="px-4 py-2 border rounded-lg">Annuler</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg">Enregistrer</button>
            </div>
        </form>
    </div>
</div>
@endsection
