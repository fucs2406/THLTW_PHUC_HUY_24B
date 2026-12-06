<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CategoryController extends Controller
{
    // GET /api/categories (Lấy danh sách có phân trang)
    public function index(Request $request): AnonymousResourceCollection
    {
        $limit = $request->integer('limit', $request->integer('per_page', 10));

        $query = Category::active()
            ->whereNull('parent_id')
            ->with(['children' => fn ($q) => $q->active()])
            ->orderBy('sort_order')
            ->orderBy('id');

        $categories = $request->boolean('all')
            ? $query->get()
            : $query->paginate($limit);

        return CategoryResource::collection($categories);
    }

    // GET /api/categories/{id} (Lấy 1 theo ID)
    public function show(string $id): CategoryResource
    {
        $category = Category::active()
            ->with(['children' => fn ($q) => $q->active()])
            ->findOrFail($id);

        return new CategoryResource($category);
    }

    // GET /api/categories/slug/{slug} hoặc /api/categories/{slug} (Lấy 1 theo Slug)
    public function showBySlug(string $slug): CategoryResource
    {
        $category = Category::active()
            ->with(['children' => fn ($q) => $q->active()])
            ->where('slug', $slug)
            ->firstOrFail();

        return new CategoryResource($category);
    }

    // POST /api/categories (Thêm mới danh mục)
    public function store(CategoryRequest $request): JsonResponse
    {
        $category = Category::create($request->validated())->refresh();
        $category->load('children');

        return (new CategoryResource($category))
            ->response()
            ->setStatusCode(201);
    }

    // PUT/PATCH /api/categories/{id} (Cập nhật danh mục)
    public function update(CategoryRequest $request, string $id): CategoryResource
    {
        $category = Category::findOrFail($id);
        $category->update($request->validated());
        $category->refresh()->load(['children' => fn ($q) => $q->active()]);

        return new CategoryResource($category);
    }

    // DELETE /api/categories/{id} (Xóa danh mục)
    public function destroy(string $id): JsonResponse
    {
        $category = Category::findOrFail($id);

        if ($category->children()->exists()) {
            return response()->json([
                'message' => 'Không thể xóa danh mục này vì vẫn còn danh mục con.'
            ], 422);
        }

        if ($category->products()->exists()) {
            return response()->json([
                'message' => 'Không thể xóa danh mục này vì vẫn còn sản phẩm.'
            ], 422);
        }

        $category->delete();

        return response()->json([
            'message' => 'Xóa danh mục thành công.'
        ], 200);
    }
}
