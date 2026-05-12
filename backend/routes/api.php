<?php

use App\Http\Controllers\Api\AnalyticsController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\InvoiceController;
use App\Http\Controllers\Api\ShipmentController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
    Route::get('/me', [AuthController::class, 'me'])->middleware('auth:sanctum');
});

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('customers', CustomerController::class);
    Route::apiResource('shipments', ShipmentController::class);
    Route::apiResource('invoices', InvoiceController::class)->only(['index', 'show']);

    Route::get('analytics/overview', [AnalyticsController::class, 'overview']);
    Route::get('analytics/revenue', [AnalyticsController::class, 'revenue']);
    Route::get('analytics/on-time', [AnalyticsController::class, 'onTimePerformance']);
});

