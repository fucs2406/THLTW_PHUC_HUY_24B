<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ChangePasswordRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // POST /api/register (Đăng ký tài khoản khách hàng)
    public function register(RegisterRequest $request): JsonResponse
    {
        return $this->registerWithRole($request, 'customer');
    }

    // POST /api/admin/register (Admin tạo tài khoản quản trị mới)
    public function registerAdmin(RegisterRequest $request): JsonResponse
    {
        return $this->registerWithRole($request, 'admin');
    }

    // POST /api/login (Đăng nhập nhận token)
    public function login(LoginRequest $request): JsonResponse
    {
        return $this->authenticate($request);
    }

    // POST /api/admin/login (Đăng nhập tài khoản Admin)
    public function adminLogin(LoginRequest $request): JsonResponse
    {
        return $this->authenticate($request, 'admin');
    }

    // GET /api/me | GET /api/profile | GET /api/admin/me | GET /api/admin/profile (Thông tin tài khoản đang đăng nhập)
    public function me(Request $request): UserResource
    {
        return new UserResource($request->user());
    }

    // PUT|PATCH /api/profile | PUT|PATCH /api/admin/profile (Cập nhật thông tin tài khoản)
    public function updateProfile(UpdateProfileRequest $request): JsonResponse
    {
        $user = $request->user();
        $data = $request->validated();

        if ($data !== []) {
            $user->update($data);
        }

        return response()->json([
            'message' => 'Cập nhật thông tin cá nhân thành công.',
            'user'    => new UserResource($user->refresh()),
        ], 200);
    }

    // POST /api/logout | POST /api/admin/logout (Thu hồi token hiện tại)
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json([
            'message' => 'Đăng xuất thành công.',
        ], 200);
    }

    // PUT /api/password | PUT /api/admin/password (Đổi mật khẩu)
    public function changePassword(ChangePasswordRequest $request): JsonResponse
    {
        $request->user()->update([
            'password' => $request->validated('password'),
        ]);

        return response()->json([
            'message' => 'Đổi mật khẩu thành công.',
        ], 200);
    }

    private function registerWithRole(RegisterRequest $request, string $role): JsonResponse
    {
        $data = $request->validated();

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'phone'    => $data['phone'] ?? null,
            'address'  => $data['address'] ?? null,
            'password' => $data['password'],
            'role'     => $role,
            'status'   => 'active',
        ])->refresh();

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message'    => 'Đăng ký tài khoản thành công.',
            'token'      => $token,
            'token_type' => 'Bearer',
            'user'       => new UserResource($user),
        ], 201);
    }

    private function authenticate(LoginRequest $request, ?string $requiredRole = null): JsonResponse
    {
        $credentials = $request->validated();
        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return response()->json([
                'message' => 'Email hoặc mật khẩu không chính xác.',
            ], 401);
        }

        if (! $user->isActive()) {
            return response()->json([
                'message' => 'Tài khoản đã bị khóa.',
            ], 403);
        }

        if ($requiredRole !== null && $user->role !== $requiredRole) {
            return response()->json([
                'message' => 'Tài khoản không có quyền truy cập.',
            ], 403);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message'    => 'Đăng nhập thành công.',
            'token'      => $token,
            'token_type' => 'Bearer',
            'user'       => new UserResource($user),
        ], 200);
    }
}
