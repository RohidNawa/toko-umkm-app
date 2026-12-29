@extends('layouts.app')

@section('title', 'Detail Toko ' . $store->name)

@section('header')
    <h1 class="text-xl font-bold text-slate-900">Tinjauan Toko: {{ $store->name }}</h1>
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 p-6 space-y-3 text-sm">
            <p><strong>Pemilik:</strong> {{ $store->owner->name }} ({{ $store->owner->email }})</p>
            <p><strong>Status:</strong> {{ strtoupper($store->status) }}</p>
            <p><strong>Kategori:</strong> {{ $store->category_name }}</p>
            <p><strong>Alamat:</strong> {{ $store->address }}, {{ $store->district }}</p>
            <p><strong>Rekening Bank:</strong> {{ $store->bank_name }} - {{ $store->account_number }} (a.n. {{ $store->account_holder }})</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-3 h-fit">
            @if ($store->status === 'pending')
                <form method="POST" action="{{ route('admin.stores.approve', $store) }}">
                    @csrf
                    <button type="submit" class="w-full py-2 bg-emerald-600 text-white text-sm font-medium rounded-lg">Setujui Toko</button>
                </form>
                <form method="POST" action="{{ route('admin.stores.reject', $store) }}" class="space-y-2 pt-2 border-t border-slate-100">
                    @csrf
                    <input type="text" name="rejection_reason" placeholder="Alasan penolakan..." required class="w-full rounded-lg border-slate-300 text-sm">
                    <button type="submit" class="w-full py-2 bg-rose-600 text-white text-sm font-medium rounded-lg">Tolak Pengajuan</button>
                </form>
            @elseif ($store->status === 'approved')
                <form method="POST" action="{{ route('admin.stores.suspend', $store) }}" class="space-y-2">
                    @csrf
                    <input type="text" name="suspension_reason" placeholder="Alasan penangguhan..." required class="w-full rounded-lg border-slate-300 text-sm">
                    <button type="submit" class="w-full py-2 bg-amber-600 text-white text-sm font-medium rounded-lg">Suspend Toko</button>
                </form>
            @elseif ($store->status === 'suspended')
                <form method="POST" action="{{ route('admin.stores.unsuspend', $store) }}">
                    @csrf
                    <button type="submit" class="w-full py-2 bg-emerald-600 text-white text-sm font-medium rounded-lg">Aktifkan Kembali</button>
                </form>
            @endif
        </div>
    </div>
@endsection
