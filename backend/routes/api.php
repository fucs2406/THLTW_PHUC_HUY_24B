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

// 1. Categories API
Route::prefix('categories')->group(function () {
    Route::get('/', [CategoryController::class, 'index']);
    Route::post('/', [CategoryController::class, 'store']);
    Route::get('/trash', [CategoryController::class, 'trash']);
    Route::get('/slug/{slug}', [CategoryController::class, 'showBySlug']);
    Route::get('/{id}', [CategoryController::class, 'show'])->whereNumber('id');
    Route::put('/{id}', [CategoryController::class, 'update'])->whereNumber('id');
    Route::patch('/{id}', [CategoryController::class, 'update'])->whereNumber('id');
    Route::delete('/{id}', [CategoryController::class, 'destroy'])->whereNumber('id');
    Route::match(['post', 'patch'], '/{id}/restore', [CategoryController::class, 'restore'])->whereNumber('id');
    Route::delete('/{id}/force', [CategoryController::class, 'forceDelete'])->whereNumber('id');
    Route::get('/{slug}', [CategoryController::class, 'showBySlug']);
});

// 2. Brands API
Route::prefix('brands')->group(function () {
    Route::get('/', [BrandController::class, 'index']);
    Route::post('/', [BrandController::class, 'store']);
    Route::get('/trash', [BrandController::class, 'trash']);
    Route::get('/slug/{slug}', [BrandController::class, 'showBySlug']);
    Route::get('/{id}', [BrandController::class, 'show'])->whereNumber('id');
    Route::put('/{id}', [BrandController::class, 'update'])->whereNumber('id');
    Route::patch('/{id}', [BrandController::class, 'update'])->whereNumber('id');
    Route::delete('/{id}', [BrandController::class, 'destroy'])->whereNumber('id');
    Route::match(['post', 'patch'], '/{id}/restore', [BrandController::class, 'restore'])->whereNumber('id');
    Route::delete('/{id}/force', [BrandController::class, 'forceDelete'])->whereNumber('id');
    Route::get('/{slug}', [BrandController::class, 'showBySlug']);
});

// 3. Products API
Route::prefix('products')->group(function () {
    Route::get('/', [ProductController::class, 'index']);
    Route::post('/', [ProductController::class, 'store']);
    Route::get('/trash', [ProductController::class, 'trash']);
    Route::get('/slug/{slug}', [ProductController::class, 'showBySlug']);
    Route::get('/{id}', [ProductController::class, 'show'])->whereNumber('id');
    Route::put('/{id}', [ProductController::class, 'update'])->whereNumber('id');
    Route::patch('/{id}', [ProductController::class, 'update'])->whereNumber('id');
    Route::delete('/{id}', [ProductController::class, 'destroy'])->whereNumber('id');
    Route::match(['post', 'patch'], '/{id}/restore', [ProductController::class, 'restore'])->whereNumber('id');
    Route::delete('/{id}/force', [ProductController::class, 'forceDelete'])->whereNumber('id');
    Route::get('/{slug}', [ProductController::class, 'showBySlug']);
});
