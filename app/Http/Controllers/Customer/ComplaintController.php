<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\StoreComplaintRequest;
use App\Models\Complaint;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ComplaintController extends Controller
{
    /**
     * Display a listing of complaints filed by the customer.
     */
    public function index(Request $request): View
    {
        $complaints = Complaint::where('user_id', $request->user()->id)
            ->with(['order', 'store'])
            ->latest()
            ->paginate(10);

        return view('customer.complaints.index', compact('complaints'));
    }

    /**
     * Show the complaint submission form for a shipped order.
     */
    public function create(Order $order): View
    {
        $this->authorize('complain', $order);

        return view('customer.complaints.create', compact('order'));
    }

    /**
     * Store a newly submitted order complaint and evidence photos.
     */
    public function store(StoreComplaintRequest $request, Order $order): RedirectResponse
    {
        $this->authorize('complain', $order);
        $data = $request->validated();

        $complaint = DB::transaction(function () use ($request, $order, $data): Complaint {
            $complaint = Complaint::create([
                'order_id' => $order->id,
                'user_id' => $request->user()->id,
                'store_id' => $order->store_id,
                'issue_type' => $data['issue_type'],
                'description' => $data['description'],
                'expected_solution' => $data['expected_solution'],
                'status' => 'open',
            ]);

            foreach ($request->file('photos') as $idx => $photo) {
                $path = $photo->store('complaints', 'public');
                $complaint->evidences()->create([
                    'image_path' => $path,
                    'sort_order' => $idx + 1,
                ]);
            }

            $order->update(['status' => 'complained']);
            $order->statusHistories()->create([
                'status' => 'complained',
                'actor_type' => 'buyer',
                'note' => "Komplain diajukan: {$data['issue_type']}",
            ]);

            return $complaint;
        });

        return redirect()->route('customer.complaints.show', $complaint)
            ->with('success', 'Komplain berhasil diajukan dan sedang ditinjau.');
    }

    /**
     * Display complaint details, evidence photos, and resolution messages.
     */
    public function show(Complaint $complaint): View
    {
        abort_if($complaint->user_id !== auth()->id(), 403);
        $complaint->load(['order.items', 'evidences', 'messages.sender']);

        return view('customer.complaints.show', compact('complaint'));
    }
}
