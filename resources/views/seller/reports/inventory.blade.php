@extends('layouts.app')

@section('title', 'Laporan Persediaan & Stok Kritis')

@section('header')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-xl font-bold text-slate-900">Laporan Status Persediaan &amp; Stok Kritis (LAP-06)</h1>
        <div class="flex gap-2">
            <a href="{{ route('reports.export', ['type' => 'inventory', 'format' => 'pdf']) }}" class="px-3 py-1.5 bg-rose-600 text-white text-xs font-semibold rounded-lg">Ekspor PDF</a>
            <a href="{{ route('reports.export', ['type' => 'inventory', 'format' => 'xlsx']) }}" class="px-3 py-1.5 bg-emerald-600 text-white text-xs font-semibold rounded-lg">Ekspor Excel</a>
        </div>
    </div>
@endsection

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <p class="text-sm text-slate-600">Menampilkan status persediaan seluruh SKU toko <strong>{{ $store->name }}</strong> (Aman, Menipis, Habis) beserta estimasi nilai aset stok.</p>
    </div>
@endsection
