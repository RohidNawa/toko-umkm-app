<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class CatalogController extends Controller
{
    /**
     * Display the public product catalog with search and multi-criteria filters.
     */
    public function index(Request $request): View
    {
        $categories = Cache::remember('active_categories_tree', 3600, function () {
            return Category::active()->whereNull('parent_id')->with('children')->orderBy('name')->get();
        });

        $products = Product::query()
            ->active()
            ->whereHas('store', fn ($q) => $q->where('status', 'approved')->where('is_open', true))
            ->when($request->filled('q'), fn ($q) => $q->where('name', 'like', '%'.$request->string('q').'%'))
            ->when($request->filled('category'), fn ($q) => $q->where('category_id', $request->integer('category')))
            ->when($request->filled('min_price'), fn ($q) => $q->where('price', '>=', $request->input('min_price')))
            ->when($request->filled('max_price'), fn ($q) => $q->where('price', '<=', $request->input('max_price')))
            ->when($request->filled('rating'), fn ($q) => $q->where('avg_rating', '>=', $request->input('rating')))
            ->with(['store:id,name,slug,city_id,avg_rating', 'category:id,name,slug', 'thumbnail'])
            ->orderByDesc('total_sold')
            ->paginate(16)
            ->withQueryString();

        return view('catalog.index', compact('products', 'categories'));
    }

    /**
     * Display a public UMKM store profile and its active product catalog.
     */
    public function showStore(Store $store): View
    {
        abort_if($store->status !== 'approved', 404);

        $products = $store->products()
            ->active()
            ->with(['thumbnail', 'category:id,name'])
            ->latest()
            ->paginate(16);

        return view('catalog.store', compact('store', 'products'));
    }
}
