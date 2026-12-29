@extends('layouts.app')

@section('title', 'Edit Produk ' . $product->name)

@section('header')
    <h1 class="text-xl font-bold text-slate-900">Edit Produk: {{ $product->name }}</h1>
@endsection

@section('content')
    <div class="max-w-3xl bg-white rounded-xl border border-slate-200 p-6">
        <form method="POST" action="{{ route('seller.products.update', $product) }}" enctype="multipart/form-data" class="space-y-4">
            @csrf @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Produk</label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full rounded-lg border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Kategori</label>
                    <select name="category_id" required class="w-full rounded-lg border-slate-300 text-sm">
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id) == $cat->id)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">SKU Produk</label>
                    <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" required class="w-full rounded-lg border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Harga Normal (Rp)</label>
                    <input type="number" name="price" value="{{ old('price', $product->price) }}" min="100" required class="w-full rounded-lg border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Berat (gram)</label>
                    <input type="number" name="weight_gram" value="{{ old('weight_gram', $product->weight_gram) }}" min="1" required class="w-full rounded-lg border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Ambang Stok Minimum</label>
                    <input type="number" name="low_stock_threshold" value="{{ old('low_stock_threshold', $product->low_stock_threshold) }}" min="0" required class="w-full rounded-lg border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Min. Order &amp; Kondisi</label>
                    <div class="flex gap-2">
                        <input type="number" name="min_order" value="{{ old('min_order', $product->min_order) }}" min="1" required class="w-24 rounded-lg border-slate-300 text-sm">
                        <select name="condition" class="flex-1 rounded-lg border-slate-300 text-sm">
                            <option value="new" @selected($product->condition === 'new')>Baru</option>
                            <option value="used" @selected($product->condition === 'used')>Bekas</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Status</label>
                    <select name="status" class="w-full rounded-lg border-slate-300 text-sm">
                        <option value="active" @selected($product->status === 'active')>Aktif</option>
                        <option value="draft" @selected($product->status === 'draft')>Draft</option>
                        <option value="archived" @selected($product->status === 'archived')>Arsip</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi Produk</label>
                <textarea name="description" rows="4" required class="w-full rounded-lg border-slate-300 text-sm">{{ old('description', $product->description) }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Tambah Foto Baru (Opsional)</label>
                <input type="file" name="images[]" multiple accept="image/*" class="text-sm">
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg">Perbarui Produk</button>
                <a href="{{ route('seller.products.index') }}" class="px-4 py-2 bg-slate-100 text-slate-700 text-sm rounded-lg">Batal</a>
            </div>
        </form>
    </div>
@endsection
