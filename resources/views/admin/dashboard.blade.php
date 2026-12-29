<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-slate-800 leading-tight">
                Dashboard Eksekutif Platform — TokoKita
            </h2>
            <p class="text-xs text-slate-500 mt-0.5">
                Diperbarui: {{ $lastUpdatedAt }} (auto-refresh setiap 5 menit)
            </p>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-medium text-slate-500 uppercase">Total GMV Selesai</p>
            <p class="mt-2 text-2xl font-bold text-indigo-600">Rp {{ number_format($totalGmv, 0, ',', '.') }}</p>
            <p class="text-xs text-slate-500 mt-1">{{ number_format($completedOrders, 0, ',', '.') }} transaksi selesai</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-medium text-slate-500 uppercase">Pendapatan Komisi</p>
            <p class="mt-2 text-2xl font-bold text-emerald-600">Rp {{ number_format($totalCommission, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-medium text-slate-500 uppercase">Toko Aktif / Pending</p>
            <p class="mt-2 text-2xl font-bold text-slate-800">{{ $activeStores }} <span class="text-sm font-normal text-amber-600">/ {{ $pendingStores }} pending</span></p>
            <p class="text-xs text-slate-500 mt-1">{{ number_format($totalBuyers, 0, ',', '.') }} pembeli terdaftar</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-medium text-slate-500 uppercase">Antrean Payout / Komplain</p>
            <p class="mt-2 text-2xl font-bold text-rose-600">{{ $pendingWithdrawals }} <span class="text-sm font-normal text-slate-500">/ {{ $openComplaints }} komplain</span></p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
            <h3 class="text-base font-semibold text-slate-900 mb-4">Tren GMV &amp; Komisi Bulanan (12 Bulan)</h3>
            <div class="relative h-72">
                <canvas id="gmvTrendChart"></canvas>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
            <h3 class="text-base font-semibold text-slate-900 mb-4">Pertumbuhan Pembeli &amp; Toko Baru (6 Bulan)</h3>
            <div class="relative h-72">
                <canvas id="growthChart"></canvas>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
        <h3 class="text-base font-semibold text-slate-900 mb-4">Distribusi Kategori Teratas (berdasarkan GMV)</h3>
        @if (empty($categoryDistribution['labels']))
            <p class="text-sm text-slate-500">Belum ada data transaksi selesai untuk ditampilkan.</p>
        @else
            <div class="relative h-72 max-w-md mx-auto">
                <canvas id="categoryDistributionChart"></canvas>
            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <script>
        const gmvTrendData = @json($gmvTrend);
        const growthChartData = @json($growthChart);
        const categoryDistData = @json($categoryDistribution);

        new Chart(document.getElementById('gmvTrendChart'), {
            type: 'line',
            data: {
                labels: gmvTrendData.labels,
                datasets: [
                    {
                        label: 'GMV (Rp)',
                        data: gmvTrendData.gmv,
                        borderColor: '#4f46e5',
                        backgroundColor: 'rgba(79, 70, 229, 0.1)',
                        fill: true,
                        tension: 0.35
                    },
                    {
                        label: 'Komisi Platform (Rp)',
                        data: gmvTrendData.commission,
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        fill: true,
                        tension: 0.35
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: (ctx) => ctx.dataset.label + ': Rp ' + Number(ctx.parsed.y).toLocaleString('id-ID')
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

        new Chart(document.getElementById('growthChart'), {
            type: 'bar',
            data: {
                labels: growthChartData.labels,
                datasets: [
                    {
                        label: 'Pembeli Baru',
                        data: growthChartData.users,
                        backgroundColor: '#3b82f6'
                    },
                    {
                        label: 'Toko Baru',
                        data: growthChartData.stores,
                        backgroundColor: '#f59e0b'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 } }
                }
            }
        });

        if (categoryDistData.labels.length > 0) {
            new Chart(document.getElementById('categoryDistributionChart'), {
                type: 'doughnut',
                data: {
                    labels: categoryDistData.labels,
                    datasets: [{
                        data: categoryDistData.values,
                        backgroundColor: ['#4f46e5', '#10b981', '#f59e0b', '#ef4444', '#06b6d4', '#8b5cf6'],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom' },
                        tooltip: {
                            callbacks: {
                                label: (ctx) => ctx.label + ': Rp ' + Number(ctx.parsed).toLocaleString('id-ID')
                            }
                        }
                    }
                }
            });
        }

        // Auto-refresh KPI dashboard setiap 5 menit (300.000 ms)
        setTimeout(() => window.location.reload(), 300000);
    </script>
</x-app-layout>
