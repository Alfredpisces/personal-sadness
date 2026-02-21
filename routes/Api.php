<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Manager\InventoryController;
use App\Http\Controllers\Manager\SupplierController;
use App\Http\Controllers\Admin\UserController;

// Inventory API Routes
Route::get('/inventory/items', [InventoryController::class, 'getItems']);
Route::post('/inventory/items', [InventoryController::class, 'store']);
Route::put('/inventory/{id}', [InventoryController::class, 'update']);
Route::delete('/inventory/{id}', [InventoryController::class, 'destroy']);

Route::post('/inventory/deduct-stock', [InventoryController::class, 'deductStock']);
Route::post('/inventory/add-stock', [InventoryController::class, 'addStock']);

Route::get('/inventory/alerts', [InventoryController::class, 'getAlerts']);
Route::get('/inventory/{itemId}/history', [InventoryController::class, 'getStockHistory']);

// Supplier API Routes
Route::get('/suppliers', [SupplierController::class, 'index']);
Route::post('/suppliers', [SupplierController::class, 'store']);
Route::put('/suppliers/{id}', [SupplierController::class, 'update']);
Route::delete('/suppliers/{id}', [SupplierController::class, 'destroy']);

// Staff API Routes
Route::get('/staff', [UserController::class, 'getStaff']);
Route::get('/staff/performance', [UserController::class, 'getStaffPerformance']);
Route::get('/staff/{id}/sales', [UserController::class, 'getStaffSales']);

// User endpoint
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
