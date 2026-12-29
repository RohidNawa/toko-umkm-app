<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShippingRate extends Model
{
    use HasFactory;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'courier_id',
        'origin_city_id',
        'destination_city_id',
        'cost_per_kg',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'origin_city_id' => 'integer',
        'destination_city_id' => 'integer',
        'cost_per_kg' => 'decimal:2',
    ];

    /**
     * Get the courier for this shipping rate.
     */
    public function courier(): BelongsTo
    {
        return $this->belongsTo(Courier::class);
    }

    /**
     * Scope query by origin city, destination city, and courier.
     */
    public function scopeWhereOriginAndDest(Builder $query, int $originCityId, int $destCityId, int $courierId): Builder
    {
        return $query->where('origin_city_id', $originCityId)
            ->where('destination_city_id', $destCityId)
            ->where('courier_id', $courierId);
    }

    /**
     * Calculate shipping cost for the given rounded weight in kilograms.
     */
    public function calculateCost(int $weightKg): string
    {
        $kg = max(1, $weightKg);

        return number_format((float) $this->cost_per_kg * $kg, 2, '.', '');
    }
}
