<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Http\Requests\Seller\StoreWithdrawalRequest;
use App\Services\WithdrawalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WithdrawalController extends Controller
{
    public function __construct(
        private readonly WithdrawalService $withdrawalService
    ) {}

    /**
     * Display store balance summary and withdrawal request history.
     */
    public function index(Request $request): View
    {
        $store = $request->user()->store;
        $this->authorize('manage', $store);

        $withdrawals = $store->withdrawals()->latest()->paginate(15);

        return view('seller.withdrawals.index', compact('store', 'withdrawals'));
    }

    /**
     * Show the form for creating a new payout withdrawal request.
     */
    public function create(Request $request): View
    {
        $store = $request->user()->store;
        $this->authorize('manage', $store);

        return view('seller.withdrawals.create', compact('store'));
    }

    /**
     * Atomically hold available balance and store a pending withdrawal request.
     */
    public function store(StoreWithdrawalRequest $request): RedirectResponse
    {
        $store = $request->user()->store;
        $this->authorize('manage', $store);

        $this->withdrawalService->requestWithdrawal($store, $request->validated());

        return redirect()->route('seller.withdrawals.index')
            ->with('success', 'Pengajuan penarikan dana berhasil dikirim.');
    }
}
