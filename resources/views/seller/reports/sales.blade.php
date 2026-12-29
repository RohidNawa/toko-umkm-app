@extends('layouts.app')

@section('title', 'Laporan Penjualan Periodik')

@section('header')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-xl font-bold text-slate-900">Laporan Penjualan &amp; Pendapatan Periodik (LAP-02)</h1>
        <div class="flex gap-2">
            <a href="{{ route('reports.export', ['type' => 'sales', 'format' => 'pdf'] + request()->query()) }}" class="px-3 py-1.5 bg-rose-600 text-white text-xs font-semibold rounded-lg">Ekspor PDF</a>
            <a href="{{ route('reports.export', ['type' => 'sales', 'format' => 'xlsx'] + request()->query()) }}" class="px-3 py-1.5 bg-emerald-600 text-white text-xs font-semibold rounded-lg">Ekspor Excel</a>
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
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Pengelompokan</label>
                <select name="group_by" class="rounded-lg border-slate-300 text-sm">
                    <option value="daily" @selected(request('group_by') === 'daily')>Harian</option>
                    <option value="monthly" @selected(request('group_by') === 'monthly')>Bulanan</option>
                </select>
            </div>
            <button type="submit" class="px-4 py-2 bg-slate-800 text-white text-sm rounded-lg">Tampilkan</button>
        </form>
        <p class="text-sm text-slate-600">Rekap penjualan periodik toko <strong>{{ $store->name }}</strong> siap ditampilkan dan diekspor ke PDF maupun Excel.</p>
    </div>
@endsection
