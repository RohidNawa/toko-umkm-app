@extends('layouts.app')

@section('title', 'Kelola Pesanan ' . $order->order_number)

@section('header')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-xl font-bold text-slate-900">Pesanan {{ $order->order_number }}</h1>
        <div class="flex gap-2">
            <a href="{{ route('seller.orders.print', ['order' => $order, 'type' => 'invoice']) }}" target="_blank" class="px-3 py-1.5 bg-slate-100 text-slate-800 text-xs font-semibold rounded-lg">Cetak Invoice PDF</a>
            <a href="{{ route('seller.orders.print', ['order' => $order, 'type' => 'label']) }}" target="_blank" class="px-3 py-1.5 bg-slate-800 text-white text-xs font-semibold rounded-lg">Cetak Label A6</a>
        </div>
    </div>
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-4">
            <div class="bg-white rounded-xl border border-slate-200 p-5">
                <h2 class="font-semibold text-slate-900 mb-3">Item Pesanan</h2>
                <div class="divide-y divide-slate-100 text-sm">
                    @foreach ($order->items as $item)
                        <div class="py-2 flex justify-between">
                            <span>{{ $item->product_name_snapshot }} ({{ $item->variant_snapshot }}) x {{ $item->qty }}</span>
                            <span class="font-semibold">Rp {{ number_format((float) $item->subtotal, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 p-5 text-sm">
                <h2 class="font-semibold text-slate-900 mb-2">Alamat Penerima</h2>
                <p>{{ $order->shipping_recipient_name }} ({{ $order->shipping_phone }})</p>
                <p class="text-slate-600">{{ $order->shipping_detail_address }}, {{ $order->shipping_district }}, {{ $order->shipping_city_name }}, {{ $order->shipping_province }} {{ $order->shipping_postal_code }}</p>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 space-y-4 h-fit">
            <p class="text-sm"><strong>Status Saat Ini:</strong> {{ strtoupper($order->status) }}</p>
            @if ($order->status === 'paid')
                <form method="POST" action="{{ route('seller.orders.process', $order) }}">
                    @csrf
                    <button type="submit" class="w-full py-2 bg-emerald-600 text-white text-sm font-medium rounded-lg">Terima &amp; Kemas Pesanan</button>
                </form>
            @elseif ($order->status === 'processing')
                <form method="POST" action="{{ route('seller.orders.ship', $order) }}" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Kurir</label>
                        <input type="text" name="courier_name" value="{{ $order->courier_name }}" required class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Nomor Resi</label>
                        <input type="text" name="tracking_number" required class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <button type="submit" class="w-full py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg">Kirim &amp; Simpan Resi</button>
                </form>
            @endif
        </div>
    </div>
@endsection
