@extends('layouts.app')

@section('title', 'Laporan Rincian Transaksi')

@section('header')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-xl font-bold text-slate-900">Laporan Rincian Transaksi Pesanan (LAP-03)</h1>
        <div class="flex gap-2">
            <a href="{{ route('reports.export', ['type' => 'transactions', 'format' => 'pdf'] + request()->query()) }}" class="px-3 py-1.5 bg-rose-600 text-white text-xs font-semibold rounded-lg">Ekspor PDF</a>
            <a href="{{ route('reports.export', ['type' => 'transactions', 'format' => 'xlsx'] + request()->query()) }}" class="px-3 py-1.5 bg-emerald-600 text-white text-xs font-semibold rounded-lg">Ekspor Excel</a>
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
                <label class="block text-xs font-medium text-slate-600 mb-1">Status</label>
                <select name="status" class="rounded-lg border-slate-300 text-sm">
                    <option value="">Semua Status</option>
                    <option value="completed" @selected(request('status') === 'completed')>Selesai</option>
                    <option value="shipped" @selected(request('status') === 'shipped')>Dikirim</option>
                    <option value="cancelled" @selected(request('status') === 'cancelled')>Dibatalkan</option>
                </select>
            </div>
            <button type="submit" class="px-4 py-2 bg-slate-800 text-white text-sm rounded-lg">Terapkan</button>
        </form>
        <p class="text-sm text-slate-600">Menampilkan rincian transaksi per nomor invoice milik toko <strong>{{ $store->name }}</strong>.</p>
    </div>
@endsection
