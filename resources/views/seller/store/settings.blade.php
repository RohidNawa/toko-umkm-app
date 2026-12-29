@extends('layouts.app')

@section('title', 'Pengaturan Toko')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <h1 class="text-xl font-bold text-slate-900">Pengaturan Toko — {{ $store->name }}</h1>
        <form method="POST" action="{{ route('seller.store.toggle-open') }}">
            @csrf @method('PATCH')
            <button type="submit" class="px-4 py-2 text-xs font-semibold rounded-lg {{ $store->is_open ? 'bg-amber-100 text-amber-800 hover:bg-amber-200' : 'bg-emerald-600 text-white hover:bg-emerald-700' }}">
                {{ $store->is_open ? 'Tutup Toko Sementara' : 'Buka Toko Sekarang' }}
            </button>
        </form>
    </div>
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 p-6">
            <h2 class="font-semibold text-slate-900 mb-4">Profil &amp; Alamat Pengiriman Toko</h2>
            <form method="POST" action="{{ route('seller.store.profile.update') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Nama Toko</label>
                        <input type="text" name="name" value="{{ old('name', $store->name) }}" required class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Nomor Telepon</label>
                        <input type="text" name="phone" value="{{ old('phone', $store->phone) }}" required class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">ID Kota Asal</label>
                        <input type="number" name="city_id" value="{{ old('city_id', $store->city_id) }}" required class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Kecamatan</label>
                        <input type="text" name="district" value="{{ old('district', $store->district) }}" required class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Jam Operasional</label>
                    <input type="text" name="operating_hours" value="{{ old('operating_hours', $store->operating_hours) }}" class="w-full rounded-lg border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Alamat Lengkap</label>
                    <textarea name="address" rows="2" required class="w-full rounded-lg border-slate-300 text-sm">{{ old('address', $store->address) }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi Toko</label>
                    <textarea name="description" rows="3" class="w-full rounded-lg border-slate-300 text-sm">{{ old('description', $store->description) }}</textarea>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Logo Baru (Opsional)</label>
                        <input type="file" name="logo" accept="image/*" class="text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Banner Baru (Opsional)</label>
                        <input type="file" name="banner" accept="image/*" class="text-sm">
                    </div>
                </div>
                <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg">Simpan Profil Toko</button>
            </form>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-6 h-fit">
            <h2 class="font-semibold text-slate-900 mb-4">Rekening Bank Payout</h2>
            <form method="POST" action="{{ route('seller.store.bank.update') }}" class="space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Bank</label>
                    <input type="text" name="bank_name" value="{{ old('bank_name', $store->bank_name) }}" required class="w-full rounded-lg border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nomor Rekening</label>
                    <input type="text" name="account_number" value="{{ old('account_number', $store->account_number) }}" required class="w-full rounded-lg border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Pemilik Rekening</label>
                    <input type="text" name="account_holder" value="{{ old('account_holder', $store->account_holder) }}" required class="w-full rounded-lg border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Konfirmasi Kata Sandi Akun</label>
                    <input type="password" name="current_password" required class="w-full rounded-lg border-slate-300 text-sm">
                </div>
                <button type="submit" class="w-full py-2 bg-slate-800 hover:bg-slate-900 text-white text-sm font-medium rounded-lg">Perbarui Rekening</button>
            </form>
        </div>
    </div>
@endsection
