<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="font-semibold text-xl text-slate-800 leading-tight">
                    Dashboard Toko — {{ $store->name }}
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Diperbarui: {{ $lastUpdatedAt }} (auto-refresh setiap 5 menit)
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <form method="GET" action="{{ route('seller.dashboard') }}" class="flex items-center gap-2">
                    <select name="period" onchange="this.form.submit()" class="rounded-lg border-slate-300 text-xs py-1.5">
                        <option value="today" @selected($period === 'today')>Hari Ini</option>
                        <option value="7d" @selected($period === '7d')>7 Hari Terakhir</option>
                        <option value="30d" @selected($period === '30d')>30 Hari Terakhir</option>
                        <option value="month" @selected($period === 'month')>Bulan Berjalan</option>
                    </select>
                </form>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $store->is_open ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                    {{ $store->is_open ? 'Toko Buka' : 'Tutup Sementara' }}
                </span>
            </div>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-medium text-slate-500 uppercase">Omzet Periode Ini</p>
            <p class="mt-2 text-2xl font-bold text-indigo-600">Rp {{ number_format($periodRevenue, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-medium text-slate-500 uppercase">Saldo Dapat Ditarik</p>
            <p class="mt-2 text-2xl font-bold text-emerald-600">Rp {{ number_format((float) $store->available_balance, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-medium text-slate-500 uppercase">Pesanan Perlu Diproses</p>
            <p class="mt-2 text-2xl font-bold text-amber-600">{{ $paidCount }}</p>
            <p class="text-xs text-slate-500 mt-1">{{ $shippedCount }} sedang dikirim</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-medium text-slate-500 uppercase">Produk Stok Kritis</p>
            <p class="mt-2 text-2xl font-bold text-rose-600">{{ $lowStockCount }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
            <h3 class="text-base font-semibold text-slate-900 mb-4">Tren Pendapatan Toko</h3>
            <div class="relative h-72">
                <canvas id="revenueTrendChart"></canvas>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
            <h3 class="text-base font-semibold text-slate-900 mb-4">Komposisi Status Pesanan</h3>
            <div class="relative h-72 flex items-center justify-center">
                <canvas id="orderStatusChart"></canvas>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
        <h3 class="text-base font-semibold text-slate-900 mb-3">5 Produk Terlaris (Periode Terpilih)</h3>
        @if ($topProducts->isEmpty())
            <p class="text-sm text-slate-500">Belum ada penjualan selesai pada periode ini.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead>
                        <tr class="text-left text-xs font-semibold text-slate-500 uppercase">
                            <th class="py-2 pr-4">Produk</th>
                            <th class="py-2 pr-4 text-right">Unit Terjual</th>
                            <th class="py-2 text-right">Total Nilai</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($topProducts as $product)
                            <tr>
                                <td class="py-2 pr-4 text-slate-800">{{ $product->product_name }}</td>
                                <td class="py-2 pr-4 text-right font-medium text-slate-700">{{ number_format($product->total_qty, 0, ',', '.') }}</td>
                                <td class="py-2 text-right font-semibold text-emerald-700">Rp {{ number_format((float) $product->total_revenue, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <script>
        const revenueTrendData = @json($revenueTrend);
        const orderStatusData = @json($orderStatusChart);

        new Chart(document.getElementById('revenueTrendChart'), {
            type: 'line',
            data: {
                labels: revenueTrendData.labels,
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: revenueTrendData.values,
                    borderColor: '#4f46e5',
                    backgroundColor: 'rgba(79, 70, 229, 0.12)',
                    fill: true,
                    tension: 0.35,
                    pointRadius: 3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: (ctx) => 'Rp ' + Number(ctx.parsed.y).toLocaleString('id-ID')
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: (val) => 'Rp ' + Number(val).toLocaleString('id-ID')
                        }
                    }
                }
            }
        });

        new Chart(document.getElementById('orderStatusChart'), {
            type: 'doughnut',
            data: {
                labels: orderStatusData.labels,
                datasets: [{
                    data: orderStatusData.values,
                    backgroundColor: ['#94a3b8', '#f59e0b', '#3b82f6', '#6366f1', '#10b981', '#ef4444'],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });

        // Auto-refresh KPI dashboard setiap 5 menit (300.000 ms)
        setTimeout(() => window.location.reload(), 300000);
    </script>
</x-app-layout>
