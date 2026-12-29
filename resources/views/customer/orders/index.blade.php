@extends('layouts.app')

@section('title', 'Pesanan Saya')

@section('header')
    <h1 class="text-xl font-bold text-slate-900">Daftar Pesanan Saya</h1>
@endsection

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3 text-left">No. Invoice</th>
                    <th class="px-4 py-3 text-left">Toko</th>
                    <th class="px-4 py-3 text-left">Status</th>
                    <th class="px-4 py-3 text-right">Total</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($orders as $order)
                    <tr>
                        <td class="px-4 py-3 font-medium text-slate-900">{{ $order->order_number }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $order->store->name }}</td>
                        <td class="px-4 py-3"><span class="px-2 py-0.5 text-xs rounded-full bg-slate-100 text-slate-800">{{ $order->status }}</span></td>
                        <td class="px-4 py-3 text-right font-semibold">Rp {{ number_format((float) $order->subtotal + (float) $order->shipping_cost, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('customer.orders.show', $order->order_number) }}" class="text-emerald-700 font-medium hover:underline">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $orders->links() }}</div>
@endsection
