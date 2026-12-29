<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReportFilterRequest;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * Display periodic sales and net revenue report (LAP-02).
     */
    public function sales(ReportFilterRequest $request): View
    {
        $store = $request->user()->store;
        $this->authorize('manage', $store);

        return view('seller.reports.sales', ['store' => $store, 'filters' => $request->validated()]);
    }

    /**
     * Display detailed transaction order report (LAP-03).
     */
    public function transactions(ReportFilterRequest $request): View
    {
        $store = $request->user()->store;
        $this->authorize('manage', $store);

        return view('seller.reports.transactions', ['store' => $store, 'filters' => $request->validated()]);
    }

    /**
     * Display top-selling products and catalog performance report (LAP-04).
     */
    public function topProducts(ReportFilterRequest $request): View
    {
        $store = $request->user()->store;
        $this->authorize('manage', $store);

        return view('seller.reports.top-products', ['store' => $store, 'filters' => $request->validated()]);
    }

    /**
     * Display sales performance by product category report (LAP-05).
     */
    public function categories(ReportFilterRequest $request): View
    {
        $store = $request->user()->store;
        $this->authorize('manage', $store);

        return view('seller.reports.categories', ['store' => $store, 'filters' => $request->validated()]);
    }

    /**
     * Display inventory status and low-stock alert report (LAP-06).
     */
    public function inventory(Request $request): View
    {
        $store = $request->user()->store;
        $this->authorize('manage', $store);

        return view('seller.reports.inventory', compact('store'));
    }

    /**
     * Display chronological stock card movement report (LAP-07).
     */
    public function stockMovements(ReportFilterRequest $request): View
    {
        $store = $request->user()->store;
        $this->authorize('manage', $store);

        return view('seller.reports.stock-movements', ['store' => $store, 'filters' => $request->validated()]);
    }

    /**
     * Display store balance ledger and payout report (LAP-08).
     */
    public function balance(ReportFilterRequest $request): View
    {
        $store = $request->user()->store;
        $this->authorize('manage', $store);

        return view('seller.reports.balance', ['store' => $store, 'filters' => $request->validated()]);
    }

    /**
     * Display order cancellation, complaint, and return report (LAP-09).
     */
    public function cancellations(ReportFilterRequest $request): View
    {
        $store = $request->user()->store;
        $this->authorize('manage', $store);

        return view('seller.reports.cancellations', ['store' => $store, 'filters' => $request->validated()]);
    }
}
