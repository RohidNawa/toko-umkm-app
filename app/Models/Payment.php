<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'payment_group_id',
        'method',
        'snap_token',
        'payment_url',
        'proof_path',
        'sender_name',
        'bank_name',
        'transfer_date',
        'status',
        'verified_by',
        'rejection_reason',
        'raw_payload',
        'paid_at',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'transfer_date' => 'date',
        'raw_payload' => 'array',
        'paid_at' => 'datetime',
    ];

    /**
     * Get the payment group associated with this payment.
     */
    public function paymentGroup(): BelongsTo
    {
        return $this->belongsTo(PaymentGroup::class);
    }

    /**
     * Get the admin user who verified the manual payment.
     */
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
