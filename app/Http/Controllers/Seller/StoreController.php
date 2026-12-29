<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Http\Requests\Seller\UpdateStoreBankRequest;
use App\Http\Requests\Seller\UpdateStoreProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StoreController extends Controller
{
    /**
     * Display the seller store profile, operating status, and payout bank settings.
     */
    public function settings(Request $request): View
    {
        $store = $request->user()->store;
        $this->authorize('manage', $store);

        return view('seller.store.settings', compact('store'));
    }

    /**
     * Update the store profile, operating hours, logo, or banner.
     */
    public function updateProfile(UpdateStoreProfileRequest $request): RedirectResponse
    {
        $store = $request->user()->store;
        $this->authorize('manage', $store);

        $data = $request->validated();
        if ($request->hasFile('logo')) {
            $data['logo_path'] = $request->file('logo')->store('stores/logos', 'public');
        }
        if ($request->hasFile('banner')) {
            $data['banner_path'] = $request->file('banner')->store('stores/banners', 'public');
        }
        unset($data['logo'], $data['banner']);

        $store->update($data);

        return redirect()->back()->with('success', 'Profil toko berhasil diperbarui.');
    }

    /**
     * Toggle the store's open/temporarily-closed status.
     */
    public function toggleOpen(Request $request): RedirectResponse
    {
        $store = $request->user()->store;
        $this->authorize('manage', $store);

        $store->update(['is_open' => ! $store->is_open]);

        $message = $store->is_open ? 'Toko dibuka kembali.' : 'Toko ditutup sementara.';

        return redirect()->back()->with('success', $message);
    }

    /**
     * Update the store's payout bank account details.
     */
    public function updateBank(UpdateStoreBankRequest $request): RedirectResponse
    {
        $store = $request->user()->store;
        $this->authorize('manage', $store);

        $store->update($request->safe()->only(['bank_name', 'account_number', 'account_holder']));

        return redirect()->back()->with('success', 'Rekening pencairan dana berhasil diperbarui.');
    }
}
