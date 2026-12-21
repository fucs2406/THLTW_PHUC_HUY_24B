<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_PAID = 'paid';
    public const STATUS_FAILED = 'failed';
    public const STATUS_CANCELLED = 'cancelled';

    public const STATUS_LABELS = [
        self::STATUS_PENDING   => 'Chờ thanh toán',
        self::STATUS_PAID      => 'Đã thanh toán',
        self::STATUS_FAILED    => 'Thanh toán thất bại',
        self::STATUS_CANCELLED => 'Đã hủy',
    ];

    protected $table = 'payments';

    protected $fillable = [
        'order_id',
        'user_id',
        'payment_method',
        'provider',
        'transaction_code',
        'gateway_order_id',
        'gateway_transaction_id',
        'amount',
        'currency',
        'gateway_amount',
        'status',
        'pay_url',
        'qr_code_url',
        'request_payload',
        'response_payload',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'order_id'         => 'integer',
            'user_id'          => 'integer',
            'amount'           => 'float',
            'gateway_amount'   => 'float',
            'request_payload'  => 'array',
            'response_payload' => 'array',
            'paid_at'          => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function isPaid(): bool
    {
        return $this->status === self::STATUS_PAID;
    }
}
