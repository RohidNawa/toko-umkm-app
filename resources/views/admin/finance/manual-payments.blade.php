@extends('layouts.app')

@section('title', 'Verifikasi Transfer Manual')

@section('header')
    <h1 class="text-xl font-bold text-slate-900">Antrean Verifikasi Transfer Bank Manual</h1>
@endsection

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3 text-left">Kode Tagihan</th>
                    <th class="px-4 py-3 text-left">Pengirim</th>
                    <th class="px-4 py-3 text-right">Nominal</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($payments as $p)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $p->paymentGroup->code }}</td>
                        <td class="px-4 py-3">{{ $p->sender_name }} ({{ $p->bank_name }})</td>
                        <td class="px-4 py-3 text-right font-semibold">Rp {{ number_format((float) $p->paymentGroup->total_amount, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-right space-x-2">
                            <form method="POST" action="{{ route('admin.finance.manual-payments.approve', $p) }}" class="inline">
                                @csrf
                                <button type="submit" class="px-3 py-1 bg-emerald-600 text-white text-xs rounded">Verifikasi Lunas</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-8 text-center text-slate-500">Tidak ada bukti transfer menunggu verifikasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $payments->links() }}</div>
@endsection
