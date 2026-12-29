@extends('layouts.app')

@section('title', $store->name)

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-slate-900">{{ $store->name }}</h1>
            <p class="text-sm text-slate-500">{{ $store->district }} &bull; {{ $store->operating_hours ?? 'Setiap Hari' }} &bull; Rating ★ {{ number_format((float) $store->avg_rating, 1) }}</p>
        </div>
        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $store->is_open ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
            {{ $store->is_open ? 'Toko Buka' : 'Tutup Sementara' }}
        </span>
    </div>
@endsection

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 p-5 mb-6">
        <p class="text-sm text-slate-700">{{ $store->description }}</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
        @forelse ($products as $product)
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                <a href="{{ route('products.public.show', $product->slug) }}" class="aspect-[4/3] bg-slate-100 flex items-center justify-center">
                    @if ($product->thumbnail)
                        <img src="{{ asset('storage/' . $product->thumbnail->image_path) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                    @else
                        <span class="text-xs text-slate-400">Foto Produk</span>
                    @endif
                </a>
                <div class="p-4 flex-1 flex flex-col">
                    <a href="{{ route('products.public.show', $product->slug) }}" class="font-semibold text-sm text-slate-900 hover:text-emerald-700 line-clamp-2">{{ $product->name }}</a>
                    <p class="mt-2 text-base font-bold text-slate-900">Rp {{ number_format((float) $product->getActivePrice(), 0, ',', '.') }}</p>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-xl border border-slate-200 p-8 text-center text-sm text-slate-500">
                Toko ini belum memiliki produk aktif.
            </div>
        @endforelse
    </div>
    <div class="mt-6">{{ $products->links() }}</div>
@endsection
