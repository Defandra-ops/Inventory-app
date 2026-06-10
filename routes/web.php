<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\AccountController;
use App\Http\Controllers\Api\DashboardController;

Route::get('/', function () {
    return view('app');
});

Route::prefix('api')->group(function () {
    Route::apiResource('products', ProductController::class);
    Route::apiResource('accounts', AccountController::class);
    Route::post('accounts/{account}/transactions', [AccountController::class, 'transact']);
    Route::get('dashboard', [DashboardController::class, 'dashboard']);
    Route::get('dashboard/stats', [DashboardController::class, 'stats']);
    Route::get('dashboard/transactions', [DashboardController::class, 'transactions']);
    Route::get('dashboard/reports', [DashboardController::class, 'reports']);
    Route::get('dashboard/reports/export', [DashboardController::class, 'exportReports']);
});


Route::fallback(function () {
    return view('app');
});
