<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\OrderController;

Route::get('/test-auth', function () {
    return response()->json([
        'message' => 'Authentication route working'
    ]);
});

Route::prefix('v1')
    ->middleware('api.token')
    ->group(function () {

    Route::get('/products', [
        ProductController::class,
        'index'
    ]);

    Route::post('/orders', [
    OrderController::class,
    'store'
])->middleware('throttle:api-orders');

    Route::get('/orders/summary', [
        OrderController::class,
        'summary'
    ]);
});