<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CartResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $items = $this->relationLoaded('items') ? $this->items : collect();

        return [
            'id'             => $this->id,
            'user_id'        => $this->user_id,
            'total_items'    => $items->count(),
            'total_quantity' => (int) $items->sum('quantity'),
            'total_amount'   => round((float) $items->sum(fn ($item) => $item->subtotal()), 2),
            'items'          => CartItemResource::collection($this->whenLoaded('items')),
            'created_at'     => $this->created_at?->toISOString(),
            'updated_at'     => $this->updated_at?->toISOString(),
        ];
    }
}
