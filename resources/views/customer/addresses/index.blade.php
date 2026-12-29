@extends('layouts.app')

@section('title', 'Alamat Pengiriman')

@section('header')
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-bold text-slate-900">Daftar Alamat Pengiriman</h1>
        <a href="{{ route('customer.addresses.create') }}" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg">
            + Tambah Alamat
        </a>
    </div>
@endsection

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @forelse ($addresses as $address)
            <div class="bg-white rounded-xl border {{ $address->is_default ? 'border-emerald-500 ring-1 ring-emerald-500' : 'border-slate-200' }} p-5">
                <div class="flex items-center justify-between mb-2">
                    <span class="font-semibold text-slate-900">{{ $address->label }}</span>
                    @if ($address->is_default)
                        <span class="px-2 py-0.5 text-xs font-medium bg-emerald-100 text-emerald-800 rounded-full">Alamat Utama</span>
                    @endif
                </div>
                <p class="text-sm font-medium text-slate-800">{{ $address->recipient_name }} ({{ $address->phone }})</p>
                <p class="text-sm text-slate-600 mt-1">{{ $address->detail_address }}</p>
                <p class="text-xs text-slate-500 mt-0.5">{{ $address->district }}, {{ $address->city_name }}, {{ $address->province }} {{ $address->postal_code }}</p>
                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center gap-3 text-xs font-medium">
                    <a href="{{ route('customer.addresses.edit', $address) }}" class="text-indigo-600 hover:underline">Ubah</a>
                    @if (! $address->is_default)
                        <form method="POST" action="{{ route('customer.addresses.default', $address) }}">
                            @csrf @method('PATCH')
                            <button type="submit" class="text-emerald-700 hover:underline">Jadikan Utama</button>
                        </form>
                    @endif
                    <form method="POST" action="{{ route('customer.addresses.destroy', $address) }}" onsubmit="return confirm('Hapus alamat ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-rose-600 hover:underline">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-xl border border-slate-200 p-8 text-center text-sm text-slate-500">
                Belum ada alamat pengiriman tersimpan.
            </div>
        @endforelse
    </div>
@endsection
