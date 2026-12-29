<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailyStoreSalesSummary extends Model
{
    use HasFactory;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'store_id',
        'summary_date',
        'completed_orders_count',
        'cancelled_orders_count',
        'items_sold_count',
        'gross_sales',
        'discount_total',
        'shipping_total',
        'platform_fee_total',
        'net_revenue',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'summary_date' => 'date',
        'completed_orders_count' => 'integer',
        'cancelled_orders_count' => 'integer',
        'items_sold_count' => 'integer',
        'gross_sales' => 'decimal:2',
        'discount_total' => 'decimal:2',
        'shipping_total' => 'decimal:2',
        'platform_fee_total' => 'decimal:2',
        'net_revenue' => 'decimal:2',
    ];

    /**
     * Get the store associated with this daily sales summary.
     */
    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }
}
