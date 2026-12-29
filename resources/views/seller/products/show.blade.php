@extends('layouts.app')

@section('title', 'Detail Produk ' . $product->name)

@section('header')
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-bold text-slate-900">{{ $product->name }}</h1>
        <div class="flex gap-2">
            <a href="{{ route('seller.products.edit', $product) }}" class="px-3 py-1.5 bg-indigo-600 text-white text-xs font-medium rounded-lg">Edit Produk</a>
            <a href="{{ route('seller.products.variants.index', $product) }}" class="px-3 py-1.5 bg-emerald-600 text-white text-xs font-medium rounded-lg">Kelola Varian</a>
        </div>
    </div>
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 p-6 space-y-4">
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-sm">
                <div><span class="text-slate-500 block text-xs">SKU</span><strong>{{ $product->sku }}</strong></div>
                <div><span class="text-slate-500 block text-xs">Kategori</span><strong>{{ $product->category->name ?? '-' }}</strong></div>
                <div><span class="text-slate-500 block text-xs">Harga Normal</span><strong>Rp {{ number_format((float) $product->price, 0, ',', '.') }}</strong></div>
                <div><span class="text-slate-500 block text-xs">Terjual</span><strong>{{ $product->total_sold }} unit</strong></div>
            </div>
            <p class="text-sm text-slate-700 whitespace-pre-line border-t border-slate-100 pt-4">{{ $product->description }}</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-6">
            <h2 class="font-semibold text-sm text-slate-900 mb-3">Daftar Varian ({{ $product->variants->count() }})</h2>
            <ul class="divide-y divide-slate-100 text-sm">
                @foreach ($product->variants as $v)
                    <li class="py-2 flex justify-between">
                        <span>{{ $v->attribute_summary }}</span>
                        <span class="font-medium">Stok: {{ $v->stock }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
@endsection
