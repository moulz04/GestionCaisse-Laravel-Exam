@extends('admin.structure')

@section('admin_content')
<h1 class="text-2xl font-bold text-gray-800 mb-6">Historique des Ventes</h1>

<div class="grid grid-cols-1 lg:grid-cols-4 gap-6 mb-8">
    <div class="lg:col-span-3">
        <div class="bg-white rounded-xl shadow-sm border p-6">
            <h3 class="font-bold mb-4">Filtres</h3>
            <form action="{{ route('reports.sales') }}" method="GET" class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-xs uppercase text-gray-400 font-bold mb-1">Date début</label>
                    <input type="date" name="start_date" value="{{ request('start_date', now()->toDateString()) }}" class="w-full border-gray-300 rounded-md shadow-sm">
                </div>
                <div>
                    <label class="block text-xs uppercase text-gray-400 font-bold mb-1">Date fin</label>
                    <input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full border-gray-300 rounded-md shadow-sm">
                </div>
                <div>
                    <label class="block text-xs uppercase text-gray-400 font-bold mb-1">Vendeur</label>
                    <select name="user_id" class="w-full border-gray-300 rounded-md shadow-sm">
                        <option value="">Tous</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg font-bold">Filtrer</button>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-xl shadow-sm border mt-6 overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-50 uppercase text-xs font-bold text-gray-500 border-b">
                    <tr>
                        <th class="px-6 py-4">Reçu</th>
                        <th class="px-6 py-4">Vendeur</th>
                        <th class="px-6 py-4">Mode</th>
                        <th class="px-6 py-4 text-right">Total</th>
                        <th class="px-6 py-4 text-center">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($ventes as $v)
                    <tr class="hover:bg-gray-50 cursor-pointer" onclick="window.open('{{ route('pos.receipt', $v->id) }}')">
                        <td class="px-6 py-4 font-medium">{{ $v->numero_recu }}</td>
                        <td class="px-6 py-4 text-gray-500">{{ $v->user->name }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 bg-gray-100 rounded text-xs uppercase font-bold text-gray-600">{{ $v->moyenPaiement->nom }}</span>
                        </td>
                        <td class="px-6 py-4 text-right font-bold text-blue-600">{{ number_format($v->total, 0, ',', ' ') }} F</td>
                        <td class="px-6 py-4 text-center text-gray-400 text-sm">{{ $v->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="p-8 text-center text-gray-400">Aucune vente trouvée.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Stats Sidebar -->
    <div class="space-y-6">
        <div class="bg-white rounded-xl shadow-sm border p-6">
            <h3 class="font-bold mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-yellow-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                Top Produits
            </h3>
            <div class="space-y-4">
                @foreach($topProducts as $tp)
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm font-medium text-gray-800">{{ $tp->produit->nom }}</p>
                        <p class="text-xs text-gray-400">{{ $tp->total_qty }} unités vendues</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <div class="bg-blue-600 rounded-xl shadow-lg p-6 text-white">
            <p class="text-xs uppercase tracking-widest opacity-80 mb-1">Total Ventes</p>
            <p class="text-3xl font-black">{{ number_format($ventes->sum('total'), 0, ',', ' ') }} F</p>
            <p class="text-xs mt-2 opacity-60">{{ $ventes->count() }} transactions</p>
        </div>
    </div>
</div>
@endsection
