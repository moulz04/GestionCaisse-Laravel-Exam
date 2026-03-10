@extends('admin.structure')

@section('admin_content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Moyens de Paiement</h1>
    <button onclick="document.getElementById('addModal').classList.remove('hidden')" class="bg-blue-600 text-white px-4 py-2 rounded-lg font-bold hover:bg-blue-700 transition-colors">Ajouter un moyen</button>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($methods as $m)
    <div class="bg-white p-6 rounded-xl shadow-sm border flex justify-between items-center">
        <div>
            <h3 class="font-bold text-lg text-gray-800">{{ $m->nom }}</h3>
            <p class="text-sm text-gray-400 uppercase tracking-widest">Actif</p>
        </div>
        <form action="{{ route('payment-methods.destroy', $m->id) }}" method="POST">
            @csrf @method('DELETE')
            <button type="submit" class="p-2 border border-red-100 rounded-lg text-red-500 hover:bg-red-50 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
            </button>
        </form>
    </div>
    @endforeach
</div>

<!-- Add Modal -->
<div id="addModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-2xl max-w-sm w-full p-8 text-center">
        <h3 class="text-xl font-bold mb-6">Nouveau moyen de paiement</h3>
        <form action="{{ route('payment-methods.store') }}" method="POST">
            @csrf
            <div class="mb-6">
                <input type="text" name="nom" placeholder="Ex: Wave, Orange Money..." required class="w-full border-gray-300 rounded-md p-3 text-center">
            </div>
            <div class="flex space-x-4">
                <button type="button" onclick="document.getElementById('addModal').classList.add('hidden')" class="flex-1 px-4 py-2 border rounded-lg">Annuler</button>
                <button type="submit" class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg font-bold">Ajouter</button>
            </div>
        </form>
    </div>
</div>
@endsection
