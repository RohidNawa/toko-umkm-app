@extends('layouts.app')

@section('title', 'Mediasi Sengketa Komplain')

@section('header')
    <h1 class="text-xl font-bold text-slate-900">Pusat Resolusi Komplain &amp; Sengketa</h1>
@endsection

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3 text-left">No. Pesanan</th>
                    <th class="px-4 py-3 text-left">Toko</th>
                    <th class="px-4 py-3 text-left">Pembeli</th>
                    <th class="px-4 py-3 text-left">Kendala</th>
                    <th class="px-4 py-3 text-left">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($complaints as $c)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $c->order->order_number }}</td>
                        <td class="px-4 py-3">{{ $c->store->name }}</td>
                        <td class="px-4 py-3">{{ $c->user->name }}</td>
                        <td class="px-4 py-3">{{ $c->issue_type }}</td>
                        <td class="px-4 py-3">{{ $c->status }}</td>
                        <td class="px-4 py-3 text-right"><a href="{{ route('admin.complaints.show', $c) }}" class="text-indigo-600 hover:underline">Mediasi</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">Tidak ada sengketa aktif.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $complaints->links() }}</div>
@endsection
