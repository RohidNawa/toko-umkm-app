@extends('layouts.app')

@section('title', 'Moderasi Produk')

@section('header')
    <h1 class="text-xl font-bold text-slate-900">Moderasi Produk Lintas Toko</h1>
@endsection

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3 text-left">Produk</th>
                    <th class="px-4 py-3 text-left">Toko</th>
                    <th class="px-4 py-3 text-left">Status</th>
                    <th class="px-4 py-3 text-right">Aksi Takedown</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($products as $product)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $product->name }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $product->store->name ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $product->status }}</td>
                        <td class="px-4 py-3 text-right">
                            <form method="POST" action="{{ route('admin.moderation.products.takedown', $product) }}" class="inline-flex gap-2">
                                @csrf
                                <input type="text" name="moderation_note" placeholder="Alasan..." required class="w-40 rounded border-slate-300 text-xs">
                                <button type="submit" class="px-2.5 py-1 bg-rose-600 text-white text-xs rounded">Takedown</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $products->links() }}</div>
@endsection
