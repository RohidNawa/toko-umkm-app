<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">
            Dashboard Pembeli — TokoKita
        </h2>
    </x-slot>

    <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-slate-200 p-6">
        <h3 class="text-lg font-semibold text-slate-900 mb-2">Selamat datang, {{ auth()->user()->name }}!</h3>
        <p class="text-sm text-slate-600 mb-4">
            Anda masuk sebagai <span class="font-semibold text-emerald-700">{{ ucfirst(auth()->user()->role) }}</span>.
            Jelajahi produk UMKM Nusantara, kelola alamat pengiriman, atau ajukan pembukaan toko UMKM Anda sendiri.
        </p>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('catalog.index') }}" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg transition">
                Jelajahi Etalase
            </a>
            <a href="{{ route('customer.orders.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-800 text-sm font-medium rounded-lg transition">
                Pesanan Saya
            </a>
            <a href="{{ route('customer.store-onboarding.create') }}" class="px-4 py-2 border border-emerald-300 text-emerald-700 hover:bg-emerald-50 text-sm font-medium rounded-lg transition">
                Buka Toko UMKM
            </a>
        </div>
    </div>
</x-app-layout>
