@extends('layouts.app')

@section('title', 'Ajukan Penarikan Dana')

@section('header')
    <h1 class="text-xl font-bold text-slate-900">Ajukan Penarikan Dana (Payout)</h1>
@endsection

@section('content')
    <div class="max-w-xl bg-white rounded-xl border border-slate-200 p-6 space-y-4">
        <div class="p-4 rounded-lg bg-slate-50 border border-slate-200 text-sm">
            <p>Saldo Tersedia: <strong class="text-emerald-700">Rp {{ number_format((float) $store->available_balance, 0, ',', '.') }}</strong></p>
            <p class="text-xs text-slate-500 mt-1">Tujuan: {{ $store->bank_name }} {{ $store->account_number }} (a.n. {{ $store->account_holder }})</p>
        </div>

        <form method="POST" action="{{ route('seller.withdrawals.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nominal Penarikan (Rp)</label>
                <input type="number" name="amount" min="50000" max="{{ (int) $store->available_balance }}" required class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Catatan (Opsional)</label>
                <input type="text" name="notes" class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Kata Sandi Akun (Otorisasi)</label>
                <input type="password" name="current_password" required class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <button type="submit" class="px-5 py-2 bg-emerald-600 text-white text-sm font-medium rounded-lg">Kirim Pengajuan Payout</button>
        </form>
    </div>
@endsection
