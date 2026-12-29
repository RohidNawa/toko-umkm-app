<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Http\Requests\Seller\UpdateProductPromoRequest;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProductPromoController extends Controller
{
    /**
     * Show the scheduled promo discount configuration form for a product.
     */
    public function edit(Product $product): View
    {
        $this->authorize('update', $product);

        return view('seller.products.promo', compact('product'));
    }

    /**
     * Update the product's scheduled discount promo.
     */
    public function update(UpdateProductPromoRequest $request, Product $product): RedirectResponse
    {
        $this->authorize('update', $product);
        $data = $request->validated();

        $promoPrice = $data['promo_type'] === 'percent'
            ? (float) $product->price * (1 - ((float) $data['promo_value'] / 100))
            : (float) $data['promo_value'];

        if ($promoPrice <= 0 || $promoPrice >= (float) $product->price) {
            return redirect()->back()->withErrors('Harga promo harus lebih rendah dari harga normal dan lebih dari Rp 0.');
        }

        $product->update([
            'promo_type' => $data['promo_type'],
            'promo_value' => $data['promo_value'],
            'promo_price' => round($promoPrice, 2),
            'promo_start_at' => $data['promo_start_at'],
            'promo_end_at' => $data['promo_end_at'],
        ]);

        return redirect()->back()->with('success', 'Pengaturan promo produk berhasil disimpan.');
    }

    /**
     * Deactivate and clear the product's scheduled promo.
     */
    public function destroy(Product $product): RedirectResponse
    {
        $this->authorize('update', $product);
        $product->update([
            'promo_type' => null,
            'promo_value' => null,
            'promo_price' => null,
            'promo_start_at' => null,
            'promo_end_at' => null,
        ]);

        return redirect()->back()->with('success', 'Promo produk berhasil dinonaktifkan.');
    }
}
