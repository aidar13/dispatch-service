<?php

declare(strict_types=1);

use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\VehicleController;
use App\Http\Middleware\AuthenticateApiKey;
use Illuminate\Support\Facades\Route;

Route::middleware(AuthenticateApiKey::class)->group(function (): void {
    Route::get('orders', [OrderController::class, 'index']);
    Route::post('orders', [OrderController::class, 'store']);
    Route::get('orders/{id}', [OrderController::class, 'show'])->whereNumber('id');
    Route::post('orders/{id}/assign', [OrderController::class, 'assign'])->whereNumber('id');
    Route::patch('orders/{id}/status', [OrderController::class, 'changeStatus'])->whereNumber('id');

    Route::post('vehicles', [VehicleController::class, 'store']);
    Route::get('monitoring/fleet', [VehicleController::class, 'fleet']);
});
