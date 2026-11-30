<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\BrandController;
use App\Http\Controllers\Api\ProductController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// 1. Categories API (Mục 3.7 & Mục 6.3 Bài 1 & BTVN)
Route::prefix('categories')->group(function () {
    Route::get('/', [CategoryController::class, 'index']);
    Route::get('/slug/{slug}', [CategoryController::class, 'showBySlug']);
    Route::get('/{id}', [CategoryController::class, 'show'])->whereNumber('id');
    Route::get('/{slug}', [CategoryController::class, 'showBySlug']); // Bài 1 mục 6.3
});

// 2. Brands API (Mục 6.3 Bài 2 & BTVN)
Route::prefix('brands')->group(function () {
    Route::get('/', [BrandController::class, 'index']);
    Route::get('/slug/{slug}', [BrandController::class, 'showBySlug']);
    Route::get('/{id}', [BrandController::class, 'show'])->whereNumber('id');
    Route::get('/{slug}', [BrandController::class, 'showBySlug']);
});

// 3. Products API (Mục 6.3 Bài 3 & BTVN)
Route::prefix('products')->group(function () {
    Route::get('/', [ProductController::class, 'index']);
    Route::get('/slug/{slug}', [ProductController::class, 'showBySlug']);
    Route::get('/{id}', [ProductController::class, 'show'])->whereNumber('id');
    Route::get('/{slug}', [ProductController::class, 'showBySlug']);
});
