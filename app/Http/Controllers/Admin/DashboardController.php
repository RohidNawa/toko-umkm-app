<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\Order;
use App\Models\Store;
use App\Models\User;
use App\Models\Withdrawal;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the executive platform dashboard and growth metrics (LAP-10).
     */
    public function index(Request $request): View
    {
        $range = $request->string('range', 'current_month')->toString();
        $totalGmv = (float) Order::where('status', 'completed')->sum('subtotal');
        $completedOrders = Order::where('status', 'completed')->count();
        $totalCommission = (float) Order::where('status', 'completed')->sum('platform_fee');
        $activeStores = Store::where('status', 'approved')->count();
        $pendingStores = Store::where('status', 'pending')->count();
        $pendingWithdrawals = Withdrawal::where('status', 'pending')->count();
        $openComplaints = Complaint::whereIn('status', ['open', 'responded_by_seller'])->count();
        $totalBuyers = User::where('role', 'customer')->count();

        // Tren GMV & Komisi bulanan (12 bulan terakhir - Line Chart)
        $startMonth = Carbon::now()->subMonths(11)->startOfMonth();
        $gmvRows = Order::where('status', 'completed')
            ->where('completed_at', '>=', $startMonth)
            ->selectRaw("DATE_FORMAT(completed_at, '%Y-%m') as ym")
            ->selectRaw('COALESCE(SUM(subtotal), 0) as gmv')
            ->selectRaw('COALESCE(SUM(platform_fee), 0) as commission')
            ->groupBy(DB::raw("DATE_FORMAT(completed_at, '%Y-%m')"))
            ->orderBy('ym')
            ->get()
            ->keyBy('ym');

        $gmvLabels = [];
        $gmvValues = [];
        $commissionValues = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $key = $month->format('Y-m');
            $gmvLabels[] = $month->format('M Y');
            $gmvValues[] = (float) ($gmvRows->get($key)->gmv ?? 0);
            $commissionValues[] = (float) ($gmvRows->get($key)->commission ?? 0);
        }

        $gmvTrend = [
            'labels' => $gmvLabels,
            'gmv' => $gmvValues,
            'commission' => $commissionValues,
        ];

        // Pertumbuhan pengguna & toko baru (6 bulan terakhir - Bar Chart)
        $growthStart = Carbon::now()->subMonths(5)->startOfMonth();
        $userRows = User::where('role', 'customer')
            ->where('created_at', '>=', $growthStart)
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as ym, COUNT(*) as total")
            ->groupBy(DB::raw("DATE_FORMAT(created_at, '%Y-%m')"))
            ->pluck('total', 'ym');
        $storeRows = Store::where('created_at', '>=', $growthStart)
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as ym, COUNT(*) as total")
            ->groupBy(DB::raw("DATE_FORMAT(created_at, '%Y-%m')"))
            ->pluck('total', 'ym');

        $growthLabels = [];
        $newUsers = [];
        $newStores = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $key = $month->format('Y-m');
            $growthLabels[] = $month->format('M Y');
            $newUsers[] = (int) ($userRows->get($key) ?? 0);
            $newStores[] = (int) ($storeRows->get($key) ?? 0);
        }

        $growthChart = [
            'labels' => $growthLabels,
            'users' => $newUsers,
            'stores' => $newStores,
        ];

        // Distribusi kategori teratas (Doughnut Chart)
        $categoryRows = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->leftJoin('product_variants', 'order_items.product_variant_id', '=', 'product_variants.id')
            ->leftJoin('products', 'product_variants.product_id', '=', 'products.id')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
            ->where('orders.status', 'completed')
            ->selectRaw('COALESCE(categories.name, "Lainnya") as name, SUM(order_items.subtotal) as total')
            ->groupBy('categories.name')
            ->orderByDesc('total')
            ->limit(6)
            ->get();

        $categoryDistribution = [
            'labels' => $categoryRows->pluck('name')->values()->all(),
            'values' => $categoryRows->pluck('total')->map(fn ($v) => (float) $v)->values()->all(),
        ];

        $lastUpdatedAt = now()->format('d M Y H:i:s');

        return view('admin.dashboard', compact(
            'range',
            'totalGmv',
            'completedOrders',
            'totalCommission',
            'activeStores',
            'pendingStores',
            'pendingWithdrawals',
            'openComplaints',
            'totalBuyers',
            'gmvTrend',
            'growthChart',
            'categoryDistribution',
            'lastUpdatedAt'
        ));
    }
}
