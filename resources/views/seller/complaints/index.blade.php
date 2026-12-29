@extends('layouts.app')

@section('title', 'Komplain Pesanan Toko')

@section('header')
    <h1 class="text-xl font-bold text-slate-900">Daftar Komplain Masuk</h1>
@endsection

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3 text-left">No. Pesanan</th>
                    <th class="px-4 py-3 text-left">Pembeli</th>
                    <th class="px-4 py-3 text-left">Kendala</th>
                    <th class="px-4 py-3 text-left">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($complaints as $comp)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $comp->order->order_number }}</td>
                        <td class="px-4 py-3">{{ $comp->user->name ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $comp->issue_type }}</td>
                        <td class="px-4 py-3">{{ $comp->status }}</td>
                        <td class="px-4 py-3 text-right"><a href="{{ route('seller.complaints.show', $comp) }}" class="text-emerald-700 hover:underline">Tanggapi</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">Tidak ada komplain.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $complaints->links() }}</div>
@endsection
