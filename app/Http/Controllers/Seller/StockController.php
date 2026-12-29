<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Http\Requests\Seller\AdjustStockRequest;
use App\Http\Requests\Seller\RestockVariantRequest;
use App\Models\ProductVariant;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StockController extends Controller
{
    public function __construct(
        private readonly StockService $stockService
    ) {}

    /**
     * Display the seller's stock levels and low-stock indicators.
     */
    public function index(Request $request): View
    {
        $store = $request->user()->store;
        $this->authorize('manage', $store);

        $variants = ProductVariant::whereHas('product', fn ($q) => $q->where('store_id', $store->id))
            ->with('product:id,name,low_stock_threshold')
            ->paginate(20);

        return view('seller.stocks.index', compact('variants'));
    }

    /**
     * Atomically restock a product variant and record a stock movement.
     */
    public function restock(RestockVariantRequest $request, ProductVariant $variant): RedirectResponse
    {
        $this->authorize('update', $variant->product);
        $data = $request->validated();

        $this->stockService->restock($variant, (int) $data['qty'], $data['notes'] ?? null);

        return redirect()->back()->with('success', 'Stok berhasil ditambahkan.');
    }

    /**
     * Atomically adjust variant stock during stock opname.
     */
    public function adjust(AdjustStockRequest $request, ProductVariant $variant): RedirectResponse
    {
        $this->authorize('update', $variant->product);
        $data = $request->validated();

        $this->stockService->adjust($variant, (int) $data['new_stock'], $data['reason']);

        return redirect()->back()->with('success', 'Penyesuaian stok berhasil dicatat.');
    }

    /**
     * Display chronological stock movement history for a variant.
     */
    public function movements(Request $request, ProductVariant $variant): View
    {
        $this->authorize('update', $variant->product);

        $movements = $variant->stockMovements()
            ->filterDate($request->input('from'), $request->input('to'))
            ->latest('created_at')
            ->paginate(20);

        return view('seller.stocks.movements', compact('variant', 'movements'));
    }
}
