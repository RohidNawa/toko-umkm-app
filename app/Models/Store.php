<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Store extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'name',
        'slug',
        'category_name',
        'description',
        'logo_path',
        'banner_path',
        'city_id',
        'district',
        'address',
        'phone',
        'operating_hours',
        'status',
        'is_open',
        'bank_name',
        'account_number',
        'account_holder',
        'pending_balance',
        'available_balance',
        'avg_rating',
        'reviews_count',
        'verified_at',
        'rejection_reason',
        'suspension_reason',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'city_id' => 'integer',
        'is_open' => 'boolean',
        'pending_balance' => 'decimal:2',
        'available_balance' => 'decimal:2',
        'avg_rating' => 'decimal:2',
        'reviews_count' => 'integer',
        'verified_at' => 'datetime',
    ];

    /**
     * Get the seller user who owns this store.
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get all products belonging to this store.
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Get all couriers enabled by this store.
     */
    public function couriers(): BelongsToMany
    {
        return $this->belongsToMany(Courier::class, 'store_couriers')->withTimestamps();
    }

    /**
     * Get all orders received by this store.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Get all balance ledger entries for this store.
     */
    public function balanceLedgers(): HasMany
    {
        return $this->hasMany(StoreBalanceLedger::class);
    }

    /**
     * Get all withdrawal requests submitted by this store.
     */
    public function withdrawals(): HasMany
    {
        return $this->hasMany(Withdrawal::class);
    }

    /**
     * Determine whether the store is approved and currently open for checkout.
     */
    public function isOpenForCheckout(): bool
    {
        return $this->status === 'approved' && $this->is_open;
    }
}
