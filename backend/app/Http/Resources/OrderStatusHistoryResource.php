<?php

namespace App\Http\Resources;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderStatusHistoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'order_id'     => $this->order_id,
            'status'       => $this->status,
            'status_label' => Order::STATUS_LABELS[$this->status] ?? $this->status,
            'note'         => $this->note,
            'changed_by'   => $this->changed_by,
            'user'         => new UserResource($this->whenLoaded('changedBy')),
            'created_at'   => $this->created_at?->toISOString(),
        ];
    }
}
