<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\DiscountController;
use App\Http\Controllers\Api\MidtransWebhookController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ShiftController;
use App\Http\Controllers\Api\StaffController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('signin', [AuthController::class, 'signin']);
        Route::post('signout', [AuthController::class, 'signout'])->middleware('auth:sanctum');
        Route::post('me', [AuthController::class, 'me'])->middleware('auth:sanctum');
    });

    Route::prefix('discounts')->group(function () {
        Route::get('/', [DiscountController::class, 'index'])->middleware('auth:sanctum');
    });

    Route::prefix('products')->group(function () {
        Route::get('/', [ProductController::class, 'index'])->middleware('auth:sanctum');
    });

    Route::prefix('categories')->group(function () {
        Route::get('/', [CategoryController::class, 'indexCategory'])->middleware('auth:sanctum');
    });

    Route::prefix('subcategories')->group(function () {
        Route::get('/', [CategoryController::class, 'indexSubCategory'])->middleware('auth:sanctum');
    });

    Route::prefix('orders')->group(function () {
        Route::get('/', [OrderController::class, 'getOrders'])->middleware('auth:sanctum');
        Route::post('/', [OrderController::class, 'post'])->middleware('auth:sanctum');
        Route::post('/audit', [OrderController::class, 'audit'])->middleware('auth:sanctum');
        Route::post('/cancel/{id}', [OrderController::class, 'cancelOrder'])->middleware('auth:sanctum');
        Route::get('/status/{id}', [OrderController::class, 'getStatus'])->middleware('auth:sanctum');
    });

    Route::prefix('shift')->group(function () {
        Route::post('create', [ShiftController::class, 'create_shift'])->middleware('auth:sanctum');
        Route::post('close', [ShiftController::class, 'close_shift'])->middleware('auth:sanctum');
        Route::post('status', [ShiftController::class, 'status'])->middleware('auth:sanctum');
    });

    Route::prefix('staff')->group(function () {
        Route::get('/', [StaffController::class, 'index'])->middleware('auth:sanctum');
        Route::post('/post-absen', [StaffController::class, 'submitAbsen'])->middleware('auth:sanctum');
    });

    Route::post('midtrans/notification', [MidtransWebhookController::class, 'handle']);
});
