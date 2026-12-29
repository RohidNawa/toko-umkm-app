<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ResolveComplaintRequest;
use App\Models\Complaint;
use App\Services\ComplaintService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ComplaintController extends Controller
{
    public function __construct(
        private readonly ComplaintService $complaintService
    ) {}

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
        $this->complaintService->resolve($complaint, $request->validated(), $request->user()->id);

        return redirect()->back()->with('success', 'Keputusan mediasi komplain berhasil disimpan.');
    }
}
