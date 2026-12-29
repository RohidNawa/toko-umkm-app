<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Label Pengiriman {{ $order->order_number }}</title>
    <style>
        @page { margin: 12px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 9px; color: #0f172a; margin: 0; padding: 0; }
        .card { border: 2px solid #0f172a; padding: 10px; }
        .header { width: 100%; border-bottom: 1.5px solid #0f172a; padding-bottom: 6px; margin-bottom: 8px; }
        .brand { font-size: 13px; font-weight: bold; color: #059669; }
        .courier { font-size: 12px; font-weight: bold; text-align: right; text-transform: uppercase; }
        .order-no { font-size: 10px; font-weight: bold; background: #f1f5f9; padding: 4px 6px; border: 1px solid #cbd5e1; margin-bottom: 8px; text-align: center; }
        .section { margin-bottom: 8px; padding-bottom: 6px; border-bottom: 1px dashed #94a3b8; }
        .section-title { font-size: 8px; font-weight: bold; text-transform: uppercase; color: #475569; margin-bottom: 2px; }
        .items { font-size: 8.5px; line-height: 1.4; }
    </style>
</head>
<body>
    <div class="card">
        <table class="header">
            <tr>
                <td class="brand">TokoKita</td>
                <td class="courier">{{ $order->courier_name ?? 'KURIR' }}</td>
            </tr>
        </table>

        <div class="order-no">
            NO. PESANAN: {{ $order->order_number }}
            @if ($order->shipment?->tracking_number)
                <br>RESI: {{ $order->shipment->tracking_number }}
            @endif
        </div>

        <div class="section">
            <div class="section-title">Penerima</div>
            <strong>{{ $order->shipping_recipient_name }}</strong> ({{ $order->shipping_phone }})<br>
            {{ $order->shipping_detail_address }}, {{ $order->shipping_district }},<br>
            {{ $order->shipping_city_name }}, {{ $order->shipping_province }} {{ $order->shipping_postal_code }}
        </div>

        <div class="section">
            <div class="section-title">Pengirim</div>
            <strong>{{ $order->store->name }}</strong> ({{ $order->store->phone ?? '-' }})<br>
            {{ $order->store->address ?? '-' }}
        </div>

        <div>
            <div class="section-title">Daftar Isi Paket</div>
            <div class="items">
                @foreach ($order->items as $item)
                    &bull; {{ $item->product_name_snapshot }}
                    @if ($item->variant_snapshot) ({{ $item->variant_snapshot }}) @endif
                    &mdash; <strong>{{ $item->qty }}x</strong><br>
                @endforeach
            </div>
        </div>
    </div>
</body>
</html>
