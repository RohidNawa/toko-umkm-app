<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class OrderItem extends Model
{
    use HasFactory;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'order_id',
        'product_id',
        'product_variant_id',
        'product_name_snapshot',
        'variant_snapshot',
        'unit_price_snapshot',
        'weight_gram_snapshot',
        'qty',
        'subtotal',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'unit_price_snapshot' => 'decimal:2',
        'weight_gram_snapshot' => 'integer',
        'qty' => 'integer',
        'subtotal' => 'decimal:2',
    ];

    /**
     * Get the parent order.
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Get the product referenced by this order item.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the product variant referenced by this order item.
     */
    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }

    /**
     * Get the review written for this order item (max 1).
     */
    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }
}
