<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StoreController extends Controller
{
    /**
     * Display a listing of UMKM stores filtered by approval status.
     */
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        $stores = Store::with('owner:id,name,email')
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(15);

        return view('admin.stores.index', compact('stores', 'status'));
    }

    /**
     * Display store application details for Admin verification.
     */
    public function show(Store $store): View
    {
        $store->load(['owner', 'couriers']);

        return view('admin.stores.show', compact('store'));
    }

    /**
     * Approve a pending UMKM store and promote its owner role to seller.
     */
    public function approve(Store $store): RedirectResponse
    {
        DB::transaction(function () use ($store): void {
            $store->update([
                'status' => 'approved',
                'verified_at' => now(),
                'is_open' => true,
                'rejection_reason' => null,
            ]);

            $store->owner()->update(['role' => 'seller']);
        });

        return redirect()->back()->with('success', 'Toko UMKM berhasil disetujui.');
    }

    /**
     * Reject a pending UMKM store application with a mandatory reason.
     */
    public function reject(Request $request, Store $store): RedirectResponse
    {
        $validated = $request->validate(['rejection_reason' => ['required', 'string', 'max:1000']]);
        $store->update([
            'status' => 'rejected',
            'is_open' => false,
            'rejection_reason' => $validated['rejection_reason'],
        ]);

        return redirect()->back()->with('success', 'Pengajuan toko ditolak.');
    }

    /**
     * Suspend an active UMKM store due to policy violations.
     */
    public function suspend(Request $request, Store $store): RedirectResponse
    {
        $validated = $request->validate(['suspension_reason' => ['required', 'string', 'max:1000']]);
        $store->update([
            'status' => 'suspended',
            'is_open' => false,
            'suspension_reason' => $validated['suspension_reason'],
        ]);

        return redirect()->back()->with('warning', 'Toko telah ditangguhkan.');
    }

    /**
     * Restore a suspended UMKM store back to approved status.
     */
    public function unsuspend(Store $store): RedirectResponse
    {
        $store->update([
            'status' => 'approved',
            'suspension_reason' => null,
        ]);

        return redirect()->back()->with('success', 'Toko berhasil diaktifkan kembali.');
    }
}
