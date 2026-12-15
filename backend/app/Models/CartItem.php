<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartItem extends Model
{
    protected $table = 'cart_items';

    protected $fillable = [
        'cart_id',
        'product_id',
        'quantity',
    ];

    protected function casts(): array
    {
        return [
            'cart_id'    => 'integer',
            'product_id' => 'integer',
            'quantity'   => 'integer',
        ];
    }

    public function cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class, 'cart_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function unitPrice(): float
    {
        $product = $this->product;

        if (! $product) {
            return 0.0;
        }

        return (float) ($product->sale_price ?? $product->price);
    }

    public function subtotal(): float
    {
        return round($this->unitPrice() * $this->quantity, 2);
    }
}
