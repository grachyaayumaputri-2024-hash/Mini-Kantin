<?php

use App\Http\Controllers\Customer\OrderController;
use App\Http\Controllers\Customer\MyOrdersController;
use App\Http\Controllers\Vendor\AuthController;
use App\Http\Controllers\Vendor\DashboardController;
use App\Http\Controllers\Vendor\ScanController;
use Illuminate\Support\Facades\Route;

// ─── Customer Routes ───────────────────────────────────────────────────────────

Route::get('/', [OrderController::class, 'index'])->name('customer.home');
Route::get('/menu/{vendor}', [OrderController::class, 'menu'])->name('customer.menu');
Route::get('/api/vendor/{vendor}/menus', [OrderController::class, 'getMenusByVendor'])->name('customer.api.menus');
Route::post('/checkout', [OrderController::class, 'checkout'])->name('customer.checkout');
Route::get('/payment/{order}', [OrderController::class, 'payment'])->name('customer.payment');
Route::get('/payment/{order}/status', [OrderController::class, 'checkPaymentStatus'])->name('customer.payment.status');
Route::post('/payment/{order}/mark-paid', [OrderController::class, 'markPaidFromFrontend'])->name('customer.payment.markpaid');
Route::get('/success/{order}', [OrderController::class, 'success'])->name('customer.success');

// Halaman QR Code pesanan saya — bisa diakses kapan saja dengan Guest Code
Route::get('/pesanan-saya', [MyOrdersController::class, 'index'])->name('customer.my-orders');

// Midtrans Webhook (no CSRF)
Route::post('/webhook/midtrans', [OrderController::class, 'webhook'])
    ->name('midtrans.webhook')
    ->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);

// ─── Vendor Routes ─────────────────────────────────────────────────────────────

Route::prefix('vendor')->name('vendor.')->group(function () {
    Route::middleware('guest:vendor')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login']);
    });

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('auth:vendor')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/menus', [DashboardController::class, 'menus'])->name('menus');
        Route::post('/menus', [DashboardController::class, 'storeMenu'])->name('menus.store');
        Route::put('/menus/{menu}', [DashboardController::class, 'updateMenu'])->name('menus.update');
        Route::delete('/menus/{menu}', [DashboardController::class, 'destroyMenu'])->name('menus.destroy');
        Route::post('/categories', [DashboardController::class, 'storeCategory'])->name('categories.store');
        Route::get('/orders', [DashboardController::class, 'orders'])->name('orders');

        // QR Scanner
        Route::get('/scan', [ScanController::class, 'index'])->name('scan');
        Route::post('/scan/lookup', [ScanController::class, 'lookup'])->name('scan.lookup');
    });
});