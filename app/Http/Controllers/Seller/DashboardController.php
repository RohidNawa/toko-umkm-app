<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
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
        $paidCount = Order::where('store_id', $store->id)->where('status', 'paid')->count();
        $shippedCount = Order::where('store_id', $store->id)->where('status', 'shipped')->count();
        $lowStockCount = ProductVariant::whereHas('product', fn ($q) => $q->where('store_id', $store->id))
            ->where('is_active', true)
            ->where('stock', '<=', 5)
            ->count();

        return view('seller.dashboard', compact('store', 'period', 'paidCount', 'shippedCount', 'lowStockCount'));
    }
}
