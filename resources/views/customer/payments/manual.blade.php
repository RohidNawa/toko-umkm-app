@extends('layouts.app')

@section('title', 'Unggah Bukti Transfer Manual')

@section('header')
    <h1 class="text-xl font-bold text-slate-900">Transfer Bank Manual — {{ $paymentGroup->code }}</h1>
@endsection

@section('content')
    <div class="max-w-2xl space-y-5">
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <h2 class="font-semibold text-sm text-slate-900 mb-3">Rekening Resmi TokoKita</h2>
            <ul class="space-y-2 text-sm text-slate-700">
                @foreach ($banks as $bank)
                    <li><strong>{{ $bank['bank'] ?? '' }}</strong>: {{ $bank['account_number'] ?? '' }} (a.n. {{ $bank['account_holder'] ?? '' }})</li>
                @endforeach
            </ul>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-6">
            <form method="POST" action="{{ route('customer.payments.manual.store', $paymentGroup->code) }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Pengirim</label>
                    <input type="text" name="sender_name" required class="w-full rounded-lg border-slate-300 text-sm">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Bank Asal</label>
                        <input type="text" name="bank_name" required class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Transfer</label>
                        <input type="date" name="transfer_date" required class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Bukti Transfer (JPG/PNG/PDF, maks. 2 MB)</label>
                    <input type="file" name="proof_file" required class="text-sm">
                </div>
                <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg">Kirim Bukti Pembayaran</button>
            </form>
        </div>
    </div>
@endsection
