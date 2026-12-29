@extends('layouts.app')

@section('title', 'Putuskan Sengketa Komplain')

@section('header')
    <h1 class="text-xl font-bold text-slate-900">Mediasi Sengketa — {{ $complaint->order->order_number }}</h1>
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 p-6 space-y-4 text-sm">
            <p><strong>Toko:</strong> {{ $complaint->store->name }} &bull; <strong>Pembeli:</strong> {{ $complaint->user->name }}</p>
            <p><strong>Kendala:</strong> {{ $complaint->issue_type }} ({{ $complaint->expected_solution }})</p>
            <p class="text-slate-700">{{ $complaint->description }}</p>
            <div class="border-t border-slate-100 pt-3">
                <h2 class="font-semibold mb-2">Riwayat Diskusi</h2>
                @foreach ($complaint->messages as $msg)
                    <div class="p-2.5 bg-slate-50 rounded mb-1.5"><strong>{{ $msg->sender->name ?? '-' }}:</strong> {{ $msg->message }}</div>
                @endforeach
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-6 h-fit">
            <h2 class="font-semibold text-slate-900 mb-3">Keputusan Mediasi Admin</h2>
            <form method="POST" action="{{ route('admin.complaints.resolve', $complaint) }}" class="space-y-4">
                @csrf
                <select name="decision" class="w-full rounded-lg border-slate-300 text-sm">
                    <option value="refund">Menangkan Pembeli (Refund Dana)</option>
                    <option value="release_seller">Menangkan Toko (Selesaikan Pesanan)</option>
                </select>
                <textarea name="admin_note" rows="3" required placeholder="Catatan keputusan Admin..." class="w-full rounded-lg border-slate-300 text-sm"></textarea>
                <button type="submit" class="w-full py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg">Tetapkan Keputusan</button>
            </form>
        </div>
    </div>
@endsection
