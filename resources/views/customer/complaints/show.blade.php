@extends('layouts.app')

@section('title', 'Detail Komplain')

@section('header')
    <h1 class="text-xl font-bold text-slate-900">Detail Komplain — {{ $complaint->order->order_number }}</h1>
@endsection

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
        <p class="text-sm"><strong>Status:</strong> {{ strtoupper($complaint->status) }}</p>
        <p class="text-sm"><strong>Kendala:</strong> {{ $complaint->issue_type }} ({{ $complaint->expected_solution }})</p>
        <p class="text-sm text-slate-700">{{ $complaint->description }}</p>
        <div class="border-t border-slate-100 pt-4">
            <h2 class="font-semibold text-sm mb-2">Diskusi Mediasi</h2>
            @foreach ($complaint->messages as $msg)
                <div class="p-3 bg-slate-50 rounded-lg mb-2 text-sm">
                    <span class="font-semibold">{{ $msg->sender->name ?? 'Pengguna' }}:</span> {{ $msg->message }}
                </div>
            @endforeach
        </div>
    </div>
@endsection
