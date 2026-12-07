<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    protected $table = 'products';

    protected $fillable = [
        'category_id',
        'brand_id',
        'name',
        'slug',
        'sku',
        'price',
        'sale_price',
        'stock',
        'image',
        'description',
        'is_featured',
        'sold_count',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'category_id' => 'integer',
            'brand_id'    => 'integer',
            'price'       => 'float',
            'sale_price'  => 'float',
            'stock'       => 'integer',
            'is_featured' => 'integer',
            'sold_count'  => 'integer',
            'status'      => 'integer',
        ];
    }

    // Quan hệ: sản phẩm thuộc về một danh mục
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    // Quan hệ: sản phẩm thuộc về một thương hiệu
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'brand_id');
    }

    // Scope: Product::active() -> lọc status = 1
    public function scopeActive(Builder $query): void
    {
        $query->where('status', 1);
    }
}
