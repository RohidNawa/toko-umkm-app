<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReportFilterRequest;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * Display cross-store transaction and platform commission summary report (LAP-11).
     */
    public function stores(ReportFilterRequest $request): View
    {
        return view('admin.reports.stores', ['filters' => $request->validated()]);
    }

    /**
     * Display platform-wide payout realization report (LAP-12).
     */
    public function payouts(ReportFilterRequest $request): View
    {
        return view('admin.reports.payouts', ['filters' => $request->validated()]);
    }
}
