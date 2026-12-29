<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'TokoKita')) — Platform E-Commerce UMKM</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
@php
    $authUser = auth()->user();
    $role = $authUser?->role ?? 'guest';
    $hasSidebar = in_array($role, ['seller', 'admin'], true);
    $unreadNotifCount = $authUser ? $authUser->unreadNotifications()->count() : 0;
@endphp
<body class="font-sans antialiased bg-slate-50 text-slate-800" x-data="{ sidebarOpen: false }">
    <div class="min-h-screen flex flex-col">
        <!-- Navigasi Atas -->
        <header class="sticky top-0 z-30 bg-white border-b border-slate-200 shadow-sm">
            <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16 items-center gap-4">
                    <!-- Kiri: Toggle Sidebar (Admin/Seller) + Nama Aplikasi / Toko -->
                    <div class="flex items-center gap-3">
                        @if ($hasSidebar)
                            <button @click="sidebarOpen = !sidebarOpen" type="button"
                                    class="lg:hidden inline-flex items-center justify-center p-2 rounded-md text-slate-600 hover:text-emerald-700 hover:bg-slate-100 focus:outline-none"
                                    aria-label="Toggle Sidebar">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                </svg>
                            </button>
                        @endif

                        <a href="{{ route('catalog.index') }}" class="flex items-center gap-2.5 group">
                            <div class="h-9 w-9 rounded-lg bg-emerald-600 text-white flex items-center justify-center font-bold text-lg shadow-sm group-hover:bg-emerald-700 transition">
                                T
                            </div>
                            <div class="leading-tight">
                                <span class="text-lg font-bold text-slate-900 tracking-tight">{{ config('app.name', 'TokoKita') }}</span>
                                @if ($role === 'seller' && $authUser?->store)
                                    <span class="hidden sm:inline-block ml-1.5 px-2 py-0.5 text-xs font-medium rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        {{ $authUser->store->name }}
                                    </span>
                                @elseif ($role === 'admin')
                                    <span class="hidden sm:inline-block ml-1.5 px-2 py-0.5 text-xs font-medium rounded-full bg-indigo-50 text-indigo-700 border border-indigo-200">
                                        Admin Panel
                                    </span>
                                @else
                                    <span class="hidden sm:block text-[11px] text-slate-500">Marketplace UMKM Indonesia</span>
                                @endif
                            </div>
                        </a>
                    </div>

                    <!-- Tengah: Menu Utama Sesuai Role -->
                    <nav class="hidden md:flex items-center gap-1 text-sm font-medium">
                        <a href="{{ route('catalog.index') }}"
                           class="px-3 py-2 rounded-md transition {{ request()->routeIs('catalog.*') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                            Etalase
                        </a>

                        @auth
                            @if (in_array($role, ['customer', 'seller'], true))
                                <a href="{{ route('customer.cart.index') }}"
                                   class="px-3 py-2 rounded-md transition {{ request()->routeIs('customer.cart.*') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                                    Keranjang
                                </a>
                                <a href="{{ route('customer.orders.index') }}"
                                   class="px-3 py-2 rounded-md transition {{ request()->routeIs('customer.orders.*') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                                    Pesanan Saya
                                </a>
                            @endif

                            @if ($role === 'customer')
                                <a href="{{ route('customer.store-onboarding.create') }}"
                                   class="px-3 py-2 rounded-md text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 transition">
                                    Buka Toko UMKM
                                </a>
                            @elseif ($role === 'seller')
                                <a href="{{ route('seller.dashboard') }}"
                                   class="px-3 py-2 rounded-md transition {{ request()->routeIs('seller.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                                    Kelola Toko
                                </a>
                            @elseif ($role === 'admin')
                                <a href="{{ route('admin.dashboard') }}"
                                   class="px-3 py-2 rounded-md transition {{ request()->routeIs('admin.*') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                                    Dashboard Admin
                                </a>
                            @endif
                        @endauth
                    </nav>

                    <!-- Kanan: Notifikasi & Menu Pengguna -->
                    <div class="flex items-center gap-3">
                        @auth
                            <a href="{{ route('notifications.index') }}"
                               class="relative p-2 rounded-full text-slate-500 hover:text-emerald-700 hover:bg-slate-100 transition"
                               title="Notifikasi">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                </svg>
                                @if ($unreadNotifCount > 0)
                                    <span class="absolute -top-0.5 -right-0.5 px-1.5 py-0.5 text-[10px] font-bold leading-none text-white bg-rose-600 rounded-full">
                                        {{ $unreadNotifCount > 99 ? '99+' : $unreadNotifCount }}
                                    </span>
                                @endif
                            </a>

                            <div class="relative" x-data="{ open: false }">
                                <button @click="open = !open" type="button"
                                        class="flex items-center gap-2 px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-sm font-medium text-slate-700 transition">
                                    <span class="h-7 w-7 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center font-semibold text-xs">
                                        {{ strtoupper(substr($authUser->name, 0, 1)) }}
                                    </span>
                                    <span class="hidden sm:inline max-w-[140px] truncate">{{ $authUser->name }}</span>
                                    <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>

                                <div x-show="open" @click.away="open = false" x-transition
                                     class="absolute right-0 mt-2 w-56 rounded-lg bg-white shadow-lg border border-slate-200 py-1.5 z-40"
                                     style="display: none;">
                                    <div class="px-4 py-2 border-b border-slate-100">
                                        <p class="text-xs text-slate-500">Masuk sebagai ({{ ucfirst($role) }})</p>
                                        <p class="text-sm font-semibold text-slate-800 truncate">{{ $authUser->email }}</p>
                                    </div>
                                    <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                                        Profil Akun
                                    </a>
                                    @if (in_array($role, ['customer', 'seller'], true))
                                        <a href="{{ route('customer.addresses.index') }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                                            Alamat Pengiriman
                                        </a>
                                        <a href="{{ route('customer.complaints.index') }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                                            Komplain Saya
                                        </a>
                                    @endif
                                    <div class="border-t border-slate-100 mt-1 pt-1">
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="w-full text-left px-4 py-2 text-sm text-rose-600 hover:bg-rose-50">
                                                Keluar
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @else
                            <a href="{{ route('login') }}" class="px-3 py-2 text-sm font-medium text-slate-700 hover:text-emerald-700">
                                Masuk
                            </a>
                            <a href="{{ route('register') }}" class="px-4 py-2 text-sm font-medium text-white bg-emerald-600 hover:bg-emerald-700 rounded-lg shadow-sm transition">
                                Daftar
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </header>

        <!-- Body: Sidebar (Admin/Seller) + Konten Utama -->
        <div class="flex-1 flex">
            @if ($hasSidebar)
                <!-- Backdrop Mobile -->
                <div x-show="sidebarOpen" @click="sidebarOpen = false"
                     class="fixed inset-0 z-20 bg-slate-900/50 lg:hidden" style="display: none;"></div>

                <!-- Sidebar Navigasi Seller / Admin -->
                <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
                       class="fixed lg:static inset-y-0 left-0 z-20 w-64 bg-slate-900 text-slate-200 flex-shrink-0 transform lg:translate-x-0 transition-transform duration-200 ease-in-out overflow-y-auto pt-16 lg:pt-0">
                    <div class="p-4 space-y-6 text-sm">
                        @if ($role === 'seller')
                            <div>
                                <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-2">Operasional Toko</p>
                                <nav class="space-y-1">
                                    <a href="{{ route('seller.dashboard') }}" class="flex items-center px-3 py-2 rounded-md {{ request()->routeIs('seller.dashboard') ? 'bg-emerald-600 text-white font-medium' : 'hover:bg-slate-800' }}">Dashboard KPI</a>
                                    <a href="{{ route('seller.products.index') }}" class="flex items-center px-3 py-2 rounded-md {{ request()->routeIs('seller.products.*') ? 'bg-emerald-600 text-white font-medium' : 'hover:bg-slate-800' }}">Produk &amp; Varian</a>
                                    <a href="{{ route('seller.stocks.index') }}" class="flex items-center px-3 py-2 rounded-md {{ request()->routeIs('seller.stocks.*') ? 'bg-emerald-600 text-white font-medium' : 'hover:bg-slate-800' }}">Stok &amp; Kartu Stok</a>
                                    <a href="{{ route('seller.orders.index') }}" class="flex items-center px-3 py-2 rounded-md {{ request()->routeIs('seller.orders.*') ? 'bg-emerald-600 text-white font-medium' : 'hover:bg-slate-800' }}">Pesanan Masuk</a>
                                    <a href="{{ route('seller.withdrawals.index') }}" class="flex items-center px-3 py-2 rounded-md {{ request()->routeIs('seller.withdrawals.*') ? 'bg-emerald-600 text-white font-medium' : 'hover:bg-slate-800' }}">Saldo &amp; Payout</a>
                                    <a href="{{ route('seller.reviews.index') }}" class="flex items-center px-3 py-2 rounded-md {{ request()->routeIs('seller.reviews.*') ? 'bg-emerald-600 text-white font-medium' : 'hover:bg-slate-800' }}">Ulasan Pembeli</a>
                                    <a href="{{ route('seller.complaints.index') }}" class="flex items-center px-3 py-2 rounded-md {{ request()->routeIs('seller.complaints.*') ? 'bg-emerald-600 text-white font-medium' : 'hover:bg-slate-800' }}">Komplain Pesanan</a>
                                    <a href="{{ route('seller.store.settings') }}" class="flex items-center px-3 py-2 rounded-md {{ request()->routeIs('seller.store.*') ? 'bg-emerald-600 text-white font-medium' : 'hover:bg-slate-800' }}">Pengaturan Toko</a>
                                    <a href="{{ route('seller.couriers.index') }}" class="flex items-center px-3 py-2 rounded-md {{ request()->routeIs('seller.couriers.*') ? 'bg-emerald-600 text-white font-medium' : 'hover:bg-slate-800' }}">Kurir Pengiriman</a>
                                </nav>
                            </div>

                            <div>
                                <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-2">Laporan Bisnis</p>
                                <nav class="space-y-1">
                                    <a href="{{ route('seller.reports.sales') }}" class="block px-3 py-1.5 rounded-md {{ request()->routeIs('seller.reports.sales') ? 'bg-emerald-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}">Penjualan Periodik</a>
                                    <a href="{{ route('seller.reports.transactions') }}" class="block px-3 py-1.5 rounded-md {{ request()->routeIs('seller.reports.transactions') ? 'bg-emerald-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}">Rincian Transaksi</a>
                                    <a href="{{ route('seller.reports.top-products') }}" class="block px-3 py-1.5 rounded-md {{ request()->routeIs('seller.reports.top-products') ? 'bg-emerald-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}">Produk Terlaris</a>
                                    <a href="{{ route('seller.reports.categories') }}" class="block px-3 py-1.5 rounded-md {{ request()->routeIs('seller.reports.categories') ? 'bg-emerald-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}">Penjualan Kategori</a>
                                    <a href="{{ route('seller.reports.inventory') }}" class="block px-3 py-1.5 rounded-md {{ request()->routeIs('seller.reports.inventory') ? 'bg-emerald-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}">Stok &amp; Stok Kritis</a>
                                    <a href="{{ route('seller.reports.stock-movements') }}" class="block px-3 py-1.5 rounded-md {{ request()->routeIs('seller.reports.stock-movements') ? 'bg-emerald-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}">Kartu Stok</a>
                                    <a href="{{ route('seller.reports.balance') }}" class="block px-3 py-1.5 rounded-md {{ request()->routeIs('seller.reports.balance') ? 'bg-emerald-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}">Mutasi Saldo &amp; Payout</a>
                                    <a href="{{ route('seller.reports.cancellations') }}" class="block px-3 py-1.5 rounded-md {{ request()->routeIs('seller.reports.cancellations') ? 'bg-emerald-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}">Batal &amp; Komplain</a>
                                </nav>
                            </div>
                        @elseif ($role === 'admin')
                            <div>
                                <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-2">Administrasi Platform</p>
                                <nav class="space-y-1">
                                    <a href="{{ route('admin.dashboard') }}" class="flex items-center px-3 py-2 rounded-md {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600 text-white font-medium' : 'hover:bg-slate-800' }}">Dashboard Eksekutif</a>
                                    <a href="{{ route('admin.stores.index') }}" class="flex items-center px-3 py-2 rounded-md {{ request()->routeIs('admin.stores.*') ? 'bg-indigo-600 text-white font-medium' : 'hover:bg-slate-800' }}">Verifikasi &amp; Toko UMKM</a>
                                    <a href="{{ route('admin.users.index') }}" class="flex items-center px-3 py-2 rounded-md {{ request()->routeIs('admin.users.*') ? 'bg-indigo-600 text-white font-medium' : 'hover:bg-slate-800' }}">Manajemen Pengguna</a>
                                    <a href="{{ route('admin.moderation.products') }}" class="flex items-center px-3 py-2 rounded-md {{ request()->routeIs('admin.moderation.products') ? 'bg-indigo-600 text-white font-medium' : 'hover:bg-slate-800' }}">Moderasi Produk</a>
                                    <a href="{{ route('admin.moderation.reviews') }}" class="flex items-center px-3 py-2 rounded-md {{ request()->routeIs('admin.moderation.reviews') ? 'bg-indigo-600 text-white font-medium' : 'hover:bg-slate-800' }}">Moderasi Ulasan</a>
                                    <a href="{{ route('admin.complaints.index') }}" class="flex items-center px-3 py-2 rounded-md {{ request()->routeIs('admin.complaints.*') ? 'bg-indigo-600 text-white font-medium' : 'hover:bg-slate-800' }}">Mediasi Sengketa</a>
                                </nav>
                            </div>

                            <div>
                                <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-2">Keuangan &amp; Master</p>
                                <nav class="space-y-1">
                                    <a href="{{ route('admin.finance.manual-payments') }}" class="block px-3 py-1.5 rounded-md {{ request()->routeIs('admin.finance.manual-payments*') ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}">Verifikasi Transfer</a>
                                    <a href="{{ route('admin.finance.withdrawals') }}" class="block px-3 py-1.5 rounded-md {{ request()->routeIs('admin.finance.withdrawals*') ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}">Proses Payout Toko</a>
                                    <a href="{{ route('admin.categories.index') }}" class="block px-3 py-1.5 rounded-md {{ request()->routeIs('admin.categories.*') ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}">Master Kategori</a>
                                    <a href="{{ route('admin.couriers.index') }}" class="block px-3 py-1.5 rounded-md {{ request()->routeIs('admin.couriers.*') ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}">Master Kurir</a>
                                    <a href="{{ route('admin.shipping-rates.index') }}" class="block px-3 py-1.5 rounded-md {{ request()->routeIs('admin.shipping-rates.*') ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}">Tarif Ongkos Kirim</a>
                                    <a href="{{ route('admin.settings.index') }}" class="block px-3 py-1.5 rounded-md {{ request()->routeIs('admin.settings.*') ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}">Pengaturan Platform</a>
                                </nav>
                            </div>

                            <div>
                                <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-2">Laporan Platform</p>
                                <nav class="space-y-1">
                                    <a href="{{ route('admin.reports.stores') }}" class="block px-3 py-1.5 rounded-md {{ request()->routeIs('admin.reports.stores') ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}">Rekapitulasi Antar-Toko</a>
                                    <a href="{{ route('admin.reports.payouts') }}" class="block px-3 py-1.5 rounded-md {{ request()->routeIs('admin.reports.payouts') ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}">Realisasi Payout</a>
                                </nav>
                            </div>
                        @endif
                    </div>
                </aside>
            @endif

            <!-- Area Konten Utama -->
            <div class="flex-1 flex flex-col min-w-0">
                @if (isset($header))
                    <div class="bg-white border-b border-slate-200">
                        <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </div>
                @elseif (View::hasSection('header'))
                    <div class="bg-white border-b border-slate-200">
                        <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
                            @yield('header')
                        </div>
                    </div>
                @endif

                <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
                    <!-- Notifikasi Flash Message -->
                    @foreach (['success' => 'emerald', 'info' => 'sky', 'warning' => 'amber', 'error' => 'rose'] as $type => $color)
                        @if (session($type))
                            <div x-data="{ show: true }" x-show="show"
                                 class="mb-4 flex items-center justify-between gap-3 rounded-lg border border-{{ $color }}-200 bg-{{ $color }}-50 px-4 py-3 text-sm text-{{ $color }}-800 shadow-sm">
                                <span>{{ session($type) }}</span>
                                <button @click="show = false" type="button" class="text-{{ $color }}-600 hover:text-{{ $color }}-900 font-bold">&times;</button>
                            </div>
                        @endif
                    @endforeach

                    @if ($errors->any())
                        <div x-data="{ show: true }" x-show="show"
                             class="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 shadow-sm">
                            <div class="flex items-center justify-between font-semibold mb-1">
                                <span>Terdapat kesalahan pada input Anda:</span>
                                <button @click="show = false" type="button" class="text-rose-600 hover:text-rose-900 font-bold">&times;</button>
                            </div>
                            <ul class="list-disc list-inside space-y-0.5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{ $slot ?? '' }}
                    @yield('content')
                </main>

                <!-- Footer -->
                <footer class="bg-white border-t border-slate-200 mt-auto">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500">
                        <p>&copy; {{ date('Y') }} <span class="font-semibold text-slate-700">{{ config('app.name', 'TokoKita') }}</span> &mdash; Platform E-Commerce Pemberdayaan UMKM Indonesia.</p>
                        <div class="flex items-center gap-4">
                            <a href="{{ route('catalog.index') }}" class="hover:text-emerald-700">Etalase Produk</a>
                            <span>&bull;</span>
                            <span>Laravel 10 &amp; MySQL</span>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
