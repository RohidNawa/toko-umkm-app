@extends('layouts.app')

@section('title', 'Varian Produk ' . $product->name)

@section('header')
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-bold text-slate-900">Varian Produk — {{ $product->name }}</h1>
        <a href="{{ route('seller.products.variants.create', $product) }}" class="px-4 py-2 bg-emerald-600 text-white text-sm font-medium rounded-lg">+ Tambah Varian</a>
    </div>
@endsection

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3 text-left">Atribut Varian</th>
                    <th class="px-4 py-3 text-left">SKU</th>
                    <th class="px-4 py-3 text-right">Harga</th>
                    <th class="px-4 py-3 text-right">Stok</th>
                    <th class="px-4 py-3 text-left">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($variants as $variant)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $variant->attribute_summary }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $variant->sku }}</td>
                        <td class="px-4 py-3 text-right">Rp {{ number_format((float) $variant->price, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-right font-semibold">{{ $variant->stock }}</td>
                        <td class="px-4 py-3">{{ $variant->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                        <td class="px-4 py-3 text-right space-x-2 text-xs font-medium">
                            <a href="{{ route('seller.variants.edit', $variant) }}" class="text-indigo-600 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('seller.variants.destroy', $variant) }}" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
