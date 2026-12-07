<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use SoftDeletes;

    protected $table = 'categories';

    protected $fillable = [
        'parent_id',
        'name',
        'slug',
        'description',
        'image',
        'sort_order',
        'is_featured',
        'status',
    ];

    // Ép kiểu dữ liệu khi đọc từ CSDL
    protected function casts(): array
    {
        return [
            'parent_id'   => 'integer',
            'sort_order'  => 'integer',
            'is_featured' => 'integer',
            'status'      => 'integer',
        ];
    }

    // Quan hệ: danh mục con thuộc về một danh mục cha
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    // Quan hệ: một danh mục có nhiều danh mục con
    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    // Quan hệ: một danh mục có nhiều sản phẩm
    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'category_id');
    }

    // Scope: Category::active() -> lọc status = 1
    public function scopeActive(Builder $query): void
    {
        $query->where('status', 1);
    }
}
