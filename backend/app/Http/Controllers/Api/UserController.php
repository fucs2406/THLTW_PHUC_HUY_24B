<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    // GET /api/users (Danh sách người dùng có phân trang & lọc)
    public function index(Request $request): AnonymousResourceCollection
    {
        $limit = $request->integer('limit', $request->integer('per_page', 10));

        $query = User::query();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($role = $request->input('role')) {
            $query->where('role', $role);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        return UserResource::collection($query->orderBy('id', 'asc')->paginate($limit));
    }

    // GET /api/users/{id} (Chi tiết 1 người dùng)
    public function show(string $id): UserResource
    {
        $user = User::findOrFail($id);

        return new UserResource($user);
    }

    // POST /api/users (Thêm mới người dùng)
    public function store(UserRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['role'] = $data['role'] ?? 'customer';
        $data['status'] = $data['status'] ?? 'active';

        $user = User::create($data)->refresh();

        return (new UserResource($user))
            ->response()
            ->setStatusCode(201);
    }

    // PUT|PATCH /api/users/{id} (Cập nhật thông tin người dùng)
    public function update(UserRequest $request, string $id): UserResource|JsonResponse
    {
        $user = User::findOrFail($id);
        $data = $request->validated();

        if (empty($data['password'])) {
            unset($data['password']);
        }

        if ($user->id === $request->user()?->id) {
            if (($data['role'] ?? $user->role) !== 'admin' || ($data['status'] ?? $user->status) !== 'active') {
                return response()->json([
                    'message' => 'Không thể tự hạ quyền hoặc khóa tài khoản đang đăng nhập.',
                ], 422);
            }
        }

        $user->update($data);

        if ($user->status === 'locked') {
            $user->tokens()->delete();
        }

        return new UserResource($user->refresh());
    }

    // DELETE /api/users/{id} (Xóa mềm người dùng - chuyển vào thùng rác)
    public function destroy(Request $request, string $id): JsonResponse
    {
        $user = User::findOrFail($id);

        if ($user->id === $request->user()?->id) {
            return response()->json([
                'message' => 'Không thể tự xóa tài khoản đang đăng nhập.',
            ], 422);
        }

        $user->tokens()->delete();
        $user->delete();

        return response()->json([
            'message' => 'Xóa mềm người dùng thành công.',
            'data'    => new UserResource($user->refresh()),
        ], 200);
    }

    // GET /api/users/trash (Danh sách người dùng trong thùng rác)
    public function trash(Request $request): AnonymousResourceCollection
    {
        $limit = $request->integer('limit', $request->integer('per_page', 10));

        $query = User::onlyTrashed()->latest('deleted_at');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        return UserResource::collection($query->paginate($limit));
    }

    // POST|PATCH /api/users/{id}/restore (Khôi phục người dùng từ thùng rác)
    public function restore(string $id): JsonResponse
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $user->restore();

        return response()->json([
            'message' => 'Khôi phục người dùng thành công.',
            'data'    => new UserResource($user->refresh()),
        ], 200);
    }

    // DELETE /api/users/{id}/force (Xóa vĩnh viễn người dùng)
    public function forceDelete(Request $request, string $id): JsonResponse
    {
        $user = User::withTrashed()->findOrFail($id);

        if ($user->id === $request->user()?->id) {
            return response()->json([
                'message' => 'Không thể tự xóa vĩnh viễn tài khoản đang đăng nhập.',
            ], 422);
        }

        $relatedTables = [
            'orders'                 => 'user_id',
            'order_status_histories' => 'changed_by',
            'posts'                  => 'author_id',
            'stock_receipts'         => 'admin_id',
        ];

        foreach ($relatedTables as $table => $column) {
            if (DB::table($table)->where($column, $user->id)->exists()) {
                return response()->json([
                    'message' => 'Không thể xóa vĩnh viễn người dùng này vì vẫn còn dữ liệu liên quan.',
                ], 422);
            }
        }

        DB::table('password_reset_tokens')->where('email', $user->email)->delete();
        $user->tokens()->delete();
        $user->forceDelete();

        return response()->json([
            'message' => 'Xóa vĩnh viễn người dùng thành công.',
        ], 200);
    }
}
