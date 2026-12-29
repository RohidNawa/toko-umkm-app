<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Http\Requests\Seller\StoreProductVariantRequest;
use App\Http\Requests\Seller\UpdateProductVariantRequest;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\StockMovement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProductVariantController extends Controller
{
    /**
     * Display all variants belonging to the given product.
     */
    public function index(Product $product): View
    {
        $this->authorize('update', $product);
        $variants = $product->variants()->get();

        return view('seller.variants.index', compact('product', 'variants'));
    }

    /**
     * Show the form for creating a new product variant.
     */
    public function create(Product $product): View
    {
        $this->authorize('update', $product);

        return view('seller.variants.create', compact('product'));
    }

    /**
     * Store a newly created variant and record initial stock movement.
     */
    public function store(StoreProductVariantRequest $request, Product $product): RedirectResponse
    {
        $this->authorize('update', $product);
        $data = $request->validated();

        DB::transaction(function () use ($product, $data): void {
            $variant = $product->variants()->create([
                'sku' => $data['sku'],
                'attribute_summary' => $data['attribute_summary'],
                'price' => $data['price'],
                'stock' => $data['stock'],
                'weight_gram' => $data['weight_gram'],
                'is_default' => false,
                'is_active' => true,
            ]);

            $product->variants()->where('is_default', true)->update(['is_active' => false]);

            StockMovement::create([
                'product_variant_id' => $variant->id,
                'store_id' => $product->store_id,
                'movement_type' => 'initial',
                'qty_change' => $data['stock'],
                'stock_before' => 0,
                'stock_after' => $data['stock'],
                'reference_type' => 'Manual',
                'notes' => "Stok awal varian {$data['attribute_summary']}",
            ]);
        });

        return redirect()->route('seller.products.variants.index', $product)->with('success', 'Varian berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified variant.
     */
    public function edit(ProductVariant $variant): View
    {
        $this->authorize('update', $variant->product);

        return view('seller.variants.edit', compact('variant'));
    }

    /**
     * Update the specified product variant.
     */
    public function update(UpdateProductVariantRequest $request, ProductVariant $variant): RedirectResponse
    {
        $this->authorize('update', $variant->product);
        $variant->update($request->validated());

        return redirect()->route('seller.products.variants.index', $variant->product)
            ->with('success', 'Varian produk berhasil diperbarui.');
    }

    /**
     * Soft delete a product variant while ensuring at least one active variant remains.
     */
    public function destroy(ProductVariant $variant): RedirectResponse
    {
        $product = $variant->product;
        $this->authorize('update', $product);

        if ($product->variants()->active()->count() <= 1) {
            return redirect()->back()->withErrors('Produk harus memiliki minimal 1 varian aktif.');
        }

        $variant->delete();

        return redirect()->back()->with('success', 'Varian produk berhasil dinonaktifkan.');
    }
}
