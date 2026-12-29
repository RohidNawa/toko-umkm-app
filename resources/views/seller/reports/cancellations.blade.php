@extends('layouts.app')

@section('title', 'Laporan Pembatalan & Komplain')

@section('header')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-xl font-bold text-slate-900">Laporan Pembatalan, Komplain &amp; Retur (LAP-09)</h1>
        <div class="flex gap-2">
            <a href="{{ route('reports.export', ['type' => 'cancellations', 'format' => 'pdf'] + request()->query()) }}" class="px-3 py-1.5 bg-rose-600 text-white text-xs font-semibold rounded-lg">Ekspor PDF</a>
            <a href="{{ route('reports.export', ['type' => 'cancellations', 'format' => 'xlsx'] + request()->query()) }}" class="px-3 py-1.5 bg-emerald-600 text-white text-xs font-semibold rounded-lg">Ekspor Excel</a>
        </div>
    </div>
@endsection

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
        <form method="GET" class="flex flex-wrap items-end gap-3">
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Tanggal Mulai</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}" class="rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Tanggal Akhir</label>
                <input type="date" name="end_date" value="{{ request('end_date') }}" class="rounded-lg border-slate-300 text-sm">
            </div>
            <button type="submit" class="px-4 py-2 bg-slate-800 text-white text-sm rounded-lg">Tampilkan</button>
        </form>
        <p class="text-sm text-slate-600">Analisis tingkat keberhasilan pesanan vs pembatalan, komplain, dan refund toko <strong>{{ $store->name }}</strong>.</p>
    </div>
@endsection
