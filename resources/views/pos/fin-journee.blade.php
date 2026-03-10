@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-12 px-4">
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
        <div class="p-8 bg-blue-600 text-white flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold">Fin de Journée</h1>
                <p class="opacity-80">Rapport de session pour {{ Auth::user()->name }}</p>
            </div>
            <div class="text-right">
                <p class="text-sm uppercase tracking-widest opacity-80">Somme Totale Vendue</p>
                <p class="text-4xl font-black">{{ number_format($totalSold, 0, ',', ' ') }} F</p>
            </div>
        </div>

        <div class="p-8">
            <h2 class="text-xl font-bold mb-6 text-gray-800">Détails des ventes d'aujourd'hui</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-gray-400 border-b">
                            <th class="py-4 font-medium">Numéro Reçu</th>
                            <th class="py-4 font-medium">Heure</th>
                            <th class="py-4 font-medium">Mode</th>
                            <th class="py-4 font-medium text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sales as $sale)
                        <tr class="border-b hover:bg-gray-50 transition-colors">
                            <td class="py-4 font-medium">{{ $sale->numero_recu }}</td>
                            <td class="py-4 text-gray-500">{{ $sale->created_at->format('H:i:s') }}</td>
                            <td class="py-4">
                                <span class="px-3 py-1 bg-gray-100 rounded-full text-xs font-bold text-gray-600 uppercase">{{ $sale->moyenPaiement->nom }}</span>
                            </td>
                            <td class="py-4 text-right font-bold">{{ number_format($sale->total, 0, ',', ' ') }} F</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="py-12 text-center text-gray-400 italic">Aucune vente effectuée aujourd'hui.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="p-8 bg-gray-50 border-t flex justify-end">
            <button onclick="window.print()" class="bg-gray-800 text-white px-6 py-2 rounded-lg hover:bg-gray-900 transition-all font-bold">Imprimer le rapport</button>
        </div>
    </div>
</div>
@endsection
