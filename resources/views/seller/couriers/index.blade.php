@extends('layouts.app')

@section('title', 'Jasa Kurir Toko')

@section('header')
    <h1 class="text-xl font-bold text-slate-900">Pengaturan Jasa Pengiriman — {{ $store->name }}</h1>
@endsection

@section('content')
    <div class="max-w-xl bg-white rounded-xl border border-slate-200 p-6">
        <form method="POST" action="{{ route('seller.couriers.update') }}" class="space-y-4">
            @csrf @method('PUT')
            <p class="text-sm text-slate-600">Pilih minimal satu jasa ekspedisi yang didukung oleh toko Anda:</p>
            <div class="space-y-2.5">
                @foreach ($couriers as $courier)
                    <label class="flex items-center justify-between p-3 rounded-lg border border-slate-200 hover:bg-slate-50 cursor-pointer">
                        <div class="flex items-center gap-3">
                            <input type="checkbox" name="courier_ids[]" value="{{ $courier->id }}"
                                   @checked(in_array($courier->id, $activeCourierIds))
                                   class="rounded border-slate-300 text-emerald-600">
                            <span class="font-medium text-sm text-slate-900">{{ $courier->name }}</span>
                        </div>
                        <span class="text-xs text-slate-500">Est. {{ $courier->estimated_days }}</span>
                    </label>
                @endforeach
            </div>
            <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg">Simpan Pengaturan Kurir</button>
        </form>
    </div>
@endsection
