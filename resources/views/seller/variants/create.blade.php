@extends('layouts.app')

@section('title', 'Tambah Varian')

@section('header')
    <h1 class="text-xl font-bold text-slate-900">Tambah Varian — {{ $product->name }}</h1>
@endsection

@section('content')
    <div class="max-w-xl bg-white rounded-xl border border-slate-200 p-6">
        <form method="POST" action="{{ route('seller.products.variants.store', $product) }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Atribut Varian (mis. Ukuran L / Hitam)</label>
                <input type="text" name="attribute_summary" required class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">SKU Varian</label>
                <input type="text" name="sku" required class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Harga (Rp)</label>
                    <input type="number" name="price" value="{{ $product->price }}" required class="w-full rounded-lg border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Stok Awal</label>
                    <input type="number" name="stock" value="10" min="0" required class="w-full rounded-lg border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Berat (gr)</label>
                    <input type="number" name="weight_gram" value="{{ $product->weight_gram }}" min="1" required class="w-full rounded-lg border-slate-300 text-sm">
                </div>
            </div>
            <button type="submit" class="px-5 py-2 bg-emerald-600 text-white text-sm font-medium rounded-lg">Simpan Varian</button>
        </form>
    </div>
@endsection
