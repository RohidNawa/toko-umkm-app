<!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8"><title>Invoice Toko {{ $order->order_number }}</title></head>
<body style="font-family: sans-serif; font-size: 12px;">
    <h2>{{ $order->store->name }} — FAKTUR PENJUALAN</h2>
    <p><strong>No. Invoice:</strong> {{ $order->order_number }}</p>
    <p><strong>Kepada:</strong> {{ $order->shipping_recipient_name }} ({{ $order->shipping_phone }})</p>
    <table width="100%" border="1" cellspacing="0" cellpadding="6">
        <thead><tr><th>Produk</th><th>Varian</th><th>Qty</th><th>Subtotal</th></tr></thead>
        <tbody>
            @foreach ($order->items as $item)
                <tr>
                    <td>{{ $item->product_name_snapshot }}</td>
                    <td>{{ $item->variant_snapshot }}</td>
                    <td>{{ $item->qty }}</td>
                    <td>Rp {{ number_format((float) $item->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <p><strong>Total Tagihan:</strong> Rp {{ number_format((float) $order->subtotal + (float) $order->shipping_cost, 0, ',', '.') }}</p>
</body>
</html>
