<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_CONFIRMED = 'confirmed';
    public const STATUS_SHIPPING = 'shipping';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';

    public const PAYMENT_METHOD_MOMO = 'momo';

    public const PAYMENT_METHODS = [
        self::PAYMENT_METHOD_MOMO,
    ];

    public const PAYMENT_STATUS_UNPAID = 'unpaid';
    public const PAYMENT_STATUS_PENDING = 'pending';
    public const PAYMENT_STATUS_PAID = 'paid';
    public const PAYMENT_STATUS_FAILED = 'failed';
    public const PAYMENT_STATUS_CANCELLED = 'cancelled';

    public const PAYMENT_STATUS_LABELS = [
        self::PAYMENT_STATUS_UNPAID    => 'Chưa thanh toán',
        self::PAYMENT_STATUS_PENDING   => 'Chờ thanh toán online',
        self::PAYMENT_STATUS_PAID      => 'Đã thanh toán',
        self::PAYMENT_STATUS_FAILED    => 'Thanh toán thất bại',
        self::PAYMENT_STATUS_CANCELLED => 'Đã hủy thanh toán',
    ];

    public const STATUS_LABELS = [
        self::STATUS_PENDING   => 'Chưa xác nhận',
        self::STATUS_CONFIRMED => 'Đã xác nhận',
        self::STATUS_SHIPPING  => 'Đang giao',
        self::STATUS_COMPLETED => 'Đã thanh toán',
        self::STATUS_CANCELLED => 'Đã hủy',
    ];

    protected $table = 'orders';

    protected $fillable = [
        'order_code',
        'user_id',
        'promotion_id',
        'customer_name',
        'customer_phone',
        'customer_email',
        'shipping_address',
        'payment_method',
        'payment_status',
        'paid_at',
        'subtotal',
        'discount_amount',
        'total_amount',
        'note',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'user_id'         => 'integer',
            'promotion_id'    => 'integer',
            'subtotal'        => 'float',
            'discount_amount' => 'float',
            'total_amount'    => 'float',
            'paid_at'         => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function promotion(): BelongsTo
    {
        return $this->belongsTo(Promotion::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class)->orderBy('id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'order_id')->latest('id');
    }

    public function latestPayment(): HasOne
    {
        return $this->hasOne(Payment::class, 'order_id')->latestOfMany();
    }

    public function isPaid(): bool
    {
        return $this->payment_status === self::PAYMENT_STATUS_PAID || $this->status === self::STATUS_COMPLETED;
    }

    public function canCancel(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isFinalized(): bool
    {
        return in_array($this->status, [self::STATUS_COMPLETED, self::STATUS_CANCELLED], true);
    }
}
