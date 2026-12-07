<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\BrandRequest;
use App\Http\Resources\BrandResource;
use App\Models\Brand;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class BrandController extends Controller
{
    // GET /api/brands (Lấy danh sách có phân trang)
    public function index(Request $request): AnonymousResourceCollection
    {
        $limit = $request->integer('limit', $request->integer('per_page', 10));

        $query = Brand::active();

        if ($search = $request->input('search')) {
            $query->where('name', 'like', "%{$search}%");
        }

        $brands = $query->withCount('products')
            ->orderBy('id', 'asc')
            ->paginate($limit);

        return BrandResource::collection($brands);
    }

    // GET /api/brands/{id} (Lấy 1 theo ID)
    public function show(string $id): BrandResource
    {
        $brand = Brand::active()
            ->withCount('products')
            ->findOrFail($id);

        return new BrandResource($brand);
    }

    // GET /api/brands/slug/{slug} hoặc /api/brands/{slug} (Lấy 1 theo Slug)
    public function showBySlug(string $slug): BrandResource
    {
        $brand = Brand::active()
            ->withCount('products')
            ->where('slug', $slug)
            ->firstOrFail();

        return new BrandResource($brand);
    }

    // POST /api/brands (Thêm mới thương hiệu)
    public function store(BrandRequest $request): JsonResponse
    {
        $brand = Brand::create($request->validated())->refresh();

        return (new BrandResource($brand))
            ->response()
            ->setStatusCode(201);
    }

    // PUT/PATCH /api/brands/{id} (Cập nhật thương hiệu)
    public function update(BrandRequest $request, string $id): BrandResource
    {
        $brand = Brand::findOrFail($id);
        $brand->update($request->validated());

        return new BrandResource($brand->refresh()->loadCount('products'));
    }

    // DELETE /api/brands/{id} (Xóa mềm thương hiệu - chuyển vào thùng rác)
    public function destroy(string $id): JsonResponse
    {
        $brand = Brand::findOrFail($id);

        if ($brand->products()->exists()) {
            return response()->json([
                'message' => 'Không thể xóa thương hiệu này vì vẫn còn sản phẩm.'
            ], 422);
        }

        $brand->delete();

        return response()->json([
            'message' => 'Xóa mềm thương hiệu thành công.',
            'data'    => new BrandResource($brand->refresh()),
        ], 200);
    }

    // GET /api/brands/trash (Lấy danh sách thương hiệu trong thùng rác)
    public function trash(Request $request): AnonymousResourceCollection
    {
        $limit = $request->integer('limit', $request->integer('per_page', 10));

        $query = Brand::onlyTrashed()
            ->withCount('products')
            ->latest('deleted_at');

        if ($search = $request->input('search')) {
            $query->where('name', 'like', "%{$search}%");
        }

        return BrandResource::collection($query->paginate($limit));
    }

    // POST|PATCH /api/brands/{id}/restore (Khôi phục thương hiệu từ thùng rác)
    public function restore(string $id): JsonResponse
    {
        $brand = Brand::onlyTrashed()->findOrFail($id);
        $brand->restore();

        return response()->json([
            'message' => 'Khôi phục thương hiệu thành công.',
            'data'    => new BrandResource($brand->refresh()->loadCount('products')),
        ], 200);
    }

    // DELETE /api/brands/{id}/force (Xóa vĩnh viễn thương hiệu)
    public function forceDelete(string $id): JsonResponse
    {
        $brand = Brand::withTrashed()->findOrFail($id);

        if ($brand->products()->withTrashed()->exists()) {
            return response()->json([
                'message' => 'Không thể xóa vĩnh viễn thương hiệu này vì vẫn còn sản phẩm.'
            ], 422);
        }

        $brand->forceDelete();

        return response()->json([
            'message' => 'Xóa vĩnh viễn thương hiệu thành công.',
        ], 200);
    }
}
