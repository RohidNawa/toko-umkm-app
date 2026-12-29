<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Invoice Toko {{ $order->order_number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; margin: 0; padding: 24px; }
        .header { width: 100%; border-bottom: 2px solid #0f172a; padding-bottom: 12px; margin-bottom: 20px; }
        .store-name { font-size: 18px; font-weight: bold; color: #059669; }
        .sub { font-size: 10px; color: #64748b; }
        .meta { width: 100%; margin-bottom: 18px; }
        .meta td { vertical-align: top; width: 50%; }
        .label { font-size: 9px; text-transform: uppercase; color: #64748b; font-weight: bold; margin-bottom: 3px; }
        table.items { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        table.items th { background: #059669; color: #fff; padding: 8px; text-align: left; font-size: 10px; text-transform: uppercase; }
        table.items td { padding: 8px; border-bottom: 1px solid #e2e8f0; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        table.totals { width: 45%; margin-left: auto; border-collapse: collapse; }
        table.totals td { padding: 5px 8px; }
        .grand td { font-size: 12px; font-weight: bold; border-top: 2px solid #0f172a; color: #0f172a; padding-top: 8px; }
        .footer { margin-top: 28px; border-top: 1px solid #e2e8f0; padding-top: 8px; font-size: 9px; color: #64748b; text-align: center; }
    </style>
</head>
<body>
    <table class="header">
        <tr>
            <td>
                <div class="store-name">{{ $order->store->name }}</div>
                <div class="sub">{{ $order->store->address ?? '-' }} | Telp: {{ $order->store->phone ?? '-' }}</div>
            </td>
            <td class="text-right">
                <div style="font-size: 14px; font-weight: bold;">FAKTUR PENJUALAN TOKO</div>
                <div class="sub">No. Pesanan: <strong>{{ $order->order_number }}</strong></div>
                <div class="sub">TokoKita Marketplace UMKM</div>
            </td>
        </tr>
    </table>

    <table class="meta">
        <tr>
            <td>
                <div class="label">Pembeli / Penerima</div>
                <strong>{{ $order->shipping_recipient_name }}</strong> ({{ $order->shipping_phone }})<br>
                {{ $order->shipping_detail_address }}, {{ $order->shipping_district }}<br>
                {{ $order->shipping_city_name }}, {{ $order->shipping_province }} {{ $order->shipping_postal_code }}
            </td>
            <td class="text-right">
                <div class="label">Detail Pengiriman</div>
                Tanggal: {{ $order->created_at?->format('d M Y, H:i') ?? '-' }} WIB<br>
                Kurir: {{ $order->courier_name ?? '-' }}<br>
                Resi: <strong>{{ $order->shipment?->tracking_number ?? 'Belum diinput' }}</strong>
            </td>
        </tr>
    </table>

    <table class="items">
        <thead>
            <tr>
                <th>Produk</th>
                <th>Varian</th>
                <th class="text-center">Qty</th>
                <th class="text-right">Harga Satuan</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->items as $item)
                <tr>
                    <td><strong>{{ $item->product_name_snapshot }}</strong></td>
                    <td>{{ $item->variant_snapshot ?: '-' }}</td>
                    <td class="text-center">{{ $item->qty }}</td>
                    <td class="text-right">Rp {{ number_format((float) $item->unit_price_snapshot, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format((float) $item->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals">
        <tr>
            <td>Subtotal Produk</td>
            <td class="text-right">Rp {{ number_format((float) $order->subtotal, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Ongkos Kirim</td>
            <td class="text-right">Rp {{ number_format((float) $order->shipping_cost, 0, ',', '.') }}</td>
        </tr>
        <tr class="grand">
            <td>Total Tagihan</td>
            <td class="text-right">Rp {{ number_format((float) $order->subtotal + (float) $order->shipping_cost, 0, ',', '.') }}</td>
        </tr>
    </table>

    <div class="footer">
        Dicetak oleh {{ $order->store->name }} melalui TokoKita pada {{ now()->format('d M Y H:i') }} WIB.
    </div>
</body>
</html>
