<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\StoreOnboardingRequest;
use App\Models\Store;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StoreOnboardingController extends Controller
{
    /**
     * Show the store registration form or current application status.
     */
    public function create(Request $request): View
    {
        $existingStore = $request->user()->store;
        if ($existingStore && $existingStore->status !== 'rejected') {
            return view('customer.store-onboarding.status', compact('existingStore'));
        }

        return view('customer.store-onboarding.create', compact('existingStore'));
    }

    /**
     * Store a newly submitted UMKM store application.
     */
    public function store(StoreOnboardingRequest $request): RedirectResponse
    {
        $user = $request->user();
        $existingStore = $user->store;

        if ($existingStore && $existingStore->status !== 'rejected') {
            return redirect()->route('customer.store-onboarding.status');
        }

        $data = $request->validated();
        if ($request->hasFile('logo')) {
            $data['logo_path'] = $request->file('logo')->store('stores/logos', 'public');
        }
        unset($data['logo']);

        $data['status'] = 'pending';
        $data['is_open'] = false;

        Store::updateOrCreate(['user_id' => $user->id], $data);

        return redirect()->route('customer.store-onboarding.status')
            ->with('success', 'Pengajuan toko UMKM berhasil dikirim dan sedang ditinjau Admin.');
    }

    /**
     * Display the current onboarding application status.
     */
    public function status(Request $request): View
    {
        $existingStore = $request->user()->store;

        return view('customer.store-onboarding.status', compact('existingStore'));
    }
}
