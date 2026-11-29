<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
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
}
