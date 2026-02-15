<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\InventoryController;
use App\Http\Controllers\Api\InventoryItemController;
use App\Http\Controllers\Api\StockController;
use App\Http\Controllers\Api\StockTransferController;
use App\Http\Controllers\Api\WarehouseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', fn (Request $request) => $request->user());
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/inventory', [InventoryController::class, 'index']);
    Route::get('/inventory-items', [InventoryItemController::class, 'index']);
    Route::get('/warehouses', [WarehouseController::class, 'index']);
    Route::get('/warehouses/{id}/inventory', [WarehouseController::class, 'inventory']);

    Route::patch('/stock-transfers/{stock_transfer}/status', [StockTransferController::class, 'changeStatus'])->name('stock-transfers.change-status');
    Route::apiResource('stock-transfers', StockTransferController::class)->except(['create', 'edit']);
    Route::put('/stocks/{stock}', [StockController::class, 'update']);
});
