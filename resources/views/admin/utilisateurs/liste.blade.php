@extends('admin.structure')

@section('admin_content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Gestion des Utilisateurs</h1>
    <button onclick="document.getElementById('addModal').classList.remove('hidden')" class="bg-blue-600 text-white px-4 py-2 rounded-lg font-bold hover:bg-blue-700 transition-colors">Ajouter un utilisateur</button>
</div>

<div class="bg-white rounded-xl shadow-sm border overflow-hidden">
    <table class="w-full text-left">
        <thead class="bg-gray-50 uppercase text-xs font-bold text-gray-500 border-b">
            <tr>
                <th class="px-6 py-4">Nom</th>
                <th class="px-6 py-4">Nom d'utilisateur</th>
                <th class="px-6 py-4">Rôle</th>
                <th class="px-6 py-4">Statut</th>
                <th class="px-6 py-4">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @foreach($users as $user)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 font-medium">{{ $user->name }}</td>
                <td class="px-6 py-4 text-gray-500 text-sm">{{ $user->username }}</td>
                <td class="px-6 py-4 uppercase text-xs font-black">{{ $user->role }}</td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 rounded text-xs {{ $user->status ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' }}">
                        {{ $user->status ? 'Actif' : 'Bloqué' }}
                    </span>
                </td>
                <td class="px-6 py-4 flex space-x-4">
                    <button class="text-blue-600 hover:text-blue-800">Modifier</button>
                    @if($user->id !== auth()->id())
                    <form action="{{ route('users.destroy', $user->id) }}" method="POST">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-800">Supprimer</button>
                    </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Add Modal -->
<div id="addModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-2xl max-w-md w-full p-8">
        <h3 class="text-xl font-bold mb-6">Ajouter un collaborateur</h3>
        <form action="{{ route('users.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nom Complet</label>
                <input type="text" name="name" required class="w-full border-gray-300 rounded-md">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nom d'utilisateur (Login)</label>
                <input type="text" name="username" required class="w-full border-gray-300 rounded-md">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Téléphone</label>
                <input type="text" name="phone" class="w-full border-gray-300 rounded-md">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Rôle</label>
                <select name="role" class="w-full border-gray-300 rounded-md">
                    <option value="caissier">Caissier</option>
                    <option value="admin">Administrateur</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Mot de passe</label>
                <input type="password" name="password" required class="w-full border-gray-300 rounded-md">
            </div>
            <div class="flex justify-end space-x-4 pt-4">
                <button type="button" onclick="document.getElementById('addModal').classList.add('hidden')" class="px-4 py-2 border rounded-lg">Annuler</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg font-bold">Créer le compte</button>
            </div>
        </form>
    </div>
</div>
@endsection
