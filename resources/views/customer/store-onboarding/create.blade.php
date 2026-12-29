@extends('layouts.app')

@section('title', 'Ajukan Pembukaan Toko UMKM')

@section('header')
    <h1 class="text-xl font-bold text-slate-900">Buka Toko UMKM di TokoKita</h1>
@endsection

@section('content')
    <div class="max-w-3xl bg-white rounded-xl border border-slate-200 p-6">
        @if ($existingStore && $existingStore->status === 'rejected')
            <div class="mb-5 p-4 rounded-lg bg-rose-50 border border-rose-200 text-sm text-rose-800">
                <strong>Pengajuan sebelumnya ditolak:</strong> {{ $existingStore->rejection_reason }}
            </div>
        @endif

        <form method="POST" action="{{ route('customer.store-onboarding.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Toko</label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="w-full rounded-lg border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Slug URL Toko</label>
                    <input type="text" name="slug" value="{{ old('slug') }}" placeholder="contoh-toko-umkm" required class="w-full rounded-lg border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Kategori Usaha</label>
                    <input type="text" name="category_name" value="{{ old('category_name') }}" required class="w-full rounded-lg border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nomor Telepon Toko</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" required class="w-full rounded-lg border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">ID Kota Asal Pengiriman</label>
                    <input type="number" name="city_id" value="{{ old('city_id', 151) }}" required class="w-full rounded-lg border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Kecamatan</label>
                    <input type="text" name="district" value="{{ old('district') }}" required class="w-full rounded-lg border-slate-300 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Alamat Lengkap Toko</label>
                <textarea name="address" rows="2" required class="w-full rounded-lg border-slate-300 text-sm">{{ old('address') }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi Toko</label>
                <textarea name="description" rows="2" class="w-full rounded-lg border-slate-300 text-sm">{{ old('description') }}</textarea>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Bank</label>
                    <input type="text" name="bank_name" value="{{ old('bank_name') }}" required class="w-full rounded-lg border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nomor Rekening</label>
                    <input type="text" name="account_number" value="{{ old('account_number') }}" required class="w-full rounded-lg border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Pemilik Rekening</label>
                    <input type="text" name="account_holder" value="{{ old('account_holder') }}" required class="w-full rounded-lg border-slate-300 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Logo Toko (Opsional)</label>
                <input type="file" name="logo" accept="image/*" class="text-sm text-slate-600">
            </div>
            <button type="submit" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-lg">
                Ajukan Pembukaan Toko
            </button>
        </form>
    </div>
@endsection
