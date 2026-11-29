<?php

use App\Http\Controllers\Api\AddressController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BundleController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CustomOrderController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\RegionController;
use App\Http\Controllers\Api\RefundController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {

    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::post('/email/verify', [AuthController::class, 'verifyEmail'])->middleware('throttle:10,1');
    Route::post('/email/resend', [AuthController::class, 'resendVerificationOtp'])->middleware('throttle:3,1');
    Route::post('/password/forgot', [AuthController::class, 'forgotPassword'])->middleware('throttle:3,1');
    Route::post('/password/verify-otp', [AuthController::class, 'verifyPasswordResetOtp'])->middleware('throttle:10,1');
    Route::post('/password/reset', [AuthController::class, 'resetPassword'])->middleware('throttle:10,1');

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::put('/profile', [AuthController::class, 'updateProfile']);
        Route::post('/logout', [AuthController::class, 'logout']);

    });

});

Route::middleware('auth:sanctum')->group(function () {

    Route::prefix('addresses')->group(function () {
        Route::get('/', [AddressController::class, 'index']);
        Route::post('/', [AddressController::class, 'store']);
        Route::get('/{address}', [AddressController::class, 'show']);
        Route::put('/{address}', [AddressController::class, 'update']);
        Route::delete('/{address}', [AddressController::class, 'destroy']);
        Route::patch('/{address}/primary', [AddressController::class, 'setPrimary']);
    });

    Route::prefix('cart')->group(function () {
        Route::get('/', [CartController::class, 'index']);
        Route::post('/items', [CartController::class, 'store']);
        Route::put('/items/{cartItem}', [CartController::class, 'update']);
        Route::delete('/items/{cartItem}', [CartController::class, 'destroy']);
        Route::delete('/', [CartController::class, 'clear']);
    });

    Route::prefix('orders')->group(function () {
        Route::get('/', [OrderController::class, 'index']);
        Route::post('/', [OrderController::class, 'store']);
        Route::get('/{order}', [OrderController::class, 'show']);
        Route::post('/{order}/cancel', [OrderController::class, 'cancel']);
        Route::post('/{order}/refund', [RefundController::class, 'store']);
        Route::post('/{order}/complete', [OrderController::class, 'completeOrder']);
    });

    Route::post('/vouchers/validate', [OrderController::class, 'validateVoucher']);

    Route::get('/refunds', [RefundController::class, 'index']);
    Route::get('/refunds/{refundRequest}', [RefundController::class, 'show']);
    Route::post('/refunds/{refundRequest}/cancel', [RefundController::class, 'cancel']);
    Route::get('/refunds/{refundRequest}/evidence', [RefundController::class, 'evidence'])->name('api.refunds.evidence');

    Route::prefix('payments')->group(function () {
        Route::post('/{order}/snap-token', [PaymentController::class, 'create']);
    });

    Route::prefix('custom-orders')->group(function () {
        Route::get('/', [CustomOrderController::class, 'index']);
        Route::post('/', [CustomOrderController::class, 'store']);
        Route::get('/{customOrder}', [CustomOrderController::class, 'show']);
        Route::post('/{customOrder}/attachments', [CustomOrderController::class, 'addAttachments']);
        Route::post('/{customOrder}/approve', [CustomOrderController::class, 'approve']);
        Route::post('/{customOrder}/cancel', [CustomOrderController::class, 'cancel']);
    });

});


Route::prefix('products')->group(function () {
    Route::get('/', [ProductController::class, 'index']);
    Route::get('/{product}', [ProductController::class, 'show']);
});

Route::prefix('categories')->group(function () {
    Route::get('/', [CategoryController::class, 'index']);
    Route::get('/{category}', [CategoryController::class, 'show']);
});

Route::prefix('bundles')->group(function () {
    Route::get('/', [BundleController::class, 'index']);
    Route::get('/{product}', [BundleController::class, 'show']);
});

Route::post('/payments/midtrans/webhook', [PaymentController::class, 'notification']);

Route::get('/storage-image/custom-orders/{path}', function (\Illuminate\Http\Request $request, string $path) {
    $attachment = \App\Models\CustomOrderAttachment::query()
        ->where('file_path', 'custom-orders/'.$path)
        ->whereHas('customOrder', fn ($query) => $query->where('user_id', $request->user()->id))
        ->firstOrFail();

    return $attachment->imageResponse();
})->where('path', '.*')->middleware('auth:sanctum');

Route::get('/storage-image/{path}', function ($path) {
    abort_if(str_starts_with($path, 'custom-orders/'), 404);

    $publicDirectory = realpath(storage_path('app/public'));
    $filePath = realpath(storage_path('app/public/'.$path));

    if (! $publicDirectory || ! $filePath ||
        ! str_starts_with($filePath, $publicDirectory.DIRECTORY_SEPARATOR) ||
        str_starts_with($filePath, $publicDirectory.DIRECTORY_SEPARATOR.'custom-orders'.DIRECTORY_SEPARATOR) ||
        ! is_file($filePath)) {
        return response()->json(['message' => 'File tidak ditemukan'], 404);
    }

    return response()->file($filePath, ['Access-Control-Allow-Origin' => '*']);
})->where('path', '.*');

Route::prefix('regions')->group(function () {
    Route::get('/provinces', [RegionController::class, 'provinces']);
    Route::get('/regencies/{provinceCode}', [RegionController::class, 'regencies'])->where('provinceCode', '[0-9]{2}');
    Route::get('/districts/{cityCode}', [RegionController::class, 'districts'])->where('cityCode', '[0-9]{2}\.[0-9]{2}');
    Route::get('/villages/{districtCode}', [RegionController::class, 'villages'])->where('districtCode', '[0-9]{2}\.[0-9]{2}\.[0-9]{2}');
});
