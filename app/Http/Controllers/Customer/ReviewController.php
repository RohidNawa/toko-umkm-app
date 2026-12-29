<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\StoreReviewRequest;
use App\Models\Order;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReviewController extends Controller
{
    /**
     * Show the review form for unreviewed items in a completed order.
     */
    public function create(Order $order): View
    {
        $this->authorize('review', $order);
        $unreviewedItems = $order->items()->whereDoesntHave('review')->get();

        return view('customer.reviews.create', compact('order', 'unreviewedItems'));
    }

    /**
     * Store a product review and recalculate product and store ratings.
     */
    public function store(StoreReviewRequest $request, Order $order): RedirectResponse
    {
        $this->authorize('review', $order);
        $data = $request->validated();
        $orderItem = $order->items()->where('id', $data['order_item_id'])->firstOrFail();

        if ($orderItem->review()->exists()) {
            return redirect()->back()->withErrors('Item produk ini sudah pernah diulas.');
        }

        $photoPath = $request->hasFile('photo')
            ? $request->file('photo')->store('reviews', 'public')
            : null;

        DB::transaction(function () use ($request, $order, $orderItem, $data, $photoPath): void {
            Review::create([
                'user_id' => $request->user()->id,
                'store_id' => $order->store_id,
                'product_id' => $orderItem->product_id,
                'order_item_id' => $orderItem->id,
                'rating' => $data['rating'],
                'comment' => $data['comment'],
                'photo_path' => $photoPath,
                'is_visible' => true,
            ]);

            $product = $orderItem->product;
            $product->update([
                'avg_rating' => $product->reviews()->visible()->avg('rating') ?? 0,
                'reviews_count' => $product->reviews()->visible()->count(),
            ]);

            $store = $order->store;
            $store->update([
                'avg_rating' => Review::where('store_id', $store->id)->visible()->avg('rating') ?? 0,
                'reviews_count' => Review::where('store_id', $store->id)->visible()->count(),
            ]);
        });

        return redirect()->back()->with('success', 'Terima kasih, ulasan Anda telah dipublikasikan.');
    }
}
