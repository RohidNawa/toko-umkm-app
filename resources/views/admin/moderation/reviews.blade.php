@extends('layouts.app')

@section('title', 'Moderasi Ulasan')

@section('header')
    <h1 class="text-xl font-bold text-slate-900">Moderasi Ulasan Pembeli</h1>
@endsection

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3 text-left">Produk</th>
                    <th class="px-4 py-3 text-left">Pembeli</th>
                    <th class="px-4 py-3 text-left">Komentar</th>
                    <th class="px-4 py-3 text-left">Tampil</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($reviews as $r)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $r->product->name ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $r->user->name ?? '-' }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $r->comment }}</td>
                        <td class="px-4 py-3">{{ $r->is_visible ? 'Ya' : 'Disembunyikan' }}</td>
                        <td class="px-4 py-3 text-right">
                            @if ($r->is_visible)
                                <form method="POST" action="{{ route('admin.moderation.reviews.hide', $r) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="text-xs text-rose-600 hover:underline">Sembunyikan</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $reviews->links() }}</div>
@endsection
