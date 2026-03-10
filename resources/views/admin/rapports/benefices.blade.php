@extends('admin.structure')

@section('admin_content')
<h1 class="text-2xl font-bold text-gray-800 mb-6">Analyse des Bénéfices</h1>

<div class="bg-white rounded-xl shadow-sm border p-6 mb-8">
    <form action="{{ route('reports.benefits') }}" method="GET" class="flex items-center space-x-4">
        <div>
            <label class="block text-xs uppercase text-gray-400 font-bold mb-1">Période</label>
            <div class="flex items-center space-x-2">
                <input type="date" name="start_date" value="{{ $start }}" class="border-gray-300 rounded-md">
                <span>à</span>
                <input type="date" name="end_date" value="{{ $end }}" class="border-gray-300 rounded-md">
            </div>
        </div>
        <div class="flex items-end">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg font-bold">Calculer</button>
        </div>
    </form>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white p-6 rounded-xl shadow-sm border">
        <p class="text-gray-400 text-sm uppercase font-bold mb-2">Chiffre d'Affaires</p>
        <p class="text-3xl font-black text-gray-800">{{ number_format($ca, 0, ',', ' ') }} F</p>
    </div>
    <div class="bg-white p-6 rounded-xl shadow-sm border">
        <p class="text-gray-400 text-sm uppercase font-bold mb-2">Coût Total (Achat)</p>
        <p class="text-3xl font-black text-red-600">{{ number_format($coutTotal, 0, ',', ' ') }} F</p>
    </div>
    <div class="bg-blue-600 p-6 rounded-xl shadow-lg text-white">
        <p class="opacity-80 text-sm uppercase font-bold mb-2">Bénéfice Net</p>
        <p class="text-3xl font-black">{{ number_format($benefice, 0, ',', ' ') }} F</p>
        <p class="text-xs mt-2 opacity-60">Marge: {{ $ca > 0 ? number_format(($benefice / $ca) * 100, 1) : 0 }}%</p>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border overflow-hidden">
    <h3 class="p-6 font-bold border-b">Détails des transactions sur la période</h3>
    <table class="w-full text-left">
        <thead class="bg-gray-50 uppercase text-xs font-bold text-gray-500 border-b">
            <tr>
                <th class="px-6 py-4">Reçu</th>
                <th class="px-6 py-4">Date</th>
                <th class="px-6 py-4 text-right">CA</th>
                <th class="px-6 py-4 text-right text-red-400">Coût</th>
                <th class="px-6 py-4 text-right text-blue-600">Bénéfice</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @foreach($ventes as $v)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 font-medium">{{ $v->numero_recu }}</td>
                <td class="px-6 py-4 text-gray-500 text-sm">{{ $v->created_at->format('d/m/Y H:i') }}</td>
                <td class="px-6 py-4 text-right font-bold">{{ number_format($v->total, 0, ',', ' ') }} F</td>
                <td class="px-6 py-4 text-right opacity-50">{{ number_format($v->items->sum(fn($i) => ($i->produit->prix_achat ?? 0) * $i->quantite), 0, ',', ' ') }} F</td>
                <td class="px-6 py-4 text-right font-bold text-blue-600">
                    {{ number_format($v->total - $v->items->sum(fn($i) => ($i->produit->prix_achat ?? 0) * $i->quantite), 0, ',', ' ') }} F
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
