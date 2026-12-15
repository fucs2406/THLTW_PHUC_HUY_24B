<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    protected $table = 'promotions';

    protected $fillable = [
        'code',
        'name',
        'discount_type',
        'discount_value',
        'min_order_value',
        'usage_limit',
        'used_count',
        'start_date',
        'end_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'discount_value'  => 'float',
            'min_order_value' => 'float',
            'usage_limit'     => 'integer',
            'used_count'      => 'integer',
            'start_date'      => 'datetime',
            'end_date'        => 'datetime',
            'status'          => 'integer',
        ];
    }
}
