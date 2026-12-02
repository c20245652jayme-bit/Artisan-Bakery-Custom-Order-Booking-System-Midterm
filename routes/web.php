<?php

use App\Http\Controllers\BakeryOrderController;
use App\Http\Controllers\DashboardController;
use App\Http\Middleware\EnsureAdmin;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', EnsureAdmin::class])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');
    Route::patch('/bookings/{bakeryOrder}/cancel', [BakeryOrderController::class, 'cancel'])
        ->name('bookings.cancel');
});

Route::get('/', [BakeryOrderController::class, 'create'])
    ->name('bakery.order.create');
Route::post('/order', [BakeryOrderController::class, 'store'])
    ->name('bakery.order.store');
