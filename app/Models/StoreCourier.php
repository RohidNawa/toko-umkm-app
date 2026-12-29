<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StoreCourier extends Model
{
    use HasFactory;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'store_id',
        'courier_id',
    ];

    /**
     * Get the store associated with this courier mapping.
     */
    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    /**
     * Get the courier associated with this store mapping.
     */
    public function courier(): BelongsTo
    {
        return $this->belongsTo(Courier::class);
    }
}
