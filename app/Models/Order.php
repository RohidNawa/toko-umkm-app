<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'payment_group_id',
        'user_id',
        'store_id',
        'order_number',
        'status',
        'shipping_recipient_name',
        'shipping_phone',
        'shipping_province',
        'shipping_city_id',
        'shipping_city_name',
        'shipping_district',
        'shipping_postal_code',
        'shipping_detail_address',
        'courier_name',
        'shipping_cost',
        'subtotal',
        'discount_total',
        'platform_fee',
        'net_amount',
        'buyer_note',
        'cancelled_by',
        'cancellation_reason',
        'processed_at',
        'shipped_at',
        'auto_complete_at',
        'completed_at',
        'completed_by',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'shipping_city_id' => 'integer',
        'shipping_cost' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'discount_total' => 'decimal:2',
        'platform_fee' => 'decimal:2',
        'net_amount' => 'decimal:2',
        'processed_at' => 'datetime',
        'shipped_at' => 'datetime',
        'auto_complete_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    /**
     * Get the parent payment group for this order.
     */
    public function paymentGroup(): BelongsTo
    {
        return $this->belongsTo(PaymentGroup::class);
    }

    /**
     * Get the buyer user who placed this order.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the store fulfilling this order.
     */
    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    /**
     * Get all line items in this order.
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Get the shipment tracking record for this order.
     */
    public function shipment(): HasOne
    {
        return $this->hasOne(Shipment::class);
    }

    /**
     * Get the chronological status history of this order.
     */
    public function statusHistories(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class)->orderBy('created_at');
    }

    /**
     * Get the active or submitted complaint associated with this order.
     */
    public function activeComplaint(): HasOne
    {
        return $this->hasOne(Complaint::class);
    }
}
