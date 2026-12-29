@extends('layouts.app')

@section('title', 'Ulasan Pembeli')

@section('header')
    <h1 class="text-xl font-bold text-slate-900">Ulasan Produk Toko</h1>
@endsection

@section('content')
    <div class="space-y-4">
        @forelse ($reviews as $review)
            <div class="bg-white rounded-xl border border-slate-200 p-5">
                <div class="flex justify-between text-xs text-slate-500 mb-1">
                    <span><strong>{{ $review->product->name ?? '-' }}</strong> oleh {{ $review->user->name ?? 'Pembeli' }}</span>
                    <span>★ {{ $review->rating }}/5</span>
                </div>
                <p class="text-sm text-slate-800 mb-3">{{ $review->comment }}</p>
                @if ($review->seller_reply)
                    <p class="text-xs bg-slate-50 p-2.5 rounded border-l-2 border-emerald-500 text-slate-600"><strong>Balasan Anda:</strong> {{ $review->seller_reply }}</p>
                @else
                    <form method="POST" action="{{ route('seller.reviews.reply', $review) }}" class="flex gap-2">
                        @csrf
                        <input type="text" name="seller_reply" placeholder="Tulis balasan resmi toko..." required class="flex-1 rounded-lg border-slate-300 text-sm">
                        <button type="submit" class="px-4 py-2 bg-emerald-600 text-white text-xs font-medium rounded-lg">Balas</button>
                    </form>
                @endif
            </div>
        @empty
            <div class="bg-white rounded-xl border border-slate-200 p-8 text-center text-sm text-slate-500">Belum ada ulasan pembeli.</div>
        @endforelse
    </div>
    <div class="mt-4">{{ $reviews->links() }}</div>
@endsection
