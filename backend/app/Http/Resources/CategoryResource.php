<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'name'        => $this->name,
            'slug'        => $this->slug,
            'parent_id'   => $this->parent_id,
            'sort_order'  => $this->sort_order,
            'is_featured' => $this->is_featured,
            'status'      => $this->status,
            'image'       => $this->image,
            'description' => $this->description,
            // chỉ xuất hiện khi controller đã with('children')
            'children'    => CategoryResource::collection(
                              $this->whenLoaded('children')),
            'deleted_at'  => $this->whenNotNull($this->deleted_at?->toISOString()),
        ];
    }
}
