<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Http\Requests\Seller\StoreWithdrawalRequest;
use App\Models\Store;
use App\Models\StoreBalanceLedger;
use App\Models\Withdrawal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class WithdrawalController extends Controller
{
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
        $data = $request->validated();

        DB::transaction(function () use ($store, $data): void {
            $lockedStore = Store::lockForUpdate()->findOrFail($store->id);
            $amount = (float) $data['amount'];

            if ((float) $lockedStore->available_balance < $amount) {
                abort(422, 'Saldo dapat ditarik tidak mencukupi.');
            }

            $lockedStore->decrement('available_balance', $amount);

            $withdrawal = Withdrawal::create([
                'store_id' => $lockedStore->id,
                'amount' => $amount,
                'bank_name' => $lockedStore->bank_name,
                'account_number' => $lockedStore->account_number,
                'account_holder' => $lockedStore->account_holder,
                'status' => 'pending',
                'notes' => $data['notes'] ?? null,
            ]);

            StoreBalanceLedger::create([
                'store_id' => $lockedStore->id,
                'withdrawal_id' => $withdrawal->id,
                'type' => 'withdrawal_hold',
                'balance_type' => 'available',
                'amount' => -$amount,
                'description' => 'Penahanan dana pengajuan penarikan saldo',
            ]);
        });

        return redirect()->route('seller.withdrawals.index')
            ->with('success', 'Pengajuan penarikan dana berhasil dikirim.');
    }
}
