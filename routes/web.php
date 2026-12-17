<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\FinanceController as AdminFinanceController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\ClientAuthController;
use App\Http\Controllers\ClientDashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::post('/orders', [OrderController::class, 'store'])
    ->middleware('throttle:20,1')
    ->name('orders.store');

Route::post('/midtrans/notification', [OrderController::class, 'midtransNotification'])
    ->name('midtrans.notification');

Route::get('/orders/finish', function () {
    return view('orders.finish', ['brand' => config('mincity.brand')]);
})->name('orders.finish');

Route::get('/orders/{invoice}/invoice', [OrderController::class, 'invoice'])
    ->name('orders.invoice');
Route::get('/orders/{invoice}/download', [OrderController::class, 'download'])
    ->name('orders.download');

Route::post('/client/login', [ClientAuthController::class, 'login'])
    ->middleware('throttle:10,1')
    ->name('client.login');
Route::post('/client/logout', [ClientAuthController::class, 'logout'])->name('client.logout');

Route::middleware('client')->group(function () {
    Route::get('/client', [ClientDashboardController::class, 'index'])->name('client.dashboard');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('login.submit');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    Route::middleware('admin')->group(function () {
        Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::post('/orders', [AdminOrderController::class, 'store'])->name('orders.store');
        Route::patch('/orders/{order}', [AdminOrderController::class, 'update'])->name('orders.update');
        Route::get('/orders/{order}/edit', [AdminOrderController::class, 'edit'])->name('orders.edit');
        Route::put('/orders/{order}', [AdminOrderController::class, 'updateDetails'])->name('orders.update_details');
        Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
        Route::delete('/orders/{order}', [AdminOrderController::class, 'destroy'])->name('orders.destroy');
        Route::get('/settings', [AdminSettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [AdminSettingController::class, 'update'])->name('settings.update');

        Route::get('/finance', [AdminFinanceController::class, 'index'])->name('finance.index');
        Route::post('/finance/expenses', [AdminFinanceController::class, 'storeExpense'])->name('finance.expenses.store');
        Route::delete('/finance/expenses/{expense}', [AdminFinanceController::class, 'destroyExpense'])->name('finance.expenses.destroy');
    });
});
