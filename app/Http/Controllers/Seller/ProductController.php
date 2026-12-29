<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Http\Requests\Seller\StoreProductRequest;
use App\Http\Requests\Seller\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Display a paginated listing of the seller's products.
     */
    public function index(Request $request): View
    {
        $store = $request->user()->store;
        $this->authorize('manage', $store);

        $products = $store->products()
            ->with(['category:id,name', 'thumbnail'])
            ->latest()
            ->paginate(15);

        return view('seller.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new product.
     */
    public function create(Request $request): View
    {
        $this->authorize('manage', $request->user()->store);
        $categories = Category::active()->whereNotNull('parent_id')->orderBy('name')->get();

        return view('seller.products.create', compact('categories'));
    }

    /**
     * Store a newly created product, multi-images, default variant, and initial stock movement.
     */
    public function store(StoreProductRequest $request): RedirectResponse
    {
        $store = $request->user()->store;
        $this->authorize('manage', $store);
        $data = $request->validated();

        DB::transaction(function () use ($request, $store, $data): void {
            $product = Product::create([
                'store_id' => $store->id,
                'category_id' => $data['category_id'],
                'name' => $data['name'],
                'slug' => Str::slug($data['name']).'-'.Str::lower(Str::random(6)),
                'sku' => $data['sku'],
                'description' => $data['description'],
                'condition' => $data['condition'],
                'price' => $data['price'],
                'weight_gram' => $data['weight_gram'],
                'low_stock_threshold' => $data['low_stock_threshold'],
                'min_order' => $data['min_order'],
                'status' => $data['status'],
            ]);

            foreach ($request->file('images') as $idx => $image) {
                $path = $image->store('products', 'public');
                $product->images()->create([
                    'image_path' => $path,
                    'is_thumbnail' => $idx === (int) $data['thumbnail_index'],
                    'sort_order' => $idx + 1,
                ]);
            }

            $variant = $product->variants()->create([
                'sku' => $data['sku'].'-DEFAULT',
                'attribute_summary' => 'Default',
                'price' => $data['price'],
                'stock' => $data['initial_stock'],
                'weight_gram' => $data['weight_gram'],
                'is_default' => true,
                'is_active' => true,
            ]);

            StockMovement::create([
                'product_variant_id' => $variant->id,
                'store_id' => $store->id,
                'movement_type' => 'initial',
                'qty_change' => $data['initial_stock'],
                'stock_before' => 0,
                'stock_after' => $data['initial_stock'],
                'reference_type' => 'Manual',
                'notes' => 'Stok awal pembuatan produk',
            ]);
        });

        return redirect()->route('seller.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    /**
     * Display the specified product details for the seller.
     */
    public function show(Product $product): View
    {
        $this->authorize('update', $product);
        $product->load(['images', 'variants', 'category']);

        return view('seller.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified product.
     */
    public function edit(Product $product): View
    {
        $this->authorize('update', $product);
        $categories = Category::active()->whereNotNull('parent_id')->orderBy('name')->get();
        $product->load(['images', 'variants']);

        return view('seller.products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified product in storage.
     */
    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $this->authorize('update', $product);
        $data = $request->validated();
        unset($data['images']);

        DB::transaction(function () use ($request, $product, $data): void {
            $product->update($data);

            if ($request->hasFile('images')) {
                $nextOrder = ($product->images()->max('sort_order') ?? 0) + 1;
                foreach ($request->file('images') as $image) {
                    $product->images()->create([
                        'image_path' => $image->store('products', 'public'),
                        'is_thumbnail' => false,
                        'sort_order' => $nextOrder++,
                    ]);
                }
            }
        });

        return redirect()->route('seller.products.index')->with('success', 'Perubahan produk berhasil disimpan.');
    }

    /**
     * Soft delete the specified product.
     */
    public function destroy(Product $product): RedirectResponse
    {
        $this->authorize('delete', $product);
        $product->delete();

        return redirect()->route('seller.products.index')->with('success', 'Produk berhasil dihapus.');
    }
}
