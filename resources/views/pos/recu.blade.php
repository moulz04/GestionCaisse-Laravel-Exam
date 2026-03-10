<!DOCTYPE html>
<html>
<head>
    <title>Reçu {{ $vente->numero_recu }}</title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; width: 80mm; margin: 0 auto; padding: 10px; font-size: 14px; }
        .text-center { text-align: center; }
        .divider { border-bottom: 1px dashed #000; margin: 10px 0; }
        .flex { display: flex; justify-content: space-between; }
        .bold { font-weight: bold; }
        @media print {
            body { width: 100%; padding: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="no-print">
        <button onclick="window.close()">Fermer</button>
    </div>
    <div class="text-center">
        <h2 style="margin: 0;">SYSTÈME DE CAISSE</h2>
        <p>Cité des Commerçants</p>
        <p>Tél: +221 77 000 00 00</p>
    </div>

    <div class="divider"></div>

    <p>Reçu: {{ $vente->numero_recu }}</p>
    <p>Date: {{ $vente->created_at->format('d/m/Y H:i') }}</p>
    <p>Caissier: {{ $vente->user->name }}</p>

    <div class="divider"></div>

    @foreach($vente->items as $item)
    <div class="flex">
        <span>{{ $item->produit->nom }} x{{ $item->quantite }}</span>
        <span>{{ number_format($item->prix_total, 0, ',', ' ') }} F</span>
    </div>
    @endforeach

    <div class="divider"></div>

    <div class="flex bold" style="font-size: 18px;">
        <span>TOTAL</span>
        <span>{{ number_format($vente->total, 0, ',', ' ') }} F</span>
    </div>

    <div class="divider"></div>

    <p>Mode: {{ $vente->moyenPaiement->nom }}</p>

    <div class="text-center" style="margin-top: 20px;">
        <p>Merci de votre visite !</p>
        <p>A bientôt</p>
    </div>
</body>
</html>
