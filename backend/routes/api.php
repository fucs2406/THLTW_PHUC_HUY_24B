<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BrandController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// 0. Auth API (Đăng ký, Đăng nhập, Tài khoản)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/password/send-otp', [AuthController::class, 'sendPasswordOtp']);
Route::post('/password/verify-otp', [AuthController::class, 'verifyPasswordOtp']);
Route::match(['post', 'put'], '/password/reset-otp', [AuthController::class, 'resetPasswordWithOtp']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::get('/profile', [AuthController::class, 'me']);
    Route::match(['put', 'patch'], '/profile', [AuthController::class, 'updateProfile']);
    Route::put('/password', [AuthController::class, 'changePassword']);
});

// Admin Auth API
Route::prefix('admin')->name('admin.')->group(function () {
    Route::post('/login', [AuthController::class, 'adminLogin']);

    Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
        Route::get('/profile', [AuthController::class, 'me']);
        Route::match(['put', 'patch'], '/profile', [AuthController::class, 'updateProfile']);
        Route::put('/password', [AuthController::class, 'changePassword']);
        Route::post('/register', [AuthController::class, 'registerAdmin']);
    });
});

// 1-3. Categories, Brands, Products API
$catalogResources = [
    'categories' => CategoryController::class,
    'brands'     => BrandController::class,
    'products'   => ProductController::class,
];

foreach ($catalogResources as $prefix => $controller) {
    Route::prefix($prefix)->group(function () use ($controller) {
        // Công khai: xem danh sách & chi tiết
        Route::get('/', [$controller, 'index']);
        Route::get('/slug/{slug}', [$controller, 'showBySlug']);
        Route::get('/{id}', [$controller, 'show'])->whereNumber('id');

        // Quản trị (bắt buộc token Admin): thêm, sửa, xóa mềm, thùng rác, khôi phục, xóa vĩnh viễn
        Route::middleware(['auth:sanctum', 'role:admin'])->group(function () use ($controller) {
            Route::post('/', [$controller, 'store']);
            Route::get('/trash', [$controller, 'trash']);
            Route::put('/{id}', [$controller, 'update'])->whereNumber('id');
            Route::patch('/{id}', [$controller, 'update'])->whereNumber('id');
            Route::delete('/{id}', [$controller, 'destroy'])->whereNumber('id');
            Route::match(['post', 'patch'], '/{id}/restore', [$controller, 'restore'])->whereNumber('id');
            Route::delete('/{id}/force', [$controller, 'forceDelete'])->whereNumber('id');
        });

        // Đặt cuối cùng để không trùng với /trash hoặc /slug/{slug}
        Route::get('/{slug}', [$controller, 'showBySlug']);
    });
}
