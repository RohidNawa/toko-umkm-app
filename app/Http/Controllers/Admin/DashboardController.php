<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\Order;
use App\Models\Store;
use App\Models\User;
use App\Models\Withdrawal;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the executive platform dashboard and growth metrics (LAP-10).
     */
    public function index(Request $request): View
    {
        $range = $request->string('range', 'current_month')->toString();
        $totalGmv = Order::where('status', 'completed')->sum('subtotal');
        $totalCommission = Order::where('status', 'completed')->sum('platform_fee');
        $activeStores = Store::where('status', 'approved')->count();
        $pendingStores = Store::where('status', 'pending')->count();
        $pendingWithdrawals = Withdrawal::where('status', 'pending')->count();
        $openComplaints = Complaint::whereIn('status', ['open', 'responded_by_seller'])->count();
        $totalBuyers = User::where('role', 'customer')->count();

        return view('admin.dashboard', compact(
            'range',
            'totalGmv',
            'totalCommission',
            'activeStores',
            'pendingStores',
            'pendingWithdrawals',
            'openComplaints',
            'totalBuyers'
        ));
    }
}
