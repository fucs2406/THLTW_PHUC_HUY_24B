<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ChangePasswordRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\ResetPasswordWithOtpRequest;
use App\Http\Requests\SendPasswordOtpRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Http\Requests\VerifyPasswordOtpRequest;
use App\Http\Resources\UserResource;
use App\Mail\PasswordOtpMail;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    private const OTP_EXPIRE_MINUTES = 10;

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

    // PUT|PATCH /api/profile | PUT|PATCH /api/admin/profile (Cập nhật thông tin cá nhân)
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

    // PUT /api/password | PUT /api/admin/password (Đổi mật khẩu bằng mật khẩu hiện tại)
    public function changePassword(ChangePasswordRequest $request): JsonResponse
    {
        $request->user()->update([
            'password' => $request->validated('password'),
        ]);

        return response()->json([
            'message' => 'Đổi mật khẩu thành công.',
        ], 200);
    }

    // POST /api/password/send-otp (Gửi mã OTP 6 số về email)
    public function sendPasswordOtp(SendPasswordOtpRequest $request): JsonResponse
    {
        $email = $request->validated('email');
        $user = User::where('email', $email)->firstOrFail();

        if (! $user->isActive()) {
            return response()->json([
                'message' => 'Tài khoản đã bị khóa.',
            ], 403);
        }

        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            [
                'token'      => Hash::make($otp),
                'created_at' => now(),
            ]
        );

        Mail::to($user->email)->send(new PasswordOtpMail($otp, $user->name, self::OTP_EXPIRE_MINUTES));

        return response()->json([
            'message'            => "Mã OTP đã được gửi tới email {$user->email}.",
            'email'              => $user->email,
            'expires_in_minutes' => self::OTP_EXPIRE_MINUTES,
        ], 200);
    }

    // POST /api/password/verify-otp (Kiểm tra mã OTP người dùng nhập)
    public function verifyPasswordOtp(VerifyPasswordOtpRequest $request): JsonResponse
    {
        $data = $request->validated();

        if ($error = $this->validateOtp($data['email'], $data['otp'])) {
            return response()->json(['message' => $error], 422);
        }

        return response()->json([
            'message' => 'Mã OTP hợp lệ.',
        ], 200);
    }

    // POST|PUT /api/password/reset-otp (Nhập OTP + sửa mật khẩu mới)
    public function resetPasswordWithOtp(ResetPasswordWithOtpRequest $request): JsonResponse
    {
        $data = $request->validated();

        if ($error = $this->validateOtp($data['email'], $data['otp'])) {
            return response()->json(['message' => $error], 422);
        }

        $user = User::where('email', $data['email'])->firstOrFail();

        if (! $user->isActive()) {
            return response()->json([
                'message' => 'Tài khoản đã bị khóa.',
            ], 403);
        }

        $user->update([
            'password' => $data['password'],
        ]);

        DB::table('password_reset_tokens')->where('email', $user->email)->delete();

        return response()->json([
            'message' => 'Đổi mật khẩu thành công.',
        ], 200);
    }

    private function validateOtp(string $email, string $otp): ?string
    {
        $record = DB::table('password_reset_tokens')->where('email', $email)->first();

        if (! $record) {
            return 'Mã OTP không tồn tại hoặc đã được sử dụng.';
        }

        if (Carbon::parse($record->created_at)->addMinutes(self::OTP_EXPIRE_MINUTES)->isPast()) {
            DB::table('password_reset_tokens')->where('email', $email)->delete();

            return 'Mã OTP đã hết hạn. Vui lòng yêu cầu mã mới.';
        }

        if (! Hash::check($otp, $record->token)) {
            return 'Mã OTP không chính xác.';
        }

        return null;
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
