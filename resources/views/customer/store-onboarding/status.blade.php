@extends('layouts.app')

@section('title', 'Status Pengajuan Toko')

@section('header')
    <h1 class="text-xl font-bold text-slate-900">Status Pengajuan Toko UMKM</h1>
@endsection

@section('content')
    <div class="max-w-xl bg-white rounded-xl border border-slate-200 p-6">
        @if ($existingStore)
            <p class="text-sm text-slate-500">Nama Toko</p>
            <p class="text-lg font-bold text-slate-900 mb-3">{{ $existingStore->name }}</p>
            <p class="text-sm text-slate-500">Status Verifikasi</p>
            <span class="inline-block mt-1 px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                {{ strtoupper($existingStore->status) }}
            </span>
        @else
            <p class="text-sm text-slate-600 mb-4">Anda belum mengajukan pembukaan toko UMKM.</p>
            <a href="{{ route('customer.store-onboarding.create') }}" class="px-4 py-2 bg-emerald-600 text-white text-sm rounded-lg">Ajukan Sekarang</a>
        @endif
    </div>
@endsection
