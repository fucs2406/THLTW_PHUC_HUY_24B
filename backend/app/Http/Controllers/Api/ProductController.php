<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // GET /api/products (Công khai: lấy danh sách sản phẩm đang hiển thị)
    public function index(Request $request): AnonymousResourceCollection
    {
        $limit = $request->integer('limit', $request->integer('per_page', 12));

        $query = Product::active()->with(['category', 'brand']);

        $this->applyFilters($query, $request);

        return ProductResource::collection($query->orderBy('id', 'asc')->paginate($limit));
    }

    // GET /api/admin/products (Quản trị: tất cả sản phẩm kể cả đang ẩn, mới nhất lên đầu)
    public function adminIndex(Request $request): AnonymousResourceCollection
    {
        $limit = $request->integer('per_page', $request->integer('limit', 5));

        $query = Product::with([
            'category' => fn ($q) => $q->withTrashed(),
            'brand'    => fn ($q) => $q->withTrashed(),
        ]);

        $this->applyFilters($query, $request);

        return ProductResource::collection($query->latest('id')->paginate($limit));
    }

    // GET /api/products/{id} (Công khai: lấy 1 theo ID đang hiển thị)
    public function show(string $id): ProductResource
    {
        $product = Product::active()
            ->with(['category', 'brand'])
            ->findOrFail($id);

        return new ProductResource($product);
    }

    // GET /api/admin/products/{id} (Quản trị: lấy 1 theo ID kể cả đang ẩn)
    public function adminShow(string $id): ProductResource
    {
        $product = Product::with([
            'category' => fn ($q) => $q->withTrashed(),
            'brand'    => fn ($q) => $q->withTrashed(),
        ])->findOrFail($id);

        return new ProductResource($product);
    }

    // GET /api/products/slug/{slug} hoặc /api/products/{slug} (Lấy 1 theo Slug)
    public function showBySlug(string $slug): ProductResource
    {
        $product = Product::active()
            ->with(['category', 'brand'])
            ->where('slug', $slug)
            ->firstOrFail();

        return new ProductResource($product);
    }

    // POST /api/products | POST /api/admin/products (Thêm mới sản phẩm, có upload ảnh)
    public function store(ProductRequest $request): JsonResponse
    {
        $data = $this->extractProductData($request);

        $product = Product::create($data)->refresh();
        $product->load(['category', 'brand']);

        return response()->json([
            'message' => 'Thêm sản phẩm thành công.',
            'data'    => new ProductResource($product),
        ], 201);
    }

    // PUT/PATCH /api/products/{id} | POST (_method=PUT) /api/admin/products/{id} (Cập nhật sản phẩm)
    public function update(ProductRequest $request, string $id): JsonResponse
    {
        $product = Product::findOrFail($id);
        $data = $this->extractProductData($request, $product);

        $product->update($data);

        return response()->json([
            'message' => 'Cập nhật sản phẩm thành công.',
            'data'    => new ProductResource($product->refresh()->load(['category', 'brand'])),
        ], 200);
    }

    // DELETE /api/products/{id} | DELETE /api/admin/products/{id} (Xóa mềm - chuyển vào thùng rác)
    public function destroy(string $id): JsonResponse
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return response()->json([
            'message' => "Đã chuyển sản phẩm \"{$product->name}\" vào thùng rác.",
            'data'    => new ProductResource($product->refresh()->load(['category', 'brand'])),
        ], 200);
    }

    // GET /api/products/trash | GET /api/admin/products/trashed (Danh sách sản phẩm trong thùng rác)
    public function trash(Request $request): AnonymousResourceCollection
    {
        $limit = $request->integer('per_page', $request->integer('limit', 5));

        $query = Product::onlyTrashed()
            ->with([
                'category' => fn ($q) => $q->withTrashed(),
                'brand'    => fn ($q) => $q->withTrashed(),
            ])
            ->latest('deleted_at');

        $this->applyFilters($query, $request);

        return ProductResource::collection($query->paginate($limit));
    }

    // POST|PATCH /api/products/{id}/restore | PATCH /api/admin/products/{id}/restore (Phục hồi)
    public function restore(string $id): JsonResponse
    {
        $product = Product::onlyTrashed()->findOrFail($id);
        $product->restore();

        return response()->json([
            'message' => "Đã phục hồi sản phẩm \"{$product->name}\".",
            'data'    => new ProductResource($product->refresh()->load(['category', 'brand'])),
        ], 200);
    }

    // DELETE /api/products/{id}/force | DELETE /api/admin/products/{id}/force (Xóa vĩnh viễn)
    public function forceDelete(string $id): JsonResponse
    {
        $product = Product::onlyTrashed()->findOrFail($id);

        $hasOrders = DB::table('order_items')->where('product_id', $product->id)->exists();
        $hasReceipts = DB::table('stock_receipt_items')->where('product_id', $product->id)->exists();

        if ($hasOrders || $hasReceipts) {
            return response()->json([
                'message' => 'Không thể xóa vĩnh viễn sản phẩm đã phát sinh đơn hàng hoặc phiếu nhập/xuất kho.',
            ], 409);
        }

        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $productName = $product->name;
        $product->forceDelete();

        return response()->json([
            'message' => "Đã xóa vĩnh viễn sản phẩm \"{$productName}\".",
        ], 200);
    }

    private function applyFilters($query, Request $request): void
    {
        if ($categoryId = $request->input('category_id')) {
            $query->where('category_id', $categoryId);
        }

        if ($brandId = $request->input('brand_id')) {
            $query->where('brand_id', $brandId);
        }

        $keyword = trim((string) ($request->input('keyword') ?? $request->input('search') ?? ''));
        if ($keyword !== '') {
            $escaped = addcslashes($keyword, '%_\\');
            $hasUnicode = preg_match('/[^\x00-\x7F]/', $keyword) === 1;

            $query->where(function ($q) use ($escaped, $hasUnicode): void {
                if ($hasUnicode) {
                    // Phân biệt đúng dấu tiếng Việt khi từ khóa có dấu, vẫn không phân biệt hoa/thường
                    $pattern = '%' . mb_strtolower($escaped, 'UTF-8') . '%';
                    $q->whereRaw('LOWER(name) COLLATE utf8mb4_bin LIKE ?', [$pattern])
                        ->orWhereRaw('LOWER(sku) COLLATE utf8mb4_bin LIKE ?', [$pattern]);
                } else {
                    $q->where('name', 'like', "%{$escaped}%")
                        ->orWhere('sku', 'like', "%{$escaped}%");
                }
            });
        }
    }

    private function extractProductData(ProductRequest $request, ?Product $existing = null): array
    {
        $data = $request->validated();
        unset($data['thumbnail'], $data['quantity']);

        if ($request->hasFile('thumbnail')) {
            if ($existing?->image && Storage::disk('public')->exists($existing->image)) {
                Storage::disk('public')->delete($existing->image);
            }
            $data['image'] = $request->file('thumbnail')->store('products', 'public');
        }

        return $data;
    }
}
