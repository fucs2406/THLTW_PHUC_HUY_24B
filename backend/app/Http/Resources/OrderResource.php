<?php

namespace App\Http\Resources;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'order_code'       => $this->order_code,
            'user_id'          => $this->user_id,
            'promotion_id'     => $this->promotion_id,
            'customer_name'    => $this->customer_name,
            'customer_phone'   => $this->customer_phone,
            'customer_email'   => $this->customer_email,
            'shipping_address' => $this->shipping_address,
            'payment_method'       => $this->payment_method,
            'payment_status'       => $this->payment_status ?? Order::PAYMENT_STATUS_UNPAID,
            'payment_status_label' => Order::PAYMENT_STATUS_LABELS[$this->payment_status ?? Order::PAYMENT_STATUS_UNPAID] ?? ($this->payment_status ?? Order::PAYMENT_STATUS_UNPAID),
            'paid_at'              => $this->paid_at?->toISOString(),
            'subtotal'             => $this->subtotal,
            'discount_amount'      => $this->discount_amount,
            'total_amount'         => $this->total_amount,
            'note'                 => $this->note,
            'status'               => $this->status,
            'status_label'         => Order::STATUS_LABELS[$this->status] ?? $this->status,
            'latest_payment'       => new PaymentResource($this->whenLoaded('latestPayment')),
            'payments'             => PaymentResource::collection($this->whenLoaded('payments')),
            'items'                => OrderItemResource::collection($this->whenLoaded('items')),
            'status_histories' => OrderStatusHistoryResource::collection($this->whenLoaded('statusHistories')),
            'created_at'       => $this->created_at?->toISOString(),
            'updated_at'       => $this->updated_at?->toISOString(),
        ];
    }
}
