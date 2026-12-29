<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Shipment extends Model
{
    use HasFactory;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'order_id',
        'courier_name',
        'tracking_number',
        'notes',
        'shipped_at',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'shipped_at' => 'datetime',
    ];

    /**
     * Get the order associated with this shipment.
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
