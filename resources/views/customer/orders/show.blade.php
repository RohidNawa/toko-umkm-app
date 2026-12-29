@extends('layouts.app')

@section('title', 'Detail Pesanan ' . $order->order_number)

@section('header')
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-bold text-slate-900">Pesanan {{ $order->order_number }}</h1>
        <a href="{{ route('orders.invoice.download', $order) }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-semibold rounded-lg">Unduh Faktur PDF</a>
    </div>
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-4">
            <div class="bg-white rounded-xl border border-slate-200 p-5">
                <h2 class="font-semibold text-slate-900 mb-3">Item Pesanan ({{ $order->store->name }})</h2>
                <div class="divide-y divide-slate-100">
                    @foreach ($order->items as $item)
                        <div class="py-2.5 flex justify-between text-sm">
                            <span>{{ $item->product_name_snapshot }} ({{ $item->variant_snapshot }}) x {{ $item->qty }}</span>
                            <span class="font-semibold">Rp {{ number_format((float) $item->subtotal, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 p-5">
                <h2 class="font-semibold text-slate-900 mb-3">Riwayat Status</h2>
                <ul class="space-y-2 text-sm">
                    @foreach ($order->statusHistories as $hist)
                        <li class="flex justify-between text-slate-600">
                            <span><strong>{{ $hist->status }}</strong> — {{ $hist->note }}</span>
                            <span class="text-xs text-slate-400">{{ $hist->created_at->format('d M Y H:i') }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
        <div class="space-y-4">
            <div class="bg-white rounded-xl border border-slate-200 p-5 space-y-3 text-sm">
                <p><strong>Status:</strong> {{ strtoupper($order->status) }}</p>
                <p><strong>Kurir:</strong> {{ $order->courier_name }}</p>
                @if ($order->shipment)
                    <p><strong>No. Resi:</strong> {{ $order->shipment->tracking_number }}</p>
                @endif
                @if ($order->status === 'shipped')
                    <form method="POST" action="{{ route('customer.orders.complete', $order) }}">
                        @csrf
                        <button type="submit" class="w-full py-2 bg-emerald-600 text-white rounded-lg font-medium">Pesanan Diterima / Selesai</button>
                    </form>
                    <a href="{{ route('customer.complaints.create', $order) }}" class="block text-center w-full py-2 border border-rose-300 text-rose-700 rounded-lg font-medium">Ajukan Komplain</a>
                @elseif ($order->status === 'completed')
                    <a href="{{ route('customer.reviews.create', $order) }}" class="block text-center w-full py-2 bg-indigo-600 text-white rounded-lg font-medium">Beri Ulasan Produk</a>
                @endif
            </div>
        </div>
    </div>
@endsection
