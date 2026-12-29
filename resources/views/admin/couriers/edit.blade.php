@extends('layouts.app')

@section('title', 'Edit Kurir')

@section('header')
    <h1 class="text-xl font-bold text-slate-900">Edit Kurir: {{ $courier->name }}</h1>
@endsection

@section('content')
    <div class="max-w-xl bg-white rounded-xl border border-slate-200 p-6">
        <form method="POST" action="{{ route('admin.couriers.update', $courier) }}" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Kode Kurir</label>
                <input type="text" name="code" value="{{ old('code', $courier->code) }}" required class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nama Kurir</label>
                <input type="text" name="name" value="{{ old('name', $courier->name) }}" required class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Estimasi Pengiriman</label>
                <input type="text" name="estimated_days" value="{{ old('estimated_days', $courier->estimated_days) }}" required class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <label class="inline-flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_active" value="1" @checked($courier->is_active) class="rounded border-slate-300 text-indigo-600"> Aktif
            </label>
            <div class="pt-2">
                <button type="submit" class="px-5 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg">Perbarui Kurir</button>
            </div>
        </form>
    </div>
@endsection
