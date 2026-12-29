@extends('layouts.app')

@section('title', 'Produk Saya')

@section('header')
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-bold text-slate-900">Daftar Produk Toko</h1>
        <a href="{{ route('seller.products.create') }}" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg">+ Tambah Produk</a>
    </div>
@endsection

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3 text-left">Produk</th>
                    <th class="px-4 py-3 text-left">Kategori</th>
                    <th class="px-4 py-3 text-right">Harga</th>
                    <th class="px-4 py-3 text-left">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($products as $product)
                    <tr>
                        <td class="px-4 py-3">
                            <p class="font-semibold text-slate-900">{{ $product->name }}</p>
                            <p class="text-xs text-slate-500">SKU: {{ $product->sku }}</p>
                        </td>
                        <td class="px-4 py-3 text-slate-600">{{ $product->category->name ?? '-' }}</td>
                        <td class="px-4 py-3 text-right font-semibold">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</td>
                        <td class="px-4 py-3"><span class="px-2 py-0.5 text-xs rounded-full bg-slate-100">{{ $product->status }}</span></td>
                        <td class="px-4 py-3 text-right space-x-2 text-xs font-medium whitespace-nowrap">
                            <a href="{{ route('seller.products.show', $product) }}" class="text-slate-700 hover:underline">Detail</a>
                            <a href="{{ route('seller.products.edit', $product) }}" class="text-indigo-600 hover:underline">Edit</a>
                            <a href="{{ route('seller.products.variants.index', $product) }}" class="text-emerald-700 hover:underline">Varian</a>
                            <a href="{{ route('seller.products.promo.edit', $product) }}" class="text-amber-600 hover:underline">Promo</a>
                            <form method="POST" action="{{ route('seller.products.destroy', $product) }}" class="inline" onsubmit="return confirm('Hapus produk ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada produk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $products->links() }}</div>
@endsection
