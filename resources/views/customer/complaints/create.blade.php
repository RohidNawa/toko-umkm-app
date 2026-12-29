@extends('layouts.app')

@section('title', 'Ajukan Komplain')

@section('header')
    <h1 class="text-xl font-bold text-slate-900">Ajukan Komplain — {{ $order->order_number }}</h1>
@endsection

@section('content')
    <div class="max-w-2xl bg-white rounded-xl border border-slate-200 p-6">
        <form method="POST" action="{{ route('customer.complaints.store', $order) }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Jenis Kendala</label>
                <select name="issue_type" class="w-full rounded-lg border-slate-300 text-sm">
                    <option value="Barang Rusak">Barang Rusak</option>
                    <option value="Barang Tidak Sesuai">Barang Tidak Sesuai</option>
                    <option value="Jumlah Kurang">Jumlah Kurang</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Solusi Diharapkan</label>
                <select name="expected_solution" class="w-full rounded-lg border-slate-300 text-sm">
                    <option value="Pengembalian Dana">Pengembalian Dana</option>
                    <option value="Kirim Ulang">Kirim Ulang</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi Kronologi</label>
                <textarea name="description" rows="3" required class="w-full rounded-lg border-slate-300 text-sm"></textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Foto Bukti (1–3 foto)</label>
                <input type="file" name="photos[]" multiple required accept="image/*" class="text-sm">
            </div>
            <button type="submit" class="px-5 py-2 bg-rose-600 hover:bg-rose-700 text-white text-sm font-medium rounded-lg">Kirim Komplain</button>
        </form>
    </div>
@endsection
