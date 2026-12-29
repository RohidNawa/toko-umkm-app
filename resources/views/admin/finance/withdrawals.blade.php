@extends('layouts.app')

@section('title', 'Proses Payout Toko')

@section('header')
    <h1 class="text-xl font-bold text-slate-900">Antrean Pencairan Dana (Payout) Toko UMKM</h1>
@endsection

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3 text-left">Toko</th>
                    <th class="px-4 py-3 text-left">Rekening Tujuan</th>
                    <th class="px-4 py-3 text-right">Nominal</th>
                    <th class="px-4 py-3 text-left">Status</th>
                    <th class="px-4 py-3 text-right">Proses</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($withdrawals as $w)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $w->store->name ?? '-' }}</td>
                        <td class="px-4 py-3 text-xs">{{ $w->bank_name }} {{ $w->account_number }} ({{ $w->account_holder }})</td>
                        <td class="px-4 py-3 text-right font-semibold">Rp {{ number_format((float) $w->amount, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">{{ $w->status }}</td>
                        <td class="px-4 py-3 text-right">
                            @if ($w->status === 'pending')
                                <form method="POST" action="{{ route('admin.finance.withdrawals.complete', $w) }}" class="inline-flex gap-2">
                                    @csrf
                                    <input type="text" name="reference_number" placeholder="No. Ref Transfer" required class="w-32 rounded border-slate-300 text-xs">
                                    <button type="submit" class="px-2.5 py-1 bg-emerald-600 text-white text-xs rounded">Selesai</button>
                                </form>
                            @else
                                <span class="text-xs text-slate-500">{{ $w->reference_number ?? '-' }}</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $withdrawals->links() }}</div>
@endsection
