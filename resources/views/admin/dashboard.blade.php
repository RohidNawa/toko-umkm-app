<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">
            Dashboard Eksekutif Platform — TokoKita
        </h2>
    </x-slot>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-medium text-slate-500 uppercase">Total GMV Selesai</p>
            <p class="mt-2 text-2xl font-bold text-indigo-600">Rp {{ number_format((float) $totalGmv, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-medium text-slate-500 uppercase">Pendapatan Komisi</p>
            <p class="mt-2 text-2xl font-bold text-emerald-600">Rp {{ number_format((float) $totalCommission, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-medium text-slate-500 uppercase">Toko Aktif / Pending</p>
            <p class="mt-2 text-2xl font-bold text-slate-800">{{ $activeStores }} <span class="text-sm font-normal text-amber-600">/ {{ $pendingStores }} pending</span></p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-medium text-slate-500 uppercase">Antrean Payout / Komplain</p>
            <p class="mt-2 text-2xl font-bold text-rose-600">{{ $pendingWithdrawals }} <span class="text-sm font-normal text-slate-500">/ {{ $openComplaints }} komplain</span></p>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
        <h3 class="text-base font-semibold text-slate-900 mb-2">Ringkasan Platform</h3>
        <p class="text-sm text-slate-600">
            Total pembeli terdaftar: <strong>{{ $totalBuyers }}</strong> pengguna.
            Gunakan menu sidebar di sebelah kiri untuk memverifikasi pengajuan toko UMKM, memproses payout, memoderasi konten, dan melihat laporan agregat platform.
        </p>
    </div>
</x-app-layout>
