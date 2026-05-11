<!DOCTYPE html>
<html dir="ltr" lang="fr">
<head>
    <meta charset="utf-8">
    <title>Facture {{ $invoice->invoice_number }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 13px;
            color: #1a2a44;
            background: #fff;
            direction: ltr;
        }
        .invoice {
            padding: 40px;
            max-width: 800px;
            margin: 0 auto;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 3px solid #FFC726;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .brand h1 {
            font-size: 22px;
            color: #0a1228;
            margin-bottom: 4px;
        }
        .brand p {
            font-size: 11px;
            color: #8a93b5;
            letter-spacing: 2px;
            text-transform: uppercase;
        }
        .invoice-meta {
            text-align: right;
        }
        .invoice-meta h2 {
            font-size: 24px;
            color: #FFC726;
            margin-bottom: 6px;
        }
        .invoice-meta p {
            font-size: 12px;
            color: #6b7b9a;
            line-height: 1.6;
        }
        .section {
            margin-bottom: 24px;
        }
        .section-title {
            font-size: 14px;
            font-weight: 700;
            color: #0a1228;
            border-bottom: 1px solid #e2e6f0;
            padding-bottom: 6px;
            margin-bottom: 12px;
        }
        .info-grid {
            display: flex;
            gap: 40px;
        }
        .info-grid .col {
            flex: 1;
        }
        .info-grid p {
            line-height: 1.8;
            color: #3d4860;
        }
        .info-grid strong {
            color: #0a1228;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }
        thead th {
            background: #0a1228;
            color: #fff;
            padding: 10px 14px;
            font-size: 12px;
            font-weight: 600;
            text-align: left;
        }
        tbody td {
            padding: 10px 14px;
            border-bottom: 1px solid #e9ecf3;
            font-size: 13px;
        }
        tbody tr:nth-child(even) {
            background: #f8f9fc;
        }
        .totals {
            margin-top: 20px;
            text-align: right;
        }
        .totals table {
            width: 280px;
            margin-left: auto;
        }
        .totals td {
            padding: 6px 14px;
            border: none;
        }
        .totals .total-row td {
            font-size: 18px;
            font-weight: 700;
            color: #FFC726;
            border-top: 2px solid #0a1228;
            padding-top: 10px;
        }
        .footer {
            margin-top: 40px;
            padding-top: 16px;
            border-top: 1px solid #e2e6f0;
            text-align: center;
            color: #8a93b5;
            font-size: 11px;
        }
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
            background: rgba(58,210,159,0.15);
            color: #2d9d7a;
        }
    </style>
</head>
<body>
<div class="invoice">
    <div class="header">
        <div class="brand">
            <h1>Electric Lovers</h1>
            <p>ELECTRIC LOVERS</p>
        </div>
        <div class="invoice-meta">
            <h2>FACTURE</h2>
            <p>
                <strong>{{ $invoice->invoice_number }}</strong><br>
                Date: {{ $invoice->generated_at->format('d/m/Y') }}<br>
                Commande: {{ $order->order_number }}
            </p>
        </div>
    </div>

    <div class="section">
        <div class="section-title">Informations du client</div>
        <div class="info-grid">
            <div class="col">
                <p>
                    <strong>Nom:</strong> {{ $order->full_name }}<br>
                    <strong>Téléphone:</strong> {{ $order->phone }}<br>
                    @if($order->email)<strong>Email:</strong> {{ $order->email }}<br>@endif
                </p>
            </div>
            <div class="col">
                <p>
                    <strong>Adresse:</strong> {{ $order->address }}<br>
                    @if($order->city)<strong>Ville:</strong> {{ $order->city }}<br>@endif
                    <strong>Paiement:</strong> <span class="badge">Paiement à la livraison</span>
                </p>
            </div>
        </div>
    </div>

    <div class="section">
        <div class="section-title">Détails de la commande</div>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Produit</th>
                    <th>Qté</th>
                    <th>Prix unitaire</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>{{ $order->product?->name['fr'] ?? '—' }}</td>
                    <td>{{ $order->quantity }}</td>
                    <td>{{ $order->unit_price }} {{ $order->currency }}</td>
                    <td style="font-weight:600">{{ $order->total_price }} {{ $order->currency }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="totals">
        <table>
            <tr>
                <td>Sous-total</td>
                <td>{{ $order->total_price }} {{ $order->currency }}</td>
            </tr>
            <tr>
                <td>Livraison</td>
                <td>Gratuite</td>
            </tr>
            <tr class="total-row">
                <td>TOTAL</td>
                <td>{{ $order->total_price }} {{ $order->currency }}</td>
            </tr>
        </table>
    </div>

    <div class="footer">
        Merci pour votre confiance — Electric Lovers<br>
        contact@electric-lovers.com · +212 6 00 00 00 00
    </div>
</div>
</body>
</html>
