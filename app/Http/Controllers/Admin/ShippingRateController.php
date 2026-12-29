<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreShippingRateRequest;
use App\Models\Courier;
use App\Models\ShippingRate;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ShippingRateController extends Controller
{
    /**
     * Display a listing of inter-city shipping rates.
     */
    public function index(): View
    {
        $rates = ShippingRate::with('courier:id,name')->latest()->paginate(20);

        return view('admin.shipping-rates.index', compact('rates'));
    }

    /**
     * Show the form for creating a new shipping rate.
     */
    public function create(): View
    {
        $couriers = Courier::active()->get();

        return view('admin.shipping-rates.create', compact('couriers'));
    }

    /**
     * Store or update a shipping rate route in storage.
     */
    public function store(StoreShippingRateRequest $request): RedirectResponse
    {
        $data = $request->validated();

        ShippingRate::updateOrCreate(
            [
                'courier_id' => $data['courier_id'],
                'origin_city_id' => $data['origin_city_id'],
                'destination_city_id' => $data['destination_city_id'],
            ],
            ['cost_per_kg' => $data['cost_per_kg']]
        );

        return redirect()->route('admin.shipping-rates.index')->with('success', 'Tarif ongkos kirim berhasil disimpan.');
    }

    /**
     * Show the form for editing the specified shipping rate.
     */
    public function edit(ShippingRate $shippingRate): View
    {
        $couriers = Courier::active()->get();

        return view('admin.shipping-rates.edit', compact('shippingRate', 'couriers'));
    }

    /**
     * Update the specified shipping rate in storage.
     */
    public function update(StoreShippingRateRequest $request, ShippingRate $shippingRate): RedirectResponse
    {
        $shippingRate->update($request->validated());

        return redirect()->route('admin.shipping-rates.index')->with('success', 'Tarif ongkos kirim diperbarui.');
    }

    /**
     * Remove the specified shipping rate from storage.
     */
    public function destroy(ShippingRate $shippingRate): RedirectResponse
    {
        $shippingRate->delete();

        return redirect()->route('admin.shipping-rates.index')->with('success', 'Tarif ongkos kirim dihapus.');
    }
}
