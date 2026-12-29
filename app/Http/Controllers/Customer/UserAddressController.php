<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\StoreUserAddressRequest;
use App\Models\UserAddress;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class UserAddressController extends Controller
{
    /**
     * Display a listing of the customer's shipping addresses.
     */
    public function index(Request $request): View
    {
        $addresses = $request->user()->addresses()->orderByDesc('is_default')->get();

        return view('customer.addresses.index', compact('addresses'));
    }

    /**
     * Show the form for creating a new shipping address.
     */
    public function create(): View
    {
        return view('customer.addresses.create');
    }

    /**
     * Store a newly created shipping address in storage.
     */
    public function store(StoreUserAddressRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();
        $isFirst = ! $user->addresses()->exists();
        $data['is_default'] = (bool) ($data['is_default'] ?? false) || $isFirst;

        DB::transaction(function () use ($user, $data): void {
            if ($data['is_default']) {
                $user->addresses()->update(['is_default' => false]);
            }
            $user->addresses()->create($data);
        });

        return redirect()->route('customer.addresses.index')->with('success', 'Alamat pengiriman berhasil disimpan.');
    }

    /**
     * Show the form for editing the specified shipping address.
     */
    public function edit(UserAddress $address): View
    {
        $this->authorize('update', $address);

        return view('customer.addresses.edit', compact('address'));
    }

    /**
     * Update the specified shipping address in storage.
     */
    public function update(StoreUserAddressRequest $request, UserAddress $address): RedirectResponse
    {
        $this->authorize('update', $address);
        $data = $request->validated();

        DB::transaction(function () use ($address, $data): void {
            if ((bool) ($data['is_default'] ?? false)) {
                $address->user->addresses()->update(['is_default' => false]);
            }
            $address->update($data);
        });

        return redirect()->route('customer.addresses.index')->with('success', 'Alamat pengiriman diperbarui.');
    }

    /**
     * Set the specified shipping address as the default address.
     */
    public function setDefault(UserAddress $address): RedirectResponse
    {
        $this->authorize('update', $address);
        $address->setAsDefault();

        return redirect()->back()->with('success', 'Alamat utama berhasil diubah.');
    }

    /**
     * Remove the specified shipping address from storage.
     */
    public function destroy(UserAddress $address): RedirectResponse
    {
        $this->authorize('delete', $address);
        $wasDefault = $address->is_default;
        $user = $address->user;
        $address->delete();

        if ($wasDefault) {
            $user->addresses()->latest()->first()?->update(['is_default' => true]);
        }

        return redirect()->route('customer.addresses.index')->with('success', 'Alamat berhasil dihapus.');
    }
}
