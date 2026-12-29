@extends('layouts.app')

@section('title', 'Tanggapi Komplain')

@section('header')
    <h1 class="text-xl font-bold text-slate-900">Komplain Pesanan {{ $complaint->order->order_number }}</h1>
@endsection

@section('content')
    <div class="max-w-3xl space-y-5">
        <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-2 text-sm">
            <p><strong>Status:</strong> {{ strtoupper($complaint->status) }}</p>
            <p><strong>Kendala:</strong> {{ $complaint->issue_type }} ({{ $complaint->expected_solution }})</p>
            <p class="text-slate-700">{{ $complaint->description }}</p>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-6">
            <h2 class="font-semibold text-sm text-slate-900 mb-3">Kirim Tanggapan Penjual</h2>
            <form method="POST" action="{{ route('seller.complaints.respond', $complaint) }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <textarea name="message" rows="3" required placeholder="Jelaskan kondisi packing atau solusi dari toko..." class="w-full rounded-lg border-slate-300 text-sm"></textarea>
                <input type="file" name="attachment" accept="image/*" class="text-sm">
                <button type="submit" class="px-5 py-2 bg-emerald-600 text-white text-sm font-medium rounded-lg">Kirim Tanggapan</button>
            </form>
        </div>
    </div>
@endsection
