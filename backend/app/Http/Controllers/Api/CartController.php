<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AddToCartRequest;
use App\Http\Requests\UpdateCartItemRequest;
use App\Http\Resources\CartResource;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // GET /api/cart (Xem giỏ hàng hiện tại)
    public function index(Request $request): CartResource
    {
        $cart = $this->getOrCreateCart($request);

        return new CartResource($this->loadCartWithItems($cart));
    }

    // POST /api/cart | POST /api/cart/items (Thêm sản phẩm vào giỏ hàng)
    public function store(AddToCartRequest $request): JsonResponse
    {
        $data = $request->validated();
        $productId = (int) $data['product_id'];
        $quantityToAdd = (int) ($data['quantity'] ?? 1);

        $cart = $this->getOrCreateCart($request);
        /** @var CartItem|null $existingItem */
        $existingItem = $cart->items()->where('product_id', $productId)->first();
        $newQuantity = ($existingItem?->quantity ?? 0) + $quantityToAdd;

        $validation = $this->validateAvailableProduct($productId, $newQuantity);
        if ($validation instanceof JsonResponse) {
            return $validation;
        }

        if ($existingItem) {
            $existingItem->update(['quantity' => $newQuantity]);

            return $this->cartResponse($cart, 'Đã cập nhật số lượng sản phẩm trong giỏ hàng.', 200);
        }

        $cart->items()->create([
            'product_id' => $productId,
            'quantity'   => $newQuantity,
        ]);

        return $this->cartResponse($cart, 'Đã thêm sản phẩm vào giỏ hàng.', 201);
    }

    // PUT|PATCH /api/cart/items/{itemId} (Sửa số lượng sản phẩm trong giỏ hàng)
    public function update(UpdateCartItemRequest $request, string $itemId): JsonResponse
    {
        $cart = $this->getOrCreateCart($request);
        $item = $cart->items()->findOrFail($itemId);
        $quantity = (int) $request->validated('quantity');

        if ($quantity === 0) {
            $item->delete();

            return $this->cartResponse($cart, 'Đã xóa sản phẩm khỏi giỏ hàng.');
        }

        $validation = $this->validateAvailableProduct($item->product_id, $quantity);
        if ($validation instanceof JsonResponse) {
            return $validation;
        }

        $item->update(['quantity' => $quantity]);

        return $this->cartResponse($cart, 'Cập nhật giỏ hàng thành công.');
    }

    // DELETE /api/cart/items/{itemId} (Xóa 1 sản phẩm khỏi giỏ hàng)
    public function destroy(Request $request, string $itemId): JsonResponse
    {
        $cart = $this->getOrCreateCart($request);
        $item = $cart->items()->findOrFail($itemId);
        $item->delete();

        return $this->cartResponse($cart, 'Đã xóa sản phẩm khỏi giỏ hàng.');
    }

    // DELETE /api/cart (Xóa toàn bộ giỏ hàng)
    public function clear(Request $request): JsonResponse
    {
        $cart = $this->getOrCreateCart($request);
        $cart->items()->delete();

        return $this->cartResponse($cart, 'Đã xóa toàn bộ giỏ hàng.');
    }

    private function getOrCreateCart(Request $request): Cart
    {
        return Cart::firstOrCreate([
            'user_id' => $request->user()->id,
        ]);
    }

    private function loadCartWithItems(Cart $cart): Cart
    {
        return $cart->load([
            'items'         => fn ($q) => $q->orderBy('id'),
            'items.product' => fn ($q) => $q->withTrashed(),
        ]);
    }

    private function cartResponse(Cart $cart, string $message, int $status = 200): JsonResponse
    {
        return response()->json([
            'message' => $message,
            'data'    => new CartResource($this->loadCartWithItems($cart)),
        ], $status);
    }

    private function validateAvailableProduct(int $productId, int $requestedQuantity): Product|JsonResponse
    {
        $product = Product::active()->find($productId);

        if (! $product) {
            return response()->json([
                'message' => 'Sản phẩm không tồn tại hoặc đã ngừng kinh doanh.',
            ], 422);
        }

        if ((int) $product->stock < $requestedQuantity) {
            return response()->json([
                'message' => "Sản phẩm '{$product->name}' chỉ còn {$product->stock} trong kho.",
            ], 422);
        }

        return $product;
    }
}
