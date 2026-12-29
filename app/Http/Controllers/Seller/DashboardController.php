<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\ProductVariant;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the seller store KPI dashboard and analytics charts (LAP-01).
     */
    public function index(Request $request): View
    {
        $store = $request->user()->store;
        $this->authorize('manage', $store);

        $period = $request->string('period', '30d')->toString();
        $startDate = match ($period) {
            'today' => Carbon::today(),
            '7d' => Carbon::today()->subDays(6),
            'month' => Carbon::now()->startOfMonth(),
            default => Carbon::today()->subDays(29),
        };

        $paidCount = Order::where('store_id', $store->id)->where('status', 'paid')->count();
        $shippedCount = Order::where('store_id', $store->id)->where('status', 'shipped')->count();
        $lowStockCount = ProductVariant::whereHas('product', fn ($q) => $q->where('store_id', $store->id))
            ->where('is_active', true)
            ->where('stock', '<=', 5)
            ->count();

        $periodRevenue = (float) Order::where('store_id', $store->id)
            ->where('status', 'completed')
            ->where('completed_at', '>=', $startDate)
            ->sum('subtotal');

        // Tren pendapatan harian (Line Chart)
        $revenueRows = Order::where('store_id', $store->id)
            ->where('status', 'completed')
            ->where('completed_at', '>=', $startDate)
            ->selectRaw('DATE(completed_at) as date, COALESCE(SUM(subtotal), 0) as total')
            ->groupBy(DB::raw('DATE(completed_at)'))
            ->orderBy('date')
            ->get()
            ->keyBy('date');

        $revenueLabels = [];
        $revenueValues = [];
        $cursor = $startDate->copy();
        $today = Carbon::today();
        while ($cursor->lte($today)) {
            $key = $cursor->toDateString();
            $revenueLabels[] = $cursor->format('d M');
            $revenueValues[] = (float) ($revenueRows->get($key)->total ?? 0);
            $cursor->addDay();
        }

        $revenueTrend = [
            'labels' => $revenueLabels,
            'values' => $revenueValues,
        ];

        // Komposisi status pesanan (Donut Chart)
        $statusMap = [
            'pending_payment' => 'Menunggu Bayar',
            'paid' => 'Dibayar',
            'processing' => 'Diproses',
            'shipped' => 'Dikirim',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
        ];
        $statusCounts = Order::where('store_id', $store->id)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $orderStatusChart = [
            'labels' => array_values($statusMap),
            'values' => array_map(fn ($key) => (int) ($statusCounts->get($key) ?? 0), array_keys($statusMap)),
        ];

        // 5 Produk Terlaris
        $topProducts = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.store_id', $store->id)
            ->where('orders.status', 'completed')
            ->where('orders.completed_at', '>=', $startDate)
            ->selectRaw('order_items.product_name, SUM(order_items.quantity) as total_qty, SUM(order_items.subtotal) as total_revenue')
            ->groupBy('order_items.product_name')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        $lastUpdatedAt = now()->format('d M Y H:i:s');

        return view('seller.dashboard', compact(
            'store',
            'period',
            'paidCount',
            'shippedCount',
            'lowStockCount',
            'periodRevenue',
            'revenueTrend',
            'orderStatusChart',
            'topProducts',
            'lastUpdatedAt'
        ));
    }
}
