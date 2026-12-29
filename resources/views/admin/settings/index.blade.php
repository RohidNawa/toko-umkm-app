@extends('layouts.app')

@section('title', 'Pengaturan Global Platform')

@section('header')
    <h1 class="text-xl font-bold text-slate-900">Pengaturan Global Platform TokoKita</h1>
@endsection

@section('content')
    <div class="max-w-xl bg-white rounded-xl border border-slate-200 p-6">
        <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nama Platform</label>
                <input type="text" name="platform_name" value="{{ $settings['platform_name'] ?? 'TokoKita' }}" required class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Persentase Komisi Platform (%)</label>
                <input type="number" step="0.1" name="commission_rate" value="{{ $settings['commission_rate'] ?? '2.5' }}" required class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Batas Bayar (Jam)</label>
                    <input type="number" name="payment_expiry_hours" value="{{ $settings['payment_expiry_hours'] ?? 24 }}" required class="w-full rounded-lg border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Auto-Complete (Hari)</label>
                    <input type="number" name="auto_complete_days" value="{{ $settings['auto_complete_days'] ?? 7 }}" required class="w-full rounded-lg border-slate-300 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Minimal Penarikan Saldo (Rp)</label>
                <input type="number" name="min_withdrawal_amount" value="{{ $settings['min_withdrawal_amount'] ?? 50000 }}" required class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <button type="submit" class="px-5 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg">Simpan Pengaturan</button>
        </form>
    </div>
@endsection
