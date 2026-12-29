@extends('layouts.app')

@section('title', 'Saldo & Pencairan Dana')

@section('header')
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-bold text-slate-900">Saldo &amp; Riwayat Payout Toko</h1>
        <a href="{{ route('seller.withdrawals.create') }}" class="px-4 py-2 bg-emerald-600 text-white text-sm font-medium rounded-lg">+ Ajukan Penarikan Dana</a>
    </div>
@endsection

@section('content')
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <p class="text-xs text-slate-500 uppercase">Saldo Dapat Ditarik</p>
            <p class="text-2xl font-bold text-emerald-600 mt-1">Rp {{ number_format((float) $store->available_balance, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <p class="text-xs text-slate-500 uppercase">Dana Tertahan (Escrow)</p>
            <p class="text-2xl font-bold text-slate-800 mt-1">Rp {{ number_format((float) $store->pending_balance, 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3 text-left">Tanggal</th>
                    <th class="px-4 py-3 text-left">Rekening Tujuan</th>
                    <th class="px-4 py-3 text-right">Nominal</th>
                    <th class="px-4 py-3 text-left">Status</th>
                    <th class="px-4 py-3 text-left">Referensi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($withdrawals as $w)
                    <tr>
                        <td class="px-4 py-3 text-xs text-slate-500">{{ $w->created_at->format('d M Y H:i') }}</td>
                        <td class="px-4 py-3">{{ $w->bank_name }} - {{ $w->account_number }}</td>
                        <td class="px-4 py-3 text-right font-semibold">Rp {{ number_format((float) $w->amount, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">{{ $w->status }}</td>
                        <td class="px-4 py-3 text-xs text-slate-600">{{ $w->reference_number ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada pengajuan penarikan dana.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $withdrawals->links() }}</div>
@endsection
