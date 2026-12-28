<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BrandController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\UserController;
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

// Admin Auth API + Admin Products API (Buổi 2 Next.js)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::post('/login', [AuthController::class, 'adminLogin']);

    // API quản lý sản phẩm cho Buổi 2 (mở tạm không cần đăng nhập theo tài liệu hướng dẫn)
    Route::prefix('products')->group(function () {
        Route::get('/', [ProductController::class, 'adminIndex']);
        Route::get('/trashed', [ProductController::class, 'trash']);
        Route::get('/{id}', [ProductController::class, 'adminShow'])->whereNumber('id');
        Route::post('/', [ProductController::class, 'store']);
        Route::put('/{id}', [ProductController::class, 'update'])->whereNumber('id');
        Route::patch('/{id}', [ProductController::class, 'update'])->whereNumber('id');
        Route::delete('/{id}', [ProductController::class, 'destroy'])->whereNumber('id');
        Route::match(['post', 'patch'], '/{id}/restore', [ProductController::class, 'restore'])->whereNumber('id');
        Route::delete('/{id}/force', [ProductController::class, 'forceDelete'])->whereNumber('id');
    });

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

// 4. Users CRUD API (Quản trị: bắt buộc token Admin)
Route::prefix('users')->middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/', [UserController::class, 'index']);
    Route::post('/', [UserController::class, 'store']);
    Route::get('/trash', [UserController::class, 'trash']);
    Route::get('/{id}', [UserController::class, 'show'])->whereNumber('id');
    Route::put('/{id}', [UserController::class, 'update'])->whereNumber('id');
    Route::patch('/{id}', [UserController::class, 'update'])->whereNumber('id');
    Route::delete('/{id}', [UserController::class, 'destroy'])->whereNumber('id');
    Route::match(['post', 'patch'], '/{id}/restore', [UserController::class, 'restore'])->whereNumber('id');
    Route::delete('/{id}/force', [UserController::class, 'forceDelete'])->whereNumber('id');
});

// 5. Orders API (Hóa đơn / Đơn hàng - bắt buộc đăng nhập)
Route::prefix('orders')->middleware('auth:sanctum')->group(function () {
    Route::get('/', [OrderController::class, 'index']);
    Route::post('/', [OrderController::class, 'store']);
    Route::get('/{id}', [OrderController::class, 'show'])->whereNumber('id');
    Route::get('/{id}/details', [OrderController::class, 'show'])->whereNumber('id');
    Route::get('/{id}/items', [OrderController::class, 'items'])->whereNumber('id');
    Route::match(['post', 'patch'], '/{id}/cancel', [OrderController::class, 'cancel'])->whereNumber('id');

    Route::match(['put', 'patch'], '/{id}/status', [OrderController::class, 'updateStatus'])
        ->whereNumber('id')
        ->middleware('role:admin');
});

// 6. Cart API (Giỏ hàng - bắt buộc đăng nhập)
Route::prefix('cart')->middleware('auth:sanctum')->group(function () {
    Route::get('/', [CartController::class, 'index']);
    Route::post('/', [CartController::class, 'store']);
    Route::post('/items', [CartController::class, 'store']);
    Route::put('/items/{itemId}', [CartController::class, 'update'])->whereNumber('itemId');
    Route::patch('/items/{itemId}', [CartController::class, 'update'])->whereNumber('itemId');
    Route::delete('/items/{itemId}', [CartController::class, 'destroy'])->whereNumber('itemId');
    Route::delete('/', [CartController::class, 'clear']);
});

// 7. Payments API (Chỉ hỗ trợ thanh toán MoMo)
Route::prefix('payments')->group(function () {
    // Công khai: phương thức & callback/webhook từ MoMo
    Route::get('/methods', [PaymentController::class, 'methods']);
    Route::post('/momo/ipn', [PaymentController::class, 'momoIpn']);
    Route::get('/momo/return', [PaymentController::class, 'momoReturn']);

    // Bắt buộc đăng nhập: khởi tạo, xem lịch sử & xác nhận sandbox MoMo
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/', [PaymentController::class, 'index']);
        Route::get('/{id}', [PaymentController::class, 'show'])->whereNumber('id');
        Route::post('/create', [PaymentController::class, 'create']);
        Route::post('/momo/create', [PaymentController::class, 'createMoMo']);
        Route::post('/momo/sandbox-confirm', [PaymentController::class, 'momoSandboxConfirm']);
    });
});
