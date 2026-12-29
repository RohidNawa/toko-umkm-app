<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ModerationController extends Controller
{
    /**
     * Display products across all stores for content moderation.
     */
    public function products(): View
    {
        $products = Product::with(['store:id,name', 'category:id,name'])->latest()->paginate(20);

        return view('admin.moderation.products', compact('products'));
    }

    /**
     * Archive/takedown a violating product with an admin moderation note.
     */
    public function takedownProduct(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate(['moderation_note' => ['required', 'string', 'max:1000']]);
        $product->update([
            'status' => 'archived_by_admin',
            'moderation_note' => $validated['moderation_note'],
        ]);

        return redirect()->back()->with('success', 'Produk berhasil dinonaktifkan oleh Admin.');
    }

    /**
     * Display customer reviews across the platform for moderation.
     */
    public function reviews(): View
    {
        $reviews = Review::with(['user:id,name', 'product:id,name', 'store:id,name'])->latest()->paginate(20);

        return view('admin.moderation.reviews', compact('reviews'));
    }

    /**
     * Hide an inappropriate review and recalculate product and store ratings.
     */
    public function hideReview(Review $review): RedirectResponse
    {
        DB::transaction(function () use ($review): void {
            $review->update(['is_visible' => false]);

            $product = $review->product;
            $product->update([
                'avg_rating' => $product->reviews()->visible()->avg('rating') ?? 0,
                'reviews_count' => $product->reviews()->visible()->count(),
            ]);

            $store = $review->store;
            $store->update([
                'avg_rating' => Review::where('store_id', $store->id)->visible()->avg('rating') ?? 0,
                'reviews_count' => Review::where('store_id', $store->id)->visible()->count(),
            ]);
        });

        return redirect()->back()->with('success', 'Ulasan berhasil disembunyikan.');
    }
}
