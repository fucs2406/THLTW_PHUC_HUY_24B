<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CartItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $product = $this->product;
        $isAvailable = $product !== null
            && $product->deleted_at === null
            && (int) $product->status === 1
            && (int) $product->stock >= (int) $this->quantity;

        return [
            'id'           => $this->id,
            'cart_id'      => $this->cart_id,
            'product_id'   => $this->product_id,
            'quantity'     => $this->quantity,
            'price'        => $this->unitPrice(),
            'subtotal'     => $this->subtotal(),
            'is_available' => $isAvailable,
            'product'      => new ProductResource($this->whenLoaded('product')),
            'created_at'   => $this->created_at?->toISOString(),
            'updated_at'   => $this->updated_at?->toISOString(),
        ];
    }
}
