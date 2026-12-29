@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('header')
    <h1 class="text-xl font-bold text-slate-900">Keranjang Belanja Multi-Toko</h1>
@endsection

@section('content')
    @if ($groupedItems->isEmpty())
        <div class="bg-white rounded-xl border border-slate-200 p-10 text-center">
            <p class="text-sm text-slate-500 mb-4">Keranjang belanja Anda masih kosong.</p>
            <a href="{{ route('catalog.index') }}" class="px-4 py-2 bg-emerald-600 text-white text-sm font-medium rounded-lg">Belanja Sekarang</a>
        </div>
    @else
        <div class="space-y-4">
            @foreach ($groupedItems as $storeId => $items)
                @php $store = $items->first()->variant->product->store; @endphp
                <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
                    <div class="px-5 py-3 bg-slate-50 border-b border-slate-200 font-semibold text-sm text-slate-800">
                        {{ $store->name }}
                    </div>
                    <div class="divide-y divide-slate-100">
                        @foreach ($items as $item)
                            <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div class="flex items-center gap-3">
                                    <form method="POST" action="{{ route('customer.cart.items.toggle', $item) }}">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="px-2 py-1 text-xs rounded border {{ $item->is_selected ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white text-slate-500 border-slate-300' }}">
                                            {{ $item->is_selected ? '✓ Dipilih' : 'Pilih' }}
                                        </button>
                                    </form>
                                    <div>
                                        <p class="font-medium text-sm text-slate-900">{{ $item->variant->product->name }}</p>
                                        <p class="text-xs text-slate-500">Varian: {{ $item->variant->attribute_summary }} &bull; Stok: {{ $item->variant->stock }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-4">
                                    <form method="POST" action="{{ route('customer.cart.items.update', $item) }}" class="flex items-center gap-2">
                                        @csrf @method('PATCH')
                                        <input type="number" name="qty" value="{{ $item->qty }}" min="1" max="{{ $item->variant->stock }}" class="w-16 rounded border-slate-300 text-sm">
                                        <button type="submit" class="text-xs text-indigo-600 hover:underline">Update</button>
                                    </form>
                                    <p class="text-sm font-bold text-slate-900 w-28 text-right">Rp {{ number_format((float) $item->getSubtotal(), 0, ',', '.') }}</p>
                                    <form method="POST" action="{{ route('customer.cart.items.destroy', $item) }}">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-xs text-rose-600 hover:underline">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
            <div class="flex justify-end">
                <a href="{{ route('customer.checkout.index') }}" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-lg shadow-sm">
                    Lanjut ke Checkout
                </a>
            </div>
        </div>
    @endif
@endsection
