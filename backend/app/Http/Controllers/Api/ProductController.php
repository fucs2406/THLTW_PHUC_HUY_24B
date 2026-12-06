<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProductController extends Controller
{
    // GET /api/products (Lấy danh sách sản phẩm có phân trang, mặc định 12 sp/trang)
    public function index(Request $request): AnonymousResourceCollection
    {
        $limit = $request->integer('limit', $request->integer('per_page', 12));

        $query = Product::active()->with(['category', 'brand']);

        if ($categoryId = $request->input('category_id')) {
            $query->where('category_id', $categoryId);
        }

        if ($brandId = $request->input('brand_id')) {
            $query->where('brand_id', $brandId);
        }

        if ($search = $request->input('search')) {
            $query->where('name', 'like', "%{$search}%");
        }

        $products = $query->orderBy('id', 'asc')->paginate($limit);

        return ProductResource::collection($products);
    }

    // GET /api/products/{id} (Lấy 1 theo ID)
    public function show(string $id): ProductResource
    {
        $product = Product::active()
            ->with(['category', 'brand'])
            ->findOrFail($id);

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

    // POST /api/products (Thêm mới sản phẩm)
    public function store(ProductRequest $request): JsonResponse
    {
        $product = Product::create($request->validated())->refresh();
        $product->load(['category', 'brand']);

        return (new ProductResource($product))
            ->response()
            ->setStatusCode(201);
    }

    // PUT/PATCH /api/products/{id} (Cập nhật sản phẩm)
    public function update(ProductRequest $request, string $id): ProductResource
    {
        $product = Product::findOrFail($id);
        $product->update($request->validated());

        return new ProductResource($product->refresh()->load(['category', 'brand']));
    }

    // DELETE /api/products/{id} (Xóa sản phẩm)
    public function destroy(string $id): JsonResponse
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return response()->json([
            'message' => 'Xóa sản phẩm thành công.'
        ], 200);
    }
}
