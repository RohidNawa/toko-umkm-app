<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Http\Requests\Seller\UpdateStoreCourierRequest;
use App\Models\Courier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CourierController extends Controller
{
    /**
     * Display the store's supported courier configuration form.
     */
    public function index(Request $request): View
    {
        $store = $request->user()->store;
        $this->authorize('manage', $store);

        $couriers = Courier::active()->get();
        $activeCourierIds = $store->couriers()->pluck('couriers.id')->toArray();

        return view('seller.couriers.index', compact('store', 'couriers', 'activeCourierIds'));
    }

    /**
     * Synchronize enabled couriers for the seller's store.
     */
    public function update(UpdateStoreCourierRequest $request): RedirectResponse
    {
        $store = $request->user()->store;
        $this->authorize('manage', $store);

        DB::transaction(function () use ($store, $request): void {
            $store->couriers()->sync($request->validated('courier_ids'));
        });

        return redirect()->back()->with('success', 'Pengaturan jasa kurir toko berhasil disimpan.');
    }
}
