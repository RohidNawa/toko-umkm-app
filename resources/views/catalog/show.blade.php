@extends('layouts.app')

@section('title', $product->name)

@section('header')
    <div class="flex items-center justify-between">
        <a href="{{ route('catalog.index') }}" class="text-sm text-emerald-700 hover:underline">&larr; Kembali ke Etalase</a>
        <span class="text-xs text-slate-500">SKU: {{ $product->sku }}</span>
    </div>
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-5 bg-white rounded-xl border border-slate-200 p-4">
            <div class="aspect-square bg-slate-100 rounded-lg flex items-center justify-center overflow-hidden mb-3">
                @if ($product->thumbnail)
                    <img src="{{ asset('storage/' . $product->thumbnail->image_path) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                @else
                    <span class="text-sm text-slate-400">Tidak ada gambar</span>
                @endif
            </div>
            <div class="grid grid-cols-5 gap-2">
                @foreach ($product->images as $img)
                    <div class="aspect-square rounded border border-slate-200 bg-slate-50 overflow-hidden">
                        <img src="{{ asset('storage/' . $img->image_path) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                    </div>
                @endforeach
            </div>
        </div>

        <div class="lg:col-span-7 space-y-5">
            <div class="bg-white rounded-xl border border-slate-200 p-6">
                <p class="text-xs font-medium text-emerald-700 mb-1">{{ $product->category->name ?? '-' }}</p>
                <h1 class="text-2xl font-bold text-slate-900 mb-2">{{ $product->name }}</h1>
                <div class="flex items-center gap-4 text-sm text-slate-600 mb-4">
                    <span>★ {{ number_format((float) $product->avg_rating, 1) }} ({{ $product->reviews_count }} ulasan)</span>
                    <span>Terjual {{ $product->total_sold }}</span>
                    <span>Berat {{ $product->weight_gram }} gr</span>
                </div>

                <div class="p-4 rounded-lg bg-slate-50 border border-slate-200 mb-5">
                    @if ($product->isPromoActive())
                        <span class="text-sm line-through text-slate-400">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</span>
                        <p class="text-2xl font-bold text-rose-600">Rp {{ number_format((float) $product->promo_price, 0, ',', '.') }}</p>
                    @else
                        <p class="text-2xl font-bold text-slate-900">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</p>
                    @endif
                </div>

                <form method="POST" action="{{ route('customer.cart.items.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Pilih Varian</label>
                        <select name="product_variant_id" class="w-full rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                            @foreach ($product->variants as $variant)
                                <option value="{{ $variant->id }}" @disabled($variant->stock <= 0)>
                                    {{ $variant->attribute_summary }} — Rp {{ number_format((float) $variant->price, 0, ',', '.') }} (Stok: {{ $variant->stock }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-end gap-3">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Jumlah</label>
                            <input type="number" name="qty" value="{{ $product->min_order }}" min="{{ $product->min_order }}"
                                   class="w-24 rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                        </div>
                        <button type="submit" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-lg shadow-sm">
                            + Tambah ke Keranjang
                        </button>
                    </div>
                </form>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-6 flex items-center justify-between">
                <div>
                    <p class="font-semibold text-slate-900">{{ $product->store->name }}</p>
                    <p class="text-xs text-slate-500">{{ $product->store->district }} &bull; Rating ★ {{ number_format((float) $product->store->avg_rating, 1) }}</p>
                </div>
                <a href="{{ route('catalog.store', $product->store->slug) }}" class="px-4 py-2 border border-slate-300 rounded-lg text-sm font-medium hover:bg-slate-50">
                    Kunjungi Toko
                </a>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-6">
                <h2 class="font-semibold text-slate-900 mb-2">Deskripsi Produk</h2>
                <p class="text-sm text-slate-700 whitespace-pre-line">{{ $product->description }}</p>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-6">
                <h2 class="font-semibold text-slate-900 mb-4">Ulasan Pembeli ({{ $reviews->total() }})</h2>
                @forelse ($reviews as $review)
                    <div class="py-3 border-b border-slate-100 last:border-0">
                        <div class="flex items-center justify-between text-xs text-slate-500 mb-1">
                            <span class="font-semibold text-slate-800">{{ $review->user->name ?? 'Pembeli' }}</span>
                            <span>★ {{ $review->rating }}/5 &bull; {{ $review->created_at->format('d M Y') }}</span>
                        </div>
                        <p class="text-sm text-slate-700">{{ $review->comment }}</p>
                        @if ($review->seller_reply)
                            <div class="mt-2 p-2.5 bg-slate-50 rounded border-l-2 border-emerald-500 text-xs text-slate-600">
                                <span class="font-semibold text-emerald-700">Balasan Penjual:</span> {{ $review->seller_reply }}
                            </div>
                        @endif
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Belum ada ulasan untuk produk ini.</p>
                @endforelse
                <div class="mt-4">{{ $reviews->links() }}</div>
            </div>
        </div>
    </div>
@endsection
