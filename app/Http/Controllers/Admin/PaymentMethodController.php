<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MoyenPaiement;
use Illuminate\Http\Request;

class PaymentMethodController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $methods = MoyenPaiement::all();
        return view('admin.moyens_paiement.liste', compact('methods'));
    }

    public function store(Request $request)
    {
        $request->validate(['nom' => 'required|string|max:255']);
        MoyenPaiement::create(['nom' => $request->nom]);
        return redirect()->route('payment-methods.index')->with('success', 'Moyen de paiement ajouté.');
    }

    public function destroy(MoyenPaiement $paymentMethod)
    {
        $paymentMethod->delete();
        return redirect()->route('payment-methods.index')->with('success', 'Moyen de paiement supprimé.');
    }
}
