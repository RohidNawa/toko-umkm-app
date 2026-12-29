<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailyProductSalesSummary extends Model
{
    use HasFactory;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'store_id',
        'product_id',
        'category_id',
        'summary_date',
        'qty_sold',
        'gross_revenue',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'summary_date' => 'date',
        'qty_sold' => 'integer',
        'gross_revenue' => 'decimal:2',
    ];

    /**
     * Get the store that sells this product.
     */
    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    /**
     * Get the product summarized by this row.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the category of the summarized product.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
