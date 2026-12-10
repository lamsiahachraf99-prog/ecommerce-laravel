<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SimulatedPayPalController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('products.index'));

// Admin only (must be BEFORE products/{product})
Route::middleware(['auth', 'can:access-admin'])->group(function () {
    Route::resource('products', ProductController::class)->except(['index', 'show']);

    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::patch('/admin/orders/{order}/status', [AdminController::class, 'updateStatus'])->name('admin.orders.status');
});

// Public
Route::resource('products', ProductController::class)->only(['index', 'show']);

// Logged-in clients
Route::middleware('auth')->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/items/{item}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/items/{item}', [CartController::class, 'remove'])->name('cart.remove');
    Route::delete('/cart', [CartController::class, 'clear'])->name('cart.clear');

    // Checkout + payment
    Route::get('/checkout', [OrderController::class, 'create'])->name('checkout.create');
    Route::post('/checkout', [OrderController::class, 'store'])->name('checkout.store');
    Route::get('/checkout/return', [OrderController::class, 'complete'])->name('checkout.return');
    Route::get('/checkout/cancel', [OrderController::class, 'cancel'])->name('checkout.cancel');

    // Fake PayPal approval page (only works with PAYMENT_DRIVER=simulated)
    Route::get('/payments/simulated/paypal/{token}', [SimulatedPayPalController::class, 'show'])->name('simulated.paypal.show');
    Route::post('/payments/simulated/paypal/{token}/approve', [SimulatedPayPalController::class, 'approve'])->name('simulated.paypal.approve');
    Route::post('/payments/simulated/paypal/{token}/cancel', [SimulatedPayPalController::class, 'cancel'])->name('simulated.paypal.cancel');

    // My orders
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
});

Route::get('/admin-test', fn () => 'Welcome, admin!')
    ->middleware(['auth', 'can:access-admin']);
