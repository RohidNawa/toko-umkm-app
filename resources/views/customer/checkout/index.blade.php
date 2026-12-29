@extends('layouts.app')

@section('title', 'Checkout Transaksi')

@section('header')
    <h1 class="text-xl font-bold text-slate-900">Checkout &amp; Pengiriman per Toko</h1>
@endsection

@section('content')
    <form method="POST" action="{{ route('customer.checkout.store') }}" class="space-y-6">
        @csrf
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <h2 class="font-semibold text-slate-900 mb-3">1. Alamat Pengiriman</h2>
            <select name="address_id" required class="w-full rounded-lg border-slate-300 text-sm">
                @foreach ($addresses as $addr)
                    <option value="{{ $addr->id }}" @selected($addr->is_default)>
                        [{{ $addr->label }}] {{ $addr->recipient_name }} - {{ $addr->detail_address }}, {{ $addr->city_name }}
                    </option>
                @endforeach
            </select>
        </div>

        @foreach ($groupedItems as $storeId => $items)
            @php $store = $items->first()->variant->product->store; @endphp
            <div class="bg-white rounded-xl border border-slate-200 p-5 space-y-3">
                <h2 class="font-semibold text-slate-900">{{ $store->name }}</h2>
                @foreach ($items as $item)
                    <div class="flex justify-between text-sm text-slate-700">
                        <span>{{ $item->variant->product->name }} ({{ $item->variant->attribute_summary }}) x {{ $item->qty }}</span>
                        <span class="font-medium">Rp {{ number_format((float) $item->getSubtotal(), 0, ',', '.') }}</span>
                    </div>
                @endforeach
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-3 border-t border-slate-100">
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Pilih Kurir</label>
                        <select name="couriers[{{ $storeId }}]" required class="w-full rounded-lg border-slate-300 text-sm">
                            @foreach ($store->couriers as $courier)
                                <option value="{{ $courier->id }}">{{ $courier->name }} ({{ $courier->estimated_days }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Catatan untuk Penjual</label>
                        <input type="text" name="notes[{{ $storeId }}]" placeholder="Opsional..." class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                </div>
            </div>
        @endforeach

        <div class="bg-white rounded-xl border border-slate-200 p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Metode Pembayaran</label>
                <select name="payment_method" class="rounded-lg border-slate-300 text-sm">
                    <option value="midtrans">Payment Gateway (Midtrans VA / QRIS / e-Wallet)</option>
                    <option value="manual_transfer">Transfer Bank Manual (Verifikasi Admin)</option>
                </select>
            </div>
            <button type="submit" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-lg">
                Buat Pesanan &amp; Bayar
            </button>
        </div>
    </form>
@endsection
