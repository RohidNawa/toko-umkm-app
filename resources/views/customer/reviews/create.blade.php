@extends('layouts.app')

@section('title', 'Beri Ulasan Produk')

@section('header')
    <h1 class="text-xl font-bold text-slate-900">Ulasan Pesanan {{ $order->order_number }}</h1>
@endsection

@section('content')
    <div class="space-y-4 max-w-2xl">
        @forelse ($unreviewedItems as $item)
            <div class="bg-white rounded-xl border border-slate-200 p-6">
                <p class="font-semibold text-slate-900 mb-3">{{ $item->product_name_snapshot }} ({{ $item->variant_snapshot }})</p>
                <form method="POST" action="{{ route('customer.reviews.store', $order) }}" enctype="multipart/form-data" class="space-y-3">
                    @csrf
                    <input type="hidden" name="order_item_id" value="{{ $item->id }}">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Rating (1–5)</label>
                        <select name="rating" class="rounded-lg border-slate-300 text-sm">
                            @for ($r = 5; $r >= 1; $r--)
                                <option value="{{ $r }}">{{ $r }} Bintang</option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Ulasan Anda</label>
                        <textarea name="comment" rows="3" required class="w-full rounded-lg border-slate-300 text-sm"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Foto Produk (Opsional)</label>
                        <input type="file" name="photo" accept="image/*" class="text-sm">
                    </div>
                    <button type="submit" class="px-5 py-2 bg-emerald-600 text-white text-sm font-medium rounded-lg">Kirim Ulasan</button>
                </form>
            </div>
        @empty
            <div class="bg-white rounded-xl border border-slate-200 p-6 text-sm text-slate-500">Semua produk pada pesanan ini sudah Anda ulas.</div>
        @endforelse
    </div>
@endsection
