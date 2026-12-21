<?php

namespace App\Services\Payments;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\Http;
use Throwable;

class MoMoGateway
{
    public function receiverInfo(Order $order): array
    {
        $bankBin = (string) config('services.momo.bank_bin', '971025');
        $accountNumber = (string) config('services.momo.account_number', '0352599167');
        $accountName = (string) config('services.momo.account_name', 'TRAN DUC HUY');
        $amount = (int) max(1000, round($order->total_amount));
        $transferContent = $order->order_code;

        $vietQrUrl = sprintf(
            'https://img.vietqr.io/image/%s-%s-compact2.png?amount=%d&addInfo=%s&accountName=%s',
            rawurlencode($bankBin),
            rawurlencode($accountNumber),
            $amount,
            rawurlencode($transferContent),
            rawurlencode($accountName)
        );

        return [
            'bank_bin'         => $bankBin,
            'account_number'   => $accountNumber,
            'account_name'     => $accountName,
            'amount'           => $amount,
            'transfer_content' => $transferContent,
            'vietqr_url'       => $vietQrUrl,
        ];
    }

    public function createPayment(Order $order, Payment $payment, ?string $returnUrl = null): array
    {
        $partnerCode = (string) config('services.momo.partner_code');
        $accessKey = (string) config('services.momo.access_key');
        $secretKey = (string) config('services.momo.secret_key');
        $endpoint = (string) config('services.momo.endpoint');
        $requestType = (string) config('services.momo.request_type', 'captureWallet');
        $receiver = $this->receiverInfo($order);

        $redirectUrl = $returnUrl ?: (config('services.momo.redirect_url') ?: url('/api/payments/momo/return'));
        $ipnUrl = config('services.momo.ipn_url') ?: url('/api/payments/momo/ipn');

        $amount = (string) $receiver['amount'];
        $orderId = $payment->transaction_code;
        $requestId = $payment->transaction_code . '_REQ';
        $orderInfo = "Thanh toan don hang {$order->order_code}";
        $extraData = base64_encode((string) json_encode([
            'order_id'       => $order->id,
            'order_code'     => $order->order_code,
            'account_number' => $receiver['account_number'],
            'account_name'   => $receiver['account_name'],
        ]));

        // MoMo v2 requires rawHash keys in strict alphabetical order.
        $rawHash = "accessKey={$accessKey}"
            . "&amount={$amount}"
            . "&extraData={$extraData}"
            . "&ipnUrl={$ipnUrl}"
            . "&orderId={$orderId}"
            . "&orderInfo={$orderInfo}"
            . "&partnerCode={$partnerCode}"
            . "&redirectUrl={$redirectUrl}"
            . "&requestId={$requestId}"
            . "&requestType={$requestType}";

        $signature = hash_hmac('sha256', $rawHash, $secretKey);

        $payload = [
            'partnerCode' => $partnerCode,
            'partnerName' => config('app.name', 'Laravel'),
            'storeId'     => 'MomoTestStore',
            'requestId'   => $requestId,
            'amount'      => $amount,
            'orderId'     => $orderId,
            'orderInfo'   => $orderInfo,
            'redirectUrl' => $redirectUrl,
            'ipnUrl'      => $ipnUrl,
            'lang'        => 'vi',
            'extraData'   => $extraData,
            'requestType' => $requestType,
            'signature'   => $signature,
        ];

        $responseJson = null;
        $errorMessage = null;

        try {
            $response = Http::timeout(12)
                ->acceptJson()
                ->post($endpoint, $payload);

            $responseJson = $response->json();

            if ($response->successful() && is_array($responseJson) && (int) ($responseJson['resultCode'] ?? -1) === 0 && ! empty($responseJson['payUrl'])) {
                return [
                    'mode'             => 'sandbox_live',
                    'gateway_order_id' => $orderId,
                    'currency'         => 'VND',
                    'gateway_amount'   => (float) $amount,
                    'pay_url'          => $responseJson['payUrl'],
                    'qr_code_url'      => $responseJson['qrCodeUrl'] ?? $receiver['vietqr_url'],
                    'request_payload'  => $payload,
                    'response_payload' => array_merge($responseJson, [
                        'receiver' => $receiver,
                    ]),
                ];
            }

            $errorMessage = is_array($responseJson)
                ? ($responseJson['message'] ?? 'MoMo sandbox trả về lỗi.')
                : ('HTTP ' . $response->status());
        } catch (Throwable $e) {
            $errorMessage = $e->getMessage();
        }

        if (! config('services.momo.sandbox_fallback', true)) {
            throw new \RuntimeException("Không thể tạo giao dịch MoMo: {$errorMessage}");
        }

        return [
            'mode'             => 'sandbox_simulated',
            'gateway_order_id' => $orderId,
            'currency'         => 'VND',
            'gateway_amount'   => (float) $amount,
            'pay_url'          => url("/api/payments/momo/return?orderId={$orderId}&requestId={$requestId}&resultCode=0&sandbox_simulated=1"),
            'qr_code_url'      => $receiver['vietqr_url'],
            'request_payload'  => $payload,
            'response_payload' => [
                'sandbox_simulated' => true,
                'receiver'          => $receiver,
                'reason'            => $errorMessage,
                'momo_response'     => $responseJson,
                'note'              => 'Quét mã QR MoMo hoặc gọi POST /api/payments/momo/sandbox-confirm để xác nhận thanh toán.',
            ],
        ];
    }

    public function buildIpnSignature(array $data): string
    {
        $accessKey = (string) config('services.momo.access_key');
        $secretKey = (string) config('services.momo.secret_key');

        $rawHash = 'accessKey=' . $accessKey
            . '&amount=' . ($data['amount'] ?? '')
            . '&extraData=' . ($data['extraData'] ?? '')
            . '&message=' . ($data['message'] ?? '')
            . '&orderId=' . ($data['orderId'] ?? '')
            . '&orderInfo=' . ($data['orderInfo'] ?? '')
            . '&orderType=' . ($data['orderType'] ?? '')
            . '&partnerCode=' . ($data['partnerCode'] ?? '')
            . '&payType=' . ($data['payType'] ?? '')
            . '&requestId=' . ($data['requestId'] ?? '')
            . '&responseTime=' . ($data['responseTime'] ?? '')
            . '&resultCode=' . ($data['resultCode'] ?? '')
            . '&transId=' . ($data['transId'] ?? '');

        return hash_hmac('sha256', $rawHash, $secretKey);
    }

    public function verifyIpnSignature(array $data): bool
    {
        $signature = (string) ($data['signature'] ?? '');
        if ($signature === '') {
            return false;
        }

        return hash_equals($this->buildIpnSignature($data), $signature);
    }
}
