<!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8"><title>Label {{ $order->order_number }}</title></head>
<body style="font-family: sans-serif; font-size: 11px;">
    <h3>LABEL PENGIRIMAN — {{ $order->courier_name }}</h3>
    <p><strong>No. Pesanan:</strong> {{ $order->order_number }}</p>
    <hr>
    <p><strong>Pengirim:</strong> {{ $order->store->name }} ({{ $order->store->phone }})<br>{{ $order->store->address }}</p>
    <p><strong>Penerima:</strong> {{ $order->shipping_recipient_name }} ({{ $order->shipping_phone }})<br>
    {{ $order->shipping_detail_address }}, {{ $order->shipping_district }}, {{ $order->shipping_city_name }}, {{ $order->shipping_province }} {{ $order->shipping_postal_code }}</p>
    <hr>
    <p><strong>Isi Paket:</strong>
        @foreach ($order->items as $item)
            {{ $item->product_name_snapshot }} ({{ $item->qty }}x){{ !$loop->last ? ', ' : '' }}
        @endforeach
    </p>
</body>
</html>
