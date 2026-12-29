<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'store_id',
        'category_id',
        'name',
        'slug',
        'sku',
        'description',
        'condition',
        'price',
        'promo_type',
        'promo_value',
        'promo_price',
        'promo_start_at',
        'promo_end_at',
        'weight_gram',
        'low_stock_threshold',
        'min_order',
        'status',
        'moderation_note',
        'views_count',
        'total_sold',
        'avg_rating',
        'reviews_count',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'price' => 'decimal:2',
        'promo_value' => 'decimal:2',
        'promo_price' => 'decimal:2',
        'promo_start_at' => 'datetime',
        'promo_end_at' => 'datetime',
        'weight_gram' => 'integer',
        'low_stock_threshold' => 'integer',
        'min_order' => 'integer',
        'views_count' => 'integer',
        'total_sold' => 'integer',
        'avg_rating' => 'decimal:2',
        'reviews_count' => 'integer',
    ];

    /**
     * Get the store that owns this product.
     */
    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    /**
     * Get the category of this product.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get all product images ordered by sort_order.
     */
    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    /**
     * Get the primary thumbnail image for this product.
     */
    public function thumbnail(): HasOne
    {
        return $this->hasOne(ProductImage::class)->where('is_thumbnail', true);
    }

    /**
     * Get all variants of this product.
     */
    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    /**
     * Get all reviews for this product.
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Scope query to only active products.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    /**
     * Determine whether the product's scheduled promo is currently active.
     */
    public function isPromoActive(): bool
    {
        if ($this->promo_price === null || $this->promo_start_at === null || $this->promo_end_at === null) {
            return false;
        }

        return now()->between($this->promo_start_at, $this->promo_end_at);
    }

    /**
     * Get the effective selling price (promo price if active, otherwise normal price).
     */
    public function getActivePrice(): string
    {
        return $this->isPromoActive() ? (string) $this->promo_price : (string) $this->price;
    }
}
