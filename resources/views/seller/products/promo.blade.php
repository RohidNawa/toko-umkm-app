@extends('layouts.app')

@section('title', 'Promo Produk ' . $product->name)

@section('header')
    <h1 class="text-xl font-bold text-slate-900">Atur Diskon / Promo — {{ $product->name }}</h1>
@endsection

@section('content')
    <div class="max-w-xl bg-white rounded-xl border border-slate-200 p-6 space-y-5">
        <p class="text-sm text-slate-600">Harga Normal: <strong>Rp {{ number_format((float) $product->price, 0, ',', '.') }}</strong></p>

        <form method="POST" action="{{ route('seller.products.promo.update', $product) }}" class="space-y-4">
            @csrf @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Tipe Diskon</label>
                    <select name="promo_type" class="w-full rounded-lg border-slate-300 text-sm">
                        <option value="percent" @selected($product->promo_type === 'percent')>Persentase (%)</option>
                        <option value="fixed" @selected($product->promo_type === 'fixed')>Harga Promo Tetap (Rp)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nilai Diskon / Harga Promo</label>
                    <input type="number" step="0.01" name="promo_value" value="{{ old('promo_value', $product->promo_value) }}" required class="w-full rounded-lg border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Mulai Berlaku</label>
                    <input type="datetime-local" name="promo_start_at" value="{{ old('promo_start_at', $product->promo_start_at?->format('Y-m-d\TH:i')) }}" required class="w-full rounded-lg border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Berakhir Pada</label>
                    <input type="datetime-local" name="promo_end_at" value="{{ old('promo_end_at', $product->promo_end_at?->format('Y-m-d\TH:i')) }}" required class="w-full rounded-lg border-slate-300 text-sm">
                </div>
            </div>
            <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg">Simpan Promo</button>
        </form>

        @if ($product->promo_price)
            <form method="POST" action="{{ route('seller.products.promo.destroy', $product) }}" class="pt-4 border-t border-slate-100">
                @csrf @method('DELETE')
                <button type="submit" class="px-4 py-2 bg-rose-50 text-rose-700 hover:bg-rose-100 text-xs font-medium rounded-lg">Nonaktifkan Promo Saat Ini</button>
            </form>
        @endif
    </div>
@endsection
