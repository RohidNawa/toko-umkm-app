<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

class UserAddress extends Model
{
    use HasFactory;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'label',
        'recipient_name',
        'phone',
        'province',
        'city_id',
        'city_name',
        'district',
        'postal_code',
        'detail_address',
        'is_default',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'city_id' => 'integer',
        'is_default' => 'boolean',
    ];

    /**
     * Get the user that owns this address.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Set this address as the user's default shipping address.
     */
    public function setAsDefault(): void
    {
        DB::transaction(function (): void {
            self::where('user_id', $this->user_id)->update(['is_default' => false]);
            $this->update(['is_default' => true]);
        });
    }
}
