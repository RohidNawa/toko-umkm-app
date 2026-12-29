@extends('layouts.app')

@section('title', 'Riwayat Kartu Stok')

@section('header')
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-bold text-slate-900">Kartu Stok — {{ $variant->product->name }} ({{ $variant->attribute_summary }})</h1>
        <a href="{{ route('seller.stocks.index') }}" class="text-sm text-emerald-700 hover:underline">&larr; Kembali</a>
    </div>
@endsection

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3 text-left">Waktu</th>
                    <th class="px-4 py-3 text-left">Jenis Mutasi</th>
                    <th class="px-4 py-3 text-right">Perubahan</th>
                    <th class="px-4 py-3 text-right">Stok Awal</th>
                    <th class="px-4 py-3 text-right">Stok Akhir</th>
                    <th class="px-4 py-3 text-left">Keterangan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($movements as $m)
                    <tr>
                        <td class="px-4 py-3 text-xs text-slate-500">{{ $m->created_at->format('d M Y H:i') }}</td>
                        <td class="px-4 py-3 font-medium">{{ $m->movement_type }}</td>
                        <td class="px-4 py-3 text-right font-semibold {{ $m->qty_change >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                            {{ $m->qty_change >= 0 ? '+' . $m->qty_change : $m->qty_change }}
                        </td>
                        <td class="px-4 py-3 text-right">{{ $m->stock_before }}</td>
                        <td class="px-4 py-3 text-right font-semibold">{{ $m->stock_after }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $m->notes }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">Belum ada mutasi stok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $movements->links() }}</div>
@endsection
