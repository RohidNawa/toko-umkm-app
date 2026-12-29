<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class ProductPublicController extends Controller
{
    /**
     * Display public product details, variants, store info, and visible reviews.
     */
    public function show(string $slug): View
    {
        $product = Product::query()
            ->where('slug', $slug)
            ->active()
            ->with(['images', 'variants' => fn ($q) => $q->active(), 'store', 'category'])
            ->firstOrFail();

        $product->increment('views_count');

        $reviews = $product->reviews()
            ->visible()
            ->with('user:id,name,avatar')
            ->latest()
            ->paginate(5);

        return view('catalog.show', compact('product', 'reviews'));
    }
}
