<?php

namespace App\Services\Payments;

use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaymentService
{
    public function __construct(
        private readonly MoMoGateway $momoGateway,
    ) {}

    public function createForOrder(Order $order, string $method = Order::PAYMENT_METHOD_MOMO, array $options = []): Payment
    {
        $method = strtolower(trim($method));

        if ($method !== Order::PAYMENT_METHOD_MOMO) {
            throw new \InvalidArgumentException("Hệ thống chỉ hỗ trợ thanh toán qua MoMo.");
        }

        $transactionCode = $this->generateTransactionCode($order->id);

        $payment = Payment::create([
            'order_id'         => $order->id,
            'user_id'          => $order->user_id,
            'payment_method'   => Order::PAYMENT_METHOD_MOMO,
            'provider'         => Order::PAYMENT_METHOD_MOMO,
            'transaction_code' => $transactionCode,
            'amount'           => $order->total_amount,
            'currency'         => 'VND',
            'gateway_amount'   => $order->total_amount,
            'status'           => Payment::STATUS_PENDING,
        ]);

        $order->update([
            'payment_method' => Order::PAYMENT_METHOD_MOMO,
            'payment_status' => Order::PAYMENT_STATUS_PENDING,
        ]);

        $gatewayResult = $this->momoGateway->createPayment(
            $order,
            $payment,
            $options['return_url'] ?? null
        );

        $payment->update([
            'gateway_order_id' => $gatewayResult['gateway_order_id'] ?? null,
            'currency'         => $gatewayResult['currency'] ?? 'VND',
            'gateway_amount'   => $gatewayResult['gateway_amount'] ?? $order->total_amount,
            'pay_url'          => $gatewayResult['pay_url'] ?? null,
            'qr_code_url'      => $gatewayResult['qr_code_url'] ?? null,
            'request_payload'  => $gatewayResult['request_payload'] ?? null,
            'response_payload' => $gatewayResult['response_payload'] ?? null,
        ]);

        return $payment->refresh();
    }

    public function markAsPaid(
        Payment $payment,
        ?string $gatewayTransactionId = null,
        array $responsePayload = [],
        ?int $actorId = null,
        ?string $note = null
    ): Payment {
        return DB::transaction(function () use ($payment, $gatewayTransactionId, $responsePayload, $actorId, $note): Payment {
            $lockedPayment = Payment::lockForUpdate()->findOrFail($payment->id);
            $order = Order::lockForUpdate()->findOrFail($lockedPayment->order_id);

            if ($lockedPayment->isPaid()) {
                return $lockedPayment->load('order');
            }

            $now = now();

            $lockedPayment->update([
                'status'                 => Payment::STATUS_PAID,
                'gateway_transaction_id' => $gatewayTransactionId ?: $lockedPayment->gateway_transaction_id,
                'response_payload'       => $responsePayload !== [] ? $responsePayload : $lockedPayment->response_payload,
                'paid_at'                => $now,
            ]);

            $targetOrderStatus = $order->status === Order::STATUS_PENDING
                ? Order::STATUS_CONFIRMED
                : $order->status;

            $statusChanged = $targetOrderStatus !== $order->status;

            $order->update([
                'payment_method' => Order::PAYMENT_METHOD_MOMO,
                'payment_status' => Order::PAYMENT_STATUS_PAID,
                'paid_at'        => $order->paid_at ?? $now,
                'status'         => $targetOrderStatus,
            ]);

            if ($statusChanged || $note) {
                OrderStatusHistory::create([
                    'order_id'   => $order->id,
                    'status'     => $targetOrderStatus,
                    'note'       => $note ?: 'Thanh toán MoMo thành công',
                    'changed_by' => $actorId ?? $order->user_id,
                    'created_at' => $now,
                ]);
            }

            return $lockedPayment->refresh()->load('order');
        });
    }

    public function markAsFailed(Payment $payment, array $responsePayload = [], ?string $reason = null): Payment
    {
        return DB::transaction(function () use ($payment, $responsePayload, $reason): Payment {
            $lockedPayment = Payment::lockForUpdate()->findOrFail($payment->id);
            $order = Order::lockForUpdate()->findOrFail($lockedPayment->order_id);

            if ($lockedPayment->isPaid()) {
                return $lockedPayment->load('order');
            }

            $lockedPayment->update([
                'status'           => Payment::STATUS_FAILED,
                'response_payload' => $responsePayload !== [] ? $responsePayload : $lockedPayment->response_payload,
            ]);

            if ($order->payment_status !== Order::PAYMENT_STATUS_PAID) {
                $order->update([
                    'payment_status' => Order::PAYMENT_STATUS_FAILED,
                ]);
            }

            if ($reason) {
                OrderStatusHistory::create([
                    'order_id'   => $order->id,
                    'status'     => $order->status,
                    'note'       => $reason,
                    'changed_by' => $order->user_id,
                    'created_at' => now(),
                ]);
            }

            return $lockedPayment->refresh()->load('order');
        });
    }

    private function generateTransactionCode(int $orderId): string
    {
        return "PAY_MOMO_{$orderId}_" . now()->format('YmdHis') . '_' . strtoupper(Str::random(4));
    }
}
