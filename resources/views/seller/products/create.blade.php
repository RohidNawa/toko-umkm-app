@extends('layouts.app')

@section('title', 'Tambah Produk Baru')

@section('header')
    <h1 class="text-xl font-bold text-slate-900">Tambah Produk UMKM Baru</h1>
@endsection

@section('content')
    <div class="max-w-3xl bg-white rounded-xl border border-slate-200 p-6">
        <form method="POST" action="{{ route('seller.products.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Produk</label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="w-full rounded-lg border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Kategori</label>
                    <select name="category_id" required class="w-full rounded-lg border-slate-300 text-sm">
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" @selected(old('category_id') == $cat->id)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">SKU Produk</label>
                    <input type="text" name="sku" value="{{ old('sku') }}" required class="w-full rounded-lg border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Harga Normal (Rp)</label>
                    <input type="number" name="price" value="{{ old('price') }}" min="100" required class="w-full rounded-lg border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Stok Awal</label>
                    <input type="number" name="initial_stock" value="{{ old('initial_stock', 10) }}" min="0" required class="w-full rounded-lg border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Berat (gram)</label>
                    <input type="number" name="weight_gram" value="{{ old('weight_gram', 250) }}" min="1" required class="w-full rounded-lg border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Ambang Stok Minimum</label>
                    <input type="number" name="low_stock_threshold" value="{{ old('low_stock_threshold', 5) }}" min="0" required class="w-full rounded-lg border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Min. Order &amp; Kondisi</label>
                    <div class="flex gap-2">
                        <input type="number" name="min_order" value="{{ old('min_order', 1) }}" min="1" required class="w-24 rounded-lg border-slate-300 text-sm">
                        <select name="condition" class="flex-1 rounded-lg border-slate-300 text-sm">
                            <option value="new">Baru</option>
                            <option value="used">Bekas</option>
                        </select>
                    </div>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Status Publikasi</label>
                <select name="status" class="rounded-lg border-slate-300 text-sm">
                    <option value="active">Aktif (Tampil di Etalase)</option>
                    <option value="draft">Draft</option>
                    <option value="archived">Arsip</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi Produk</label>
                <textarea name="description" rows="4" required class="w-full rounded-lg border-slate-300 text-sm">{{ old('description') }}</textarea>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Foto Produk (1–5 gambar)</label>
                    <input type="file" name="images[]" multiple required accept="image/*" class="text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Index Thumbnail (0–4)</label>
                    <input type="number" name="thumbnail_index" value="0" min="0" max="4" required class="w-24 rounded-lg border-slate-300 text-sm">
                </div>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg">Simpan Produk</button>
                <a href="{{ route('seller.products.index') }}" class="px-4 py-2 bg-slate-100 text-slate-700 text-sm rounded-lg">Batal</a>
            </div>
        </form>
    </div>
@endsection
