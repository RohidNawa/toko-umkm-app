@extends('layouts.app')

@section('title', 'Etalase Produk UMKM')

@section('header')
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Etalase Produk UMKM Nusantara</h1>
            <p class="text-sm text-slate-500">Temukan produk lokal berkualitas langsung dari pelaku UMKM terpercaya.</p>
        </div>
        <form method="GET" action="{{ route('catalog.index') }}" class="flex flex-wrap items-center gap-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari produk UMKM..."
                   class="w-56 rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
            <select name="category" class="rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $cat)
                    <optgroup label="{{ $cat->name }}">
                        @foreach ($cat->children as $child)
                            <option value="{{ $child->id }}" @selected(request('category') == $child->id)>{{ $child->name }}</option>
                        @endforeach
                    </optgroup>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg">Cari</button>
        </form>
    </div>
@endsection

@section('content')
    @if ($products->isEmpty())
        <div class="bg-white rounded-xl border border-slate-200 p-10 text-center">
            <p class="text-slate-600 font-medium mb-3">Produk tidak ditemukan sesuai kriteria pencarian Anda.</p>
            <a href="{{ route('catalog.index') }}" class="inline-block px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm rounded-lg">Reset Filter</a>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
            @foreach ($products as $product)
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden flex flex-col hover:shadow-md transition">
                    <a href="{{ route('products.public.show', $product->slug) }}" class="aspect-[4/3] bg-slate-100 flex items-center justify-center overflow-hidden">
                        @if ($product->thumbnail)
                            <img src="{{ asset('storage/' . $product->thumbnail->image_path) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                        @else
                            <span class="text-xs text-slate-400">Foto Produk</span>
                        @endif
                    </a>
                    <div class="p-4 flex-1 flex flex-col">
                        <span class="text-[11px] font-medium text-emerald-700 mb-1">{{ $product->category->name ?? '-' }}</span>
                        <a href="{{ route('products.public.show', $product->slug) }}" class="font-semibold text-sm text-slate-900 line-clamp-2 hover:text-emerald-700">
                            {{ $product->name }}
                        </a>
                        <div class="mt-2">
                            @if ($product->isPromoActive())
                                <span class="text-xs line-through text-slate-400">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</span>
                                <p class="text-base font-bold text-rose-600">Rp {{ number_format((float) $product->promo_price, 0, ',', '.') }}</p>
                            @else
                                <p class="text-base font-bold text-slate-900">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</p>
                            @endif
                        </div>
                        <div class="mt-auto pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                            <a href="{{ route('catalog.store', $product->store->slug) }}" class="truncate hover:text-emerald-700">{{ $product->store->name }}</a>
                            <span>★ {{ number_format((float) $product->avg_rating, 1) }} ({{ $product->total_sold }})</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-6">{{ $products->links() }}</div>
    @endif
@endsection
