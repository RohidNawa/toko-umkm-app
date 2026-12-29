<!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8"><title>Invoice {{ $order->order_number }}</title></head>
<body style="font-family: sans-serif; font-size: 12px;">
    <h2>FAKTUR PENJUALAN — TokoKita ({{ $paymentLabel }})</h2>
    <p><strong>No. Invoice:</strong> {{ $order->order_number }} | <strong>Toko:</strong> {{ $order->store->name }}</p>
    <p><strong>Penerima:</strong> {{ $order->shipping_recipient_name }} ({{ $order->shipping_phone }})</p>
    <table width="100%" border="1" cellspacing="0" cellpadding="6">
        <thead><tr><th>Produk</th><th>Varian</th><th>Qty</th><th>Harga</th><th>Subtotal</th></tr></thead>
        <tbody>
            @foreach ($order->items as $item)
                <tr>
                    <td>{{ $item->product_name_snapshot }}</td>
                    <td>{{ $item->variant_snapshot }}</td>
                    <td>{{ $item->qty }}</td>
                    <td>Rp {{ number_format((float) $item->unit_price_snapshot, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format((float) $item->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <p><strong>Ongkos Kirim ({{ $order->courier_name }}):</strong> Rp {{ number_format((float) $order->shipping_cost, 0, ',', '.') }}</p>
    <p><strong>Total:</strong> Rp {{ number_format((float) $order->subtotal + (float) $order->shipping_cost, 0, ',', '.') }}</p>
</body>
</html>
