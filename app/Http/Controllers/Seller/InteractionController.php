<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class InteractionController extends Controller
{
    /**
     * Display customer product reviews for the seller's store.
     */
    public function reviews(Request $request): View
    {
        $store = $request->user()->store;
        $this->authorize('manage', $store);

        $reviews = Review::where('store_id', $store->id)
            ->with(['product:id,name', 'user:id,name'])
            ->latest()
            ->paginate(15);

        return view('seller.reviews.index', compact('reviews'));
    }

    /**
     * Post an official seller reply to a customer review.
     */
    public function replyReview(Request $request, Review $review): RedirectResponse
    {
        $this->authorize('reply', $review);
        $validated = $request->validate(['seller_reply' => ['required', 'string', 'max:1000']]);

        $review->update([
            'seller_reply' => $validated['seller_reply'],
            'seller_replied_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Balasan ulasan berhasil dikirim.');
    }

    /**
     * Display complaints submitted against the seller's store.
     */
    public function complaints(Request $request): View
    {
        $store = $request->user()->store;
        $this->authorize('manage', $store);

        $complaints = Complaint::where('store_id', $store->id)
            ->with(['order:id,order_number', 'user:id,name'])
            ->latest()
            ->paginate(15);

        return view('seller.complaints.index', compact('complaints'));
    }

    /**
     * Display details and evidence of a specific complaint.
     */
    public function showComplaint(Complaint $complaint): View
    {
        $this->authorize('respond', $complaint);
        $complaint->load(['order.items', 'evidences', 'messages.sender']);

        return view('seller.complaints.show', compact('complaint'));
    }

    /**
     * Submit seller response and optional packing evidence for a complaint.
     */
    public function respondComplaint(Request $request, Complaint $complaint): RedirectResponse
    {
        $this->authorize('respond', $complaint);
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'attachment' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $attachmentPath = $request->hasFile('attachment')
            ? $request->file('attachment')->store('complaints/seller', 'public')
            : null;

        DB::transaction(function () use ($request, $complaint, $validated, $attachmentPath): void {
            $complaint->messages()->create([
                'user_id' => $request->user()->id,
                'message' => $validated['message'],
                'attachment_path' => $attachmentPath,
            ]);

            $complaint->update(['status' => 'responded_by_seller']);
        });

        return redirect()->back()->with('success', 'Tanggapan komplain berhasil dikirim.');
    }
}
