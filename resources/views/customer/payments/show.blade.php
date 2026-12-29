@extends('layouts.app')

@section('title', 'Pembayaran Pesanan')

@section('header')
    <h1 class="text-xl font-bold text-slate-900">Pembayaran Tagihan {{ $paymentGroup->code }}</h1>
@endsection

@section('content')
    <div class="max-w-2xl bg-white rounded-xl border border-slate-200 p-6 space-y-4">
        <div class="flex justify-between text-sm">
            <span class="text-slate-500">Total Tagihan</span>
            <span class="text-xl font-bold text-emerald-600">Rp {{ number_format((float) $paymentGroup->total_amount, 0, ',', '.') }}</span>
        </div>
        <div class="flex justify-between text-sm">
            <span class="text-slate-500">Status</span>
            <span class="font-semibold">{{ strtoupper($paymentGroup->status) }}</span>
        </div>
        <div class="flex justify-between text-sm">
            <span class="text-slate-500">Batas Waktu Pembayaran</span>
            <span>{{ $paymentGroup->expired_at->format('d M Y H:i') }} WIB</span>
        </div>
        <div class="pt-4 border-t border-slate-100 flex gap-3">
            <a href="{{ route('customer.payments.manual.create', $paymentGroup->code) }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-800 text-sm font-medium rounded-lg">
                Gunakan Transfer Bank Manual
            </a>
        </div>
    </div>
@endsection
