@extends('layouts.app')

@section('title', 'Ubah Alamat')

@section('header')
    <h1 class="text-xl font-bold text-slate-900">Ubah Alamat Pengiriman</h1>
@endsection

@section('content')
    <div class="max-w-2xl bg-white rounded-xl border border-slate-200 p-6">
        <form method="POST" action="{{ route('customer.addresses.update', $address) }}" class="space-y-4">
            @csrf @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Label Alamat</label>
                    <input type="text" name="label" value="{{ old('label', $address->label) }}" required class="w-full rounded-lg border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Penerima</label>
                    <input type="text" name="recipient_name" value="{{ old('recipient_name', $address->recipient_name) }}" required class="w-full rounded-lg border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nomor HP</label>
                    <input type="text" name="phone" value="{{ old('phone', $address->phone) }}" required class="w-full rounded-lg border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Provinsi</label>
                    <input type="text" name="province" value="{{ old('province', $address->province) }}" required class="w-full rounded-lg border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">ID Kota</label>
                    <input type="number" name="city_id" value="{{ old('city_id', $address->city_id) }}" required class="w-full rounded-lg border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Kota / Kabupaten</label>
                    <input type="text" name="city_name" value="{{ old('city_name', $address->city_name) }}" required class="w-full rounded-lg border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Kecamatan</label>
                    <input type="text" name="district" value="{{ old('district', $address->district) }}" required class="w-full rounded-lg border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Kode Pos</label>
                    <input type="text" name="postal_code" value="{{ old('postal_code', $address->postal_code) }}" required class="w-full rounded-lg border-slate-300 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Detail Alamat Lengkap</label>
                <textarea name="detail_address" rows="3" required class="w-full rounded-lg border-slate-300 text-sm">{{ old('detail_address', $address->detail_address) }}</textarea>
            </div>
            <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" name="is_default" value="1" @checked(old('is_default', $address->is_default)) class="rounded border-slate-300 text-emerald-600"> Jadikan Alamat Utama
            </label>
            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg">Perbarui Alamat</button>
                <a href="{{ route('customer.addresses.index') }}" class="px-4 py-2 bg-slate-100 text-slate-700 text-sm rounded-lg">Batal</a>
            </div>
        </form>
    </div>
@endsection
