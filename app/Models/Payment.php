<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'order_id',
        'gateway',
        'razorpay_order_id',
        'razorpay_payment_id',
        'razorpay_signature',
        'idempotency_key',
        'currency_code',
        'amount',
        'amount_minor',
        'status',
        'failure_reason',
        'gateway_response',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'float',
            'amount_minor' => 'integer',
            'gateway_response' => 'array',
            'verified_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
