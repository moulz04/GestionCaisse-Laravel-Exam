<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Vente;
use App\Models\DetailVente;
use App\Models\Produit;
use App\Models\User;
use App\Models\MoyenPaiement;

class ReportController extends Controller
{
    public function salesHistory(Request $request)
    {
        $query = Vente::with(['user', 'moyenPaiement']);

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        } else {
            $query->whereDate('created_at', now()->toDateString());
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('moyen_paiement_id')) {
            $query->where('moyen_paiement_id', $request->moyen_paiement_id);
        }

        if ($request->filled('numero_recu')) {
            $query->where('numero_recu', 'LIKE', "%{$request->numero_recu}%");
        }

        $ventes = $query->latest()->get();
        $users = User::all();
        $moyenPaiements = MoyenPaiement::all();

        // Top products
        $topLimit = $request->get('top_limit', 5);
        $topProducts = DetailVente::select('produit_id', DB::raw('SUM(quantite) as total_qty'))
            ->groupBy('produit_id')
            ->orderByDesc('total_qty')
            ->with('produit')
            ->limit($topLimit)
            ->get();

        return view('admin.rapports.ventes', compact('ventes', 'users', 'moyenPaiements', 'topProducts'));
    }

    public function benefits(Request $request)
    {
        $start = $request->get('start_date', now()->toDateString());
        $end = $request->get('end_date', now()->toDateString());

        $details = DetailVente::whereBetween('created_at', [$start . ' 00:00:00', $end . ' 23:59:59'])
            ->with('produit')
            ->get();

        $ca = $details->sum('prix_total');
        $coutTotal = $details->sum(function($item) {
            return $item->prix_unitaire_achat * $item->quantite; // Wait, I need to store purchase price at time of sale? Or use current?
            // Actually, for simple logic, use current produit->prix_achat
            return $item->produit->prix_achat * $item->quantite;
        });

        $benefice = $ca - $coutTotal;

        $ventes = Vente::whereBetween('created_at', [$start . ' 00:00:00', $end . ' 23:59:59'])
            ->with(['user', 'moyenPaiement'])
            ->latest()
            ->get();

        return view('admin.rapports.benefices', compact('ca', 'coutTotal', 'benefice', 'ventes', 'start', 'end'));
    }
}
