@extends('layouts.app')

@section('title', 'Edit Tarif Ongkir')

@section('header')
    <h1 class="text-xl font-bold text-slate-900">Edit Tarif Ongkos Kirim</h1>
@endsection

@section('content')
    <div class="max-w-xl bg-white rounded-xl border border-slate-200 p-6">
        <form method="POST" action="{{ route('admin.shipping-rates.update', $shippingRate) }}" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Kurir</label>
                <select name="courier_id" class="w-full rounded-lg border-slate-300 text-sm">
                    @foreach ($couriers as $c)
                        <option value="{{ $c->id }}" @selected($shippingRate->courier_id == $c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">ID Kota Asal</label>
                    <input type="number" name="origin_city_id" value="{{ $shippingRate->origin_city_id }}" required class="w-full rounded-lg border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">ID Kota Tujuan</label>
                    <input type="number" name="destination_city_id" value="{{ $shippingRate->destination_city_id }}" required class="w-full rounded-lg border-slate-300 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Tarif per Kg (Rp)</label>
                <input type="number" name="cost_per_kg" value="{{ $shippingRate->cost_per_kg }}" min="0" required class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <button type="submit" class="px-5 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg">Perbarui Tarif</button>
        </form>
    </div>
@endsection
