@extends('layouts.app')

@section('title', 'Edit Varian')

@section('header')
    <h1 class="text-xl font-bold text-slate-900">Edit Varian: {{ $variant->attribute_summary }}</h1>
@endsection

@section('content')
    <div class="max-w-xl bg-white rounded-xl border border-slate-200 p-6">
        <form method="POST" action="{{ route('seller.variants.update', $variant) }}" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Atribut Varian</label>
                <input type="text" name="attribute_summary" value="{{ old('attribute_summary', $variant->attribute_summary) }}" required class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">SKU Varian</label>
                <input type="text" name="sku" value="{{ old('sku', $variant->sku) }}" required class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Harga (Rp)</label>
                    <input type="number" name="price" value="{{ old('price', $variant->price) }}" required class="w-full rounded-lg border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Berat (gr)</label>
                    <input type="number" name="weight_gram" value="{{ old('weight_gram', $variant->weight_gram) }}" required class="w-full rounded-lg border-slate-300 text-sm">
                </div>
            </div>
            <label class="inline-flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_active" value="1" @checked($variant->is_active) class="rounded border-slate-300 text-emerald-600"> Varian Aktif
            </label>
            <div class="pt-2">
                <button type="submit" class="px-5 py-2 bg-emerald-600 text-white text-sm font-medium rounded-lg">Perbarui Varian</button>
            </div>
        </form>
    </div>
@endsection
