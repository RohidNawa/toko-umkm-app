<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $order->order_number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; margin: 0; padding: 24px; }
        .header { width: 100%; border-bottom: 2px solid #059669; padding-bottom: 12px; margin-bottom: 20px; }
        .brand { font-size: 20px; font-weight: bold; color: #059669; }
        .brand-sub { font-size: 10px; color: #64748b; }
        .badge { display: inline-block; padding: 4px 10px; border-radius: 4px; font-size: 10px; font-weight: bold; background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
        .badge-unpaid { background: #fef2f2; color: #b91c1c; border-color: #fecaca; }
        .meta-table { width: 100%; margin-bottom: 20px; }
        .meta-table td { vertical-align: top; width: 50%; padding: 4px 0; }
        .box-title { font-size: 10px; text-transform: uppercase; color: #64748b; font-weight: bold; margin-bottom: 4px; }
        .items-table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        .items-table th { background: #0f172a; color: #ffffff; padding: 8px; text-align: left; font-size: 10px; text-transform: uppercase; }
        .items-table td { padding: 8px; border-bottom: 1px solid #e2e8f0; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .totals-table { width: 45%; margin-left: auto; border-collapse: collapse; }
        .totals-table td { padding: 6px 8px; }
        .grand-total td { font-size: 13px; font-weight: bold; border-top: 2px solid #0f172a; color: #059669; padding-top: 8px; }
        .footer { margin-top: 32px; padding-top: 10px; border-top: 1px solid #e2e8f0; font-size: 9px; color: #64748b; text-align: center; }
    </style>
</head>
<body>
    <table class="header">
        <tr>
            <td>
                <div class="brand">TokoKita</div>
                <div class="brand-sub">Marketplace Produk UMKM Nusantara</div>
            </td>
            <td class="text-right">
                <div style="font-size: 15px; font-weight: bold; margin-bottom: 4px;">FAKTUR PENJUALAN</div>
                <div class="brand-sub" style="margin-bottom: 6px;">No. Invoice: <strong>{{ $order->order_number }}</strong></div>
                <span class="badge {{ $paymentLabel === 'LUNAS' ? '' : 'badge-unpaid' }}">{{ $paymentLabel }}</span>
            </td>
        </tr>
    </table>

    <table class="meta-table">
        <tr>
            <td>
                <div class="box-title">Diterbitkan Oleh (Toko)</div>
                <strong>{{ $order->store->name }}</strong><br>
                {{ $order->store->address ?? '-' }}<br>
                Telp: {{ $order->store->phone ?? '-' }}
            </td>
            <td>
                <div class="box-title">Tujuan Pengiriman</div>
                <strong>{{ $order->shipping_recipient_name }}</strong> ({{ $order->shipping_phone }})<br>
                {{ $order->shipping_detail_address }}, {{ $order->shipping_district }}<br>
                {{ $order->shipping_city_name }}, {{ $order->shipping_province }} {{ $order->shipping_postal_code }}
            </td>
        </tr>
        <tr>
            <td style="padding-top: 10px;">
                <div class="box-title">Tanggal Pesanan</div>
                {{ $order->created_at?->format('d M Y, H:i') ?? '-' }} WIB
            </td>
            <td style="padding-top: 10px;">
                <div class="box-title">Kurir &amp; Nomor Resi</div>
                {{ $order->courier_name ?? '-' }}
                @if ($order->shipment?->tracking_number)
                    (Resi: <strong>{{ $order->shipment->tracking_number }}</strong>)
                @endif
            </td>
        </tr>
    </table>

    <table class="items-table">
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

    <table class="totals-table">
        <tr>
            <td>Subtotal Produk</td>
            <td class="text-right">Rp {{ number_format((float) $order->subtotal, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Ongkos Kirim ({{ $order->courier_name ?? '-' }})</td>
            <td class="text-right">Rp {{ number_format((float) $order->shipping_cost, 0, ',', '.') }}</td>
        </tr>
        <tr class="grand-total">
            <td>Total Pembayaran</td>
            <td class="text-right">Rp {{ number_format((float) $order->subtotal + (float) $order->shipping_cost, 0, ',', '.') }}</td>
        </tr>
    </table>

    <div class="footer">
        Dokumen ini merupakan bukti transaksi sah yang diterbitkan secara otomatis oleh TokoKita pada {{ now()->format('d M Y H:i') }} WIB.
    </div>
</body>
</html>
