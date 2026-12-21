<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Http\Resources\OrderItemResource;
use App\Http\Resources\OrderResource;
use App\Http\Resources\PaymentResource;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Promotion;
use App\Services\Payments\PaymentService;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function __construct(
        private readonly PaymentService $paymentService,
    ) {}

    // GET /api/orders (Xem danh sách hóa đơn: Admin xem tất cả, Khách xem đơn của mình)
    public function index(Request $request): AnonymousResourceCollection
    {
        $user = $request->user();
        $limit = $request->integer('limit', $request->integer('per_page', 10));

        $query = Order::with(['items', 'statusHistories', 'latestPayment'])
            ->latest('id');

        if (! $user->isAdmin()) {
            $query->where('user_id', $user->id);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search): void {
                $q->where('order_code', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_phone', 'like', "%{$search}%");
            });
        }

        return OrderResource::collection($query->paginate($limit));
    }

    // GET /api/orders/{id} | GET /api/orders/{id}/details (Xem chi tiết hóa đơn)
    public function show(Request $request, string $id): OrderResource
    {
        $order = $this->findAccessibleOrder($request, $id);
        $order->load(['items.product', 'statusHistories.changedBy', 'latestPayment', 'payments']);

        return new OrderResource($order);
    }

    // GET /api/orders/{id}/items (Xem danh sách sản phẩm thuộc hóa đơn)
    public function items(Request $request, string $id): AnonymousResourceCollection
    {
        $order = $this->findAccessibleOrder($request, $id);

        return OrderItemResource::collection($order->items()->with('product')->get());
    }

    // POST /api/orders (Tạo đơn hàng mới)
    public function store(StoreOrderRequest $request): JsonResponse
    {
        $user = $request->user();
        $data = $request->validated();

        $mergedItems = [];
        foreach ($data['items'] as $item) {
            $pid = (int) $item['product_id'];
            $mergedItems[$pid] = ($mergedItems[$pid] ?? 0) + (int) $item['quantity'];
        }

        $order = DB::transaction(function () use ($user, $data, $mergedItems): Order {
            $subtotal = 0.0;
            $orderItemsData = [];

            foreach ($mergedItems as $productId => $quantity) {
                $product = Product::active()->lockForUpdate()->find($productId);

                if (! $product) {
                    $this->abortJson("Sản phẩm ID {$productId} không tồn tại hoặc đang ngừng bán.", 422);
                }

                if ($quantity > $product->stock) {
                    $this->abortJson("Sản phẩm '{$product->name}' chỉ còn {$product->stock} trong kho.", 422);
                }

                $unitPrice = (float) ($product->sale_price ?? $product->price);
                $lineSubtotal = $unitPrice * $quantity;
                $subtotal += $lineSubtotal;

                $orderItemsData[] = [
                    'product_id'   => $product->id,
                    'product_name' => $product->name,
                    'quantity'     => $quantity,
                    'price'        => $unitPrice,
                    'subtotal'     => $lineSubtotal,
                ];

                $product->decrement('stock', $quantity);
                $product->increment('sold_count', $quantity);
            }

            [$promotionId, $discountAmount] = $this->applyPromotion(
                $data['promotion_code'] ?? null,
                $subtotal
            );

            $paymentMethod = $data['payment_method'] ?? Order::PAYMENT_METHOD_MOMO;

            $order = Order::create([
                'order_code'       => 'MVB' . now()->format('YmdHis') . random_int(10, 99),
                'user_id'          => $user->id,
                'promotion_id'     => $promotionId,
                'customer_name'    => $data['customer_name'],
                'customer_phone'   => $data['customer_phone'],
                'customer_email'   => $data['customer_email'] ?? $user->email,
                'shipping_address' => $data['shipping_address'],
                'payment_method'   => $paymentMethod,
                'payment_status'   => Order::PAYMENT_STATUS_PENDING,
                'subtotal'         => $subtotal,
                'discount_amount'  => $discountAmount,
                'total_amount'     => max(0, $subtotal - $discountAmount),
                'note'             => $data['note'] ?? null,
                'status'           => Order::STATUS_PENDING,
            ]);

            foreach ($orderItemsData as $itemRow) {
                OrderItem::create(['order_id' => $order->id] + $itemRow);
            }

            OrderStatusHistory::create([
                'order_id'   => $order->id,
                'status'     => Order::STATUS_PENDING,
                'note'       => 'Khách hàng tạo đơn hàng mới',
                'changed_by' => $user->id,
                'created_at' => now(),
            ]);

            return $order;
        });

        $payment = $this->paymentService->createForOrder($order, $order->payment_method, [
            'return_url' => $data['return_url'] ?? null,
        ]);

        $order->load(['items.product', 'statusHistories.changedBy', 'latestPayment']);

        return response()->json([
            'message' => 'Đặt hàng thành công.',
            'data'    => new OrderResource($order),
            'payment' => new PaymentResource($payment),
        ], 201);
    }

    // PUT|PATCH /api/orders/{id}/status (Admin cập nhật tình trạng đơn hàng)
    public function updateStatus(UpdateOrderStatusRequest $request, string $id): JsonResponse
    {
        $order = Order::with('items')->findOrFail($id);
        $newStatus = $request->validated('status');
        $note = $request->validated('note');

        if ($order->isFinalized()) {
            return response()->json([
                'message' => 'Đơn hàng đã thanh toán hoặc đã hủy, không thể thay đổi trạng thái.',
            ], 422);
        }

        if ($order->status === $newStatus) {
            return response()->json([
                'message' => 'Đơn hàng đang ở trạng thái này rồi.',
            ], 422);
        }

        DB::transaction(function () use ($request, $order, $newStatus, $note): void {
            if ($newStatus === Order::STATUS_CANCELLED) {
                $this->restoreOrderStock($order);
                $order->payments()->where('status', Payment::STATUS_PENDING)->update(['status' => Payment::STATUS_CANCELLED]);
            }

            $orderUpdates = ['status' => $newStatus];
            if ($newStatus === Order::STATUS_COMPLETED && $order->payment_status !== Order::PAYMENT_STATUS_PAID) {
                $orderUpdates['payment_status'] = Order::PAYMENT_STATUS_PAID;
                $orderUpdates['paid_at'] = $order->paid_at ?? now();
                $order->payments()->where('status', Payment::STATUS_PENDING)->update([
                    'status'  => Payment::STATUS_PAID,
                    'paid_at' => now(),
                ]);
            } elseif ($newStatus === Order::STATUS_CANCELLED && $order->payment_status !== Order::PAYMENT_STATUS_PAID) {
                $orderUpdates['payment_status'] = Order::PAYMENT_STATUS_CANCELLED;
            }

            $order->update($orderUpdates);

            OrderStatusHistory::create([
                'order_id'   => $order->id,
                'status'     => $newStatus,
                'note'       => $note ?: ('Cập nhật trạng thái: ' . (Order::STATUS_LABELS[$newStatus] ?? $newStatus)),
                'changed_by' => $request->user()->id,
                'created_at' => now(),
            ]);
        });

        return response()->json([
            'message' => 'Cập nhật trạng thái đơn hàng thành công.',
            'data'    => new OrderResource($order->refresh()->load(['items.product', 'statusHistories.changedBy', 'latestPayment'])),
        ], 200);
    }

    // POST|PATCH /api/orders/{id}/cancel (Hủy đơn hàng khi đang ở trạng thái chưa xác nhận)
    public function cancel(Request $request, string $id): JsonResponse
    {
        $order = $this->findAccessibleOrder($request, $id);

        if (! $order->canCancel()) {
            return response()->json([
                'message' => 'Chỉ có thể hủy đơn hàng khi đang ở trạng thái chưa xác nhận (pending).',
            ], 422);
        }

        $order->load('items');

        DB::transaction(function () use ($request, $order): void {
            $this->restoreOrderStock($order);

            $order->payments()->where('status', Payment::STATUS_PENDING)->update(['status' => Payment::STATUS_CANCELLED]);

            $order->update([
                'status'         => Order::STATUS_CANCELLED,
                'payment_status' => $order->payment_status === Order::PAYMENT_STATUS_PAID
                    ? Order::PAYMENT_STATUS_PAID
                    : Order::PAYMENT_STATUS_CANCELLED,
            ]);

            OrderStatusHistory::create([
                'order_id'   => $order->id,
                'status'     => Order::STATUS_CANCELLED,
                'note'       => $request->input('note') ?: 'Người dùng hủy đơn hàng',
                'changed_by' => $request->user()->id,
                'created_at' => now(),
            ]);
        });

        return response()->json([
            'message' => 'Hủy đơn hàng thành công.',
            'data'    => new OrderResource($order->refresh()->load(['items.product', 'statusHistories.changedBy', 'latestPayment'])),
        ], 200);
    }

    private function findAccessibleOrder(Request $request, string $id): Order
    {
        $order = Order::findOrFail($id);
        $user = $request->user();

        if (! $user->isAdmin() && $order->user_id !== $user->id) {
            $this->abortJson('Bạn không có quyền xem hoặc thao tác trên đơn hàng này.', 403);
        }

        return $order;
    }

    private function restoreOrderStock(Order $order): void
    {
        foreach ($order->items as $item) {
            $product = Product::withTrashed()->lockForUpdate()->find($item->product_id);
            if ($product) {
                $product->increment('stock', $item->quantity);
                $product->update([
                    'sold_count' => max(0, $product->sold_count - $item->quantity),
                ]);
            }
        }
    }

    /**
     * @return array{0: int|null, 1: float}
     */
    private function applyPromotion(?string $code, float $subtotal): array
    {
        if (! $code) {
            return [null, 0.0];
        }

        $promotion = Promotion::where('code', $code)
            ->where('status', 1)
            ->lockForUpdate()
            ->first();

        if (! $promotion) {
            $this->abortJson('Mã khuyến mãi không tồn tại hoặc đã bị tắt.', 422);
        }

        $now = now();
        if ($now->lt($promotion->start_date) || $now->gt($promotion->end_date)) {
            $this->abortJson('Mã khuyến mãi chưa đến hạn hoặc đã hết hạn.', 422);
        }

        if ($promotion->usage_limit !== null && $promotion->used_count >= $promotion->usage_limit) {
            $this->abortJson('Mã khuyến mãi đã hết lượt sử dụng.', 422);
        }

        if ($subtotal < $promotion->min_order_value) {
            $this->abortJson('Đơn hàng chưa đạt giá trị tối thiểu để áp dụng mã khuyến mãi.', 422);
        }

        $discount = $promotion->discount_type === 'percent'
            ? round($subtotal * ($promotion->discount_value / 100), 2)
            : (float) $promotion->discount_value;

        $promotion->increment('used_count');

        return [$promotion->id, min($subtotal, $discount)];
    }

    private function abortJson(string $message, int $status): never
    {
        throw new HttpResponseException(
            response()->json(['message' => $message], $status)
        );
    }
}
