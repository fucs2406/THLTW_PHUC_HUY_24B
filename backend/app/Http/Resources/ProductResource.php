<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'category_id' => $this->category_id,
            'brand_id'    => $this->brand_id,
            'name'        => $this->name,
            'slug'        => $this->slug,
            'sku'         => $this->sku,
            'price'       => $this->price,
            'sale_price'  => $this->sale_price,
            'stock'       => $this->stock,
            'qty'         => $this->stock,
            'image'       => $this->image,
            'description' => $this->description,
            'is_featured' => $this->is_featured,
            'sold_count'  => $this->sold_count,
            'status'      => $this->status,
            'category'    => new CategoryResource($this->whenLoaded('category')),
            'brand'       => new BrandResource($this->whenLoaded('brand')),
            'created_at'  => $this->created_at?->toISOString(),
            'updated_at'  => $this->updated_at?->toISOString(),
            'deleted_at'  => $this->whenNotNull($this->deleted_at?->toISOString()),
        ];
    }
}
