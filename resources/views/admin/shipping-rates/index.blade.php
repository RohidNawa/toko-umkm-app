@extends('layouts.app')

@section('title', 'Tarif Ongkos Kirim')

@section('header')
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-bold text-slate-900">Master Tarif Ongkos Kirim</h1>
        <a href="{{ route('admin.shipping-rates.create') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg">+ Tambah Tarif</a>
    </div>
@endsection

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3 text-left">Kurir</th>
                    <th class="px-4 py-3 text-left">ID Kota Asal</th>
                    <th class="px-4 py-3 text-left">ID Kota Tujuan</th>
                    <th class="px-4 py-3 text-right">Tarif / Kg</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($rates as $r)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $r->courier->name ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $r->origin_city_id }}</td>
                        <td class="px-4 py-3">{{ $r->destination_city_id }}</td>
                        <td class="px-4 py-3 text-right font-semibold">Rp {{ number_format((float) $r->cost_per_kg, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-right space-x-2 text-xs font-medium">
                            <a href="{{ route('admin.shipping-rates.edit', $r) }}" class="text-indigo-600 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.shipping-rates.destroy', $r) }}" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $rates->links() }}</div>
@endsection
