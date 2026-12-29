<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ResolveComplaintRequest;
use App\Models\Complaint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ComplaintController extends Controller
{
    /**
     * Display open and seller-responded complaints awaiting Admin mediation.
     */
    public function index(): View
    {
        $complaints = Complaint::whereIn('status', ['open', 'responded_by_seller'])
            ->with(['order:id,order_number', 'store:id,name', 'user:id,name'])
            ->latest()
            ->paginate(15);

        return view('admin.complaints.index', compact('complaints'));
    }

    /**
     * Display complaint details, buyer evidence, and seller response side by side.
     */
    public function show(Complaint $complaint): View
    {
        $complaint->load(['order.items', 'evidences', 'messages.sender', 'user', 'store']);

        return view('admin.complaints.show', compact('complaint'));
    }

    /**
     * Resolve a complaint dispute in favor of either buyer refund or seller payout.
     */
    public function resolve(ResolveComplaintRequest $request, Complaint $complaint): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($request, $complaint, $data): void {
            $locked = Complaint::lockForUpdate()->findOrFail($complaint->id);
            $order = $locked->order()->lockForUpdate()->firstOrFail();

            $isRefund = $data['decision'] === 'refund';

            $locked->update([
                'status' => $isRefund ? 'resolved_refund' : 'resolved_seller',
                'admin_note' => $data['admin_note'],
                'resolved_by' => $request->user()->id,
                'resolved_at' => now(),
            ]);

            $order->update([
                'status' => $isRefund ? 'refunded' : 'completed',
                'completed_at' => $isRefund ? null : now(),
                'completed_by' => $isRefund ? null : 'admin',
            ]);

            $order->statusHistories()->create([
                'status' => $order->status,
                'actor_type' => 'admin',
                'note' => $data['admin_note'],
            ]);
        });

        return redirect()->back()->with('success', 'Keputusan mediasi komplain berhasil disimpan.');
    }
}
