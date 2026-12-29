@extends('layouts.app')

@section('title', 'Stok & Kartu Stok')

@section('header')
    <h1 class="text-xl font-bold text-slate-900">Manajemen Stok &amp; Kartu Stok</h1>
@endsection

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3 text-left">Produk / Varian</th>
                    <th class="px-4 py-3 text-right">Stok</th>
                    <th class="px-4 py-3 text-left">Restock Cepat</th>
                    <th class="px-4 py-3 text-right">Kartu Stok</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($variants as $v)
                    <tr>
                        <td class="px-4 py-3">
                            <p class="font-semibold text-slate-900">{{ $v->product->name }}</p>
                            <p class="text-xs text-slate-500">{{ $v->attribute_summary }} ({{ $v->sku }})</p>
                        </td>
                        <td class="px-4 py-3 text-right font-bold {{ $v->stock <= ($v->product->low_stock_threshold ?? 5) ? 'text-rose-600' : 'text-emerald-700' }}">
                            {{ $v->stock }}
                        </td>
                        <td class="px-4 py-3">
                            <form method="POST" action="{{ route('seller.stocks.restock', $v) }}" class="flex items-center gap-2">
                                @csrf
                                <input type="number" name="qty" min="1" placeholder="+Qty" required class="w-20 rounded border-slate-300 text-xs">
                                <button type="submit" class="px-2.5 py-1 bg-emerald-600 text-white text-xs rounded">Restock</button>
                            </form>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('seller.stocks.movements', $v) }}" class="text-xs font-medium text-indigo-600 hover:underline">Lihat Mutasi</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $variants->links() }}</div>
@endsection
