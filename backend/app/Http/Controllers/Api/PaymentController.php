<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreatePaymentRequest;
use App\Http\Resources\PaymentResource;
use App\Models\Order;
use App\Models\Payment;
use App\Services\Payments\MoMoGateway;
use App\Services\Payments\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Str;
use Throwable;

class PaymentController extends Controller
{
    public function __construct(
        private readonly PaymentService $paymentService,
        private readonly MoMoGateway $momoGateway,
    ) {}

    // GET /api/payments/methods (Phương thức thanh toán hỗ trợ: chỉ MoMo)
    public function methods(): JsonResponse
    {
        return response()->json([
            'priority_online' => Order::PAYMENT_METHOD_MOMO,
            'methods'         => [
                [
                    'code'           => Order::PAYMENT_METHOD_MOMO,
                    'name'           => 'Ví MoMo / VietQR MoMo',
                    'type'           => 'online',
                    'recommended'    => true,
                    'bank_bin'       => (string) config('services.momo.bank_bin', '971025'),
                    'account_number' => (string) config('services.momo.account_number', '0352599167'),
                    'account_name'   => (string) config('services.momo.account_name', 'TRAN DUC HUY'),
                    'endpoint'       => '/api/payments/momo/create',
                ],
            ],
        ]);
    }

    // GET /api/payments (Danh sách giao dịch thanh toán MoMo)
    public function index(Request $request): AnonymousResourceCollection
    {
        $user = $request->user();
        $limit = $request->integer('limit', $request->integer('per_page', 10));

        $query = Payment::with('order')->latest('id');

        if (! $user->isAdmin()) {
            $query->where('user_id', $user->id);
        }

        if ($status = $request->input('status')) {
            $query->where('status', strtolower((string) $status));
        }

        if ($orderId = $request->input('order_id')) {
            $query->where('order_id', (int) $orderId);
        }

        return PaymentResource::collection($query->paginate($limit));
    }

    // GET /api/payments/{id} (Chi tiết 1 giao dịch thanh toán)
    public function show(Request $request, string $id): PaymentResource|JsonResponse
    {
        $payment = Payment::with('order')->findOrFail($id);
        $user = $request->user();

        if (! $user->isAdmin() && $payment->user_id !== $user->id) {
            return response()->json(['message' => 'Bạn không có quyền xem giao dịch thanh toán này.'], 403);
        }

        return new PaymentResource($payment);
    }

    // POST /api/payments/create | POST /api/payments/momo/create (Khởi tạo thanh toán MoMo)
    public function create(CreatePaymentRequest $request): JsonResponse
    {
        $data = $request->validated();

        return $this->initiateMoMo($request, (int) $data['order_id'], $data);
    }

    public function createMoMo(CreatePaymentRequest $request): JsonResponse
    {
        return $this->create($request);
    }

    // POST /api/payments/momo/ipn (Webhook IPN từ MoMo Sandbox)
    public function momoIpn(Request $request): JsonResponse
    {
        $data = $request->all();

        if (! $this->momoGateway->verifyIpnSignature($data)) {
            return response()->json(['message' => 'Chữ ký MoMo IPN không hợp lệ.'], 400);
        }

        $payment = Payment::where('transaction_code', $data['orderId'] ?? '')
            ->orWhere('gateway_order_id', $data['orderId'] ?? '')
            ->first();

        if (! $payment) {
            return response()->json(['message' => 'Không tìm thấy giao dịch MoMo.'], 404);
        }

        if ((int) round($payment->amount) !== (int) ($data['amount'] ?? -1)) {
            return response()->json(['message' => 'Số tiền thanh toán không khớp đơn hàng.'], 422);
        }

        if ((string) ($data['resultCode'] ?? '') === '0') {
            $paid = $this->paymentService->markAsPaid(
                $payment,
                (string) ($data['transId'] ?? ''),
                $data,
                $payment->user_id,
                'Thanh toán MoMo thành công (IPN)'
            );

            return response()->json([
                'message' => 'Xử lý MoMo IPN thành công.',
                'data'    => new PaymentResource($paid),
            ]);
        }

        $failed = $this->paymentService->markAsFailed(
            $payment,
            $data,
            'Thanh toán MoMo thất bại: ' . ($data['message'] ?? 'Lỗi giao dịch')
        );

        return response()->json([
            'message' => 'Giao dịch MoMo không thành công.',
            'data'    => new PaymentResource($failed),
        ]);
    }

    // GET /api/payments/momo/return (Redirect URL sau khi khách thanh toán trên MoMo)
    public function momoReturn(Request $request): JsonResponse
    {
        $orderId = (string) $request->query('orderId', '');
        $payment = Payment::with('order')
            ->where('transaction_code', $orderId)
            ->orWhere('gateway_order_id', $orderId)
            ->firstOrFail();

        $isSimulated = $request->boolean('sandbox_simulated')
            && (($payment->response_payload['sandbox_simulated'] ?? false) === true);

        if (! $isSimulated && ! $this->momoGateway->verifyIpnSignature($request->query())) {
            return response()->json([
                'message' => 'Chữ ký trả về từ MoMo không hợp lệ.',
            ], 400);
        }

        if ((string) $request->query('resultCode', '') === '0') {
            $paid = $this->paymentService->markAsPaid(
                $payment,
                (string) ($request->query('transId') ?: ('MOMO-SBX-' . strtoupper(Str::random(8)))),
                $request->query(),
                $payment->user_id,
                'Thanh toán MoMo thành công'
            );

            return response()->json([
                'message' => 'Thanh toán MoMo thành công.',
                'data'    => new PaymentResource($paid),
            ]);
        }

        $failed = $this->paymentService->markAsFailed(
            $payment,
            $request->query(),
            'Thanh toán MoMo bị hủy hoặc thất bại'
        );

        return response()->json([
            'message' => 'Thanh toán MoMo thất bại.',
            'data'    => new PaymentResource($failed),
        ], 422);
    }

    // POST /api/payments/momo/sandbox-confirm (Xác nhận thanh toán MoMo trên Postman)
    public function momoSandboxConfirm(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'transaction_code' => ['required_without_all:payment_id,order_id', 'string'],
            'payment_id'       => ['required_without_all:transaction_code,order_id', 'integer'],
            'order_id'         => ['required_without_all:transaction_code,payment_id', 'integer'],
            'result_code'      => ['sometimes', 'integer'],
        ]);

        $payment = $this->resolveAccessiblePayment($request, $validated);
        $resultCode = (int) ($validated['result_code'] ?? 0);
        $transId = 'MOMO_SBX_' . now()->format('YmdHis') . random_int(10, 99);

        $ipnPayload = [
            'partnerCode'  => (string) config('services.momo.partner_code'),
            'orderId'      => $payment->transaction_code,
            'requestId'    => $payment->transaction_code . '_REQ',
            'amount'       => (int) round($payment->amount),
            'orderInfo'    => "Thanh toan don hang {$payment->order?->order_code}",
            'orderType'    => 'momo_wallet',
            'transId'      => $transId,
            'resultCode'   => $resultCode,
            'message'      => $resultCode === 0 ? 'Successful.' : 'Transaction failed in sandbox.',
            'payType'      => 'qr',
            'responseTime' => (string) (time() * 1000),
            'extraData'    => '',
        ];
        $ipnPayload['signature'] = $this->momoGateway->buildIpnSignature($ipnPayload);

        if ($resultCode === 0) {
            $paid = $this->paymentService->markAsPaid(
                $payment,
                $transId,
                $ipnPayload,
                $request->user()->id,
                'Thanh toán MoMo thành công'
            );

            return response()->json([
                'message' => 'Thanh toán MoMo thành công.',
                'data'    => new PaymentResource($paid),
            ]);
        }

        $failed = $this->paymentService->markAsFailed($payment, $ipnPayload, 'Thanh toán MoMo thất bại');

        return response()->json([
            'message' => 'Thanh toán MoMo thất bại.',
            'data'    => new PaymentResource($failed),
        ], 422);
    }

    private function initiateMoMo(Request $request, int $orderId, array $options): JsonResponse
    {
        $order = Order::findOrFail($orderId);
        $user = $request->user();

        if (! $user->isAdmin() && $order->user_id !== $user->id) {
            return response()->json(['message' => 'Bạn không có quyền thanh toán cho đơn hàng này.'], 403);
        }

        if ($order->status === Order::STATUS_CANCELLED) {
            return response()->json(['message' => 'Đơn hàng đã bị hủy, không thể tạo thanh toán.'], 422);
        }

        if ($order->isPaid()) {
            return response()->json(['message' => 'Đơn hàng này đã được thanh toán rồi.'], 422);
        }

        try {
            $payment = $this->paymentService->createForOrder($order, Order::PAYMENT_METHOD_MOMO, $options);
        } catch (Throwable $e) {
            return response()->json([
                'message' => 'Không thể khởi tạo thanh toán MoMo: ' . $e->getMessage(),
            ], 422);
        }

        $payment->load('order');

        return response()->json([
            'message' => 'Khởi tạo thanh toán MoMo thành công.',
            'data'    => new PaymentResource($payment),
        ], 201);
    }

    private function resolveAccessiblePayment(Request $request, array $validated): Payment
    {
        $query = Payment::with('order')->where('payment_method', Order::PAYMENT_METHOD_MOMO);

        if (! empty($validated['payment_id'])) {
            $payment = $query->findOrFail((int) $validated['payment_id']);
        } elseif (! empty($validated['transaction_code'])) {
            $payment = $query->where('transaction_code', $validated['transaction_code'])->firstOrFail();
        } else {
            $payment = $query->where('order_id', (int) $validated['order_id'])->latest('id')->firstOrFail();
        }

        $user = $request->user();
        if (! $user->isAdmin() && $payment->user_id !== $user->id) {
            abort(response()->json(['message' => 'Bạn không có quyền thao tác trên giao dịch thanh toán này.'], 403));
        }

        return $payment;
    }
}
