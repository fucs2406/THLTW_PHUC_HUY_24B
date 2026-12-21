<?php

namespace App\Http\Resources;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                     => $this->id,
            'order_id'               => $this->order_id,
            'user_id'                => $this->user_id,
            'payment_method'         => $this->payment_method,
            'provider'               => $this->provider,
            'transaction_code'       => $this->transaction_code,
            'gateway_order_id'       => $this->gateway_order_id,
            'gateway_transaction_id' => $this->gateway_transaction_id,
            'amount'                 => $this->amount,
            'currency'               => $this->currency,
            'gateway_amount'         => $this->gateway_amount,
            'status'                 => $this->status,
            'status_label'           => Payment::STATUS_LABELS[$this->status] ?? $this->status,
            'pay_url'                => $this->pay_url,
            'qr_code_url'            => $this->qr_code_url,
            'response_payload'       => $this->response_payload,
            'paid_at'                => $this->paid_at?->toISOString(),
            'order'                  => new OrderResource($this->whenLoaded('order')),
            'created_at'             => $this->created_at?->toISOString(),
            'updated_at'             => $this->updated_at?->toISOString(),
        ];
    }
}
