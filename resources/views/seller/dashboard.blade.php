<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <h2 class="font-semibold text-xl text-slate-800 leading-tight">
                Dashboard Toko — {{ $store->name }}
            </h2>
            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $store->is_open ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                {{ $store->is_open ? 'Toko Buka' : 'Tutup Sementara' }}
            </span>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-medium text-slate-500 uppercase">Saldo Dapat Ditarik</p>
            <p class="mt-2 text-2xl font-bold text-emerald-600">Rp {{ number_format((float) $store->available_balance, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-medium text-slate-500 uppercase">Dana Tertahan (Escrow)</p>
            <p class="mt-2 text-2xl font-bold text-slate-800">Rp {{ number_format((float) $store->pending_balance, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-medium text-slate-500 uppercase">Pesanan Perlu Diproses</p>
            <p class="mt-2 text-2xl font-bold text-amber-600">{{ $paidCount }}</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-medium text-slate-500 uppercase">Produk Stok Kritis</p>
            <p class="mt-2 text-2xl font-bold text-rose-600">{{ $lowStockCount }}</p>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
        <h3 class="text-base font-semibold text-slate-900 mb-2">Ringkasan Operasional Toko</h3>
        <p class="text-sm text-slate-600">
            Saat ini terdapat <strong>{{ $shippedCount }}</strong> pesanan dalam pengiriman dan <strong>{{ $paidCount }}</strong> pesanan baru siap dikemas.
            Gunakan menu di sidebar kiri untuk mengelola produk, kartu stok, pesanan masuk, dan 9 jenis laporan toko.
        </p>
    </div>
</x-app-layout>
