<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartItem extends Model
{
    use HasFactory;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'cart_id',
        'product_variant_id',
        'qty',
        'is_selected',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'qty' => 'integer',
        'is_selected' => 'boolean',
    ];

    /**
     * Get the cart that contains this item.
     */
    public function cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class);
    }

    /**
     * Get the product variant referenced by this cart item.
     */
    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }

    /**
     * Calculate the line subtotal using active promo or variant price.
     */
    public function getSubtotal(): string
    {
        $product = $this->variant->product;
        $unitPrice = $product->isPromoActive()
            ? (float) $product->promo_price
            : (float) $this->variant->price;

        return number_format($unitPrice * $this->qty, 2, '.', '');
    }
}
