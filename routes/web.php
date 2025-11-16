<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboard;
use App\Http\Controllers\Customer\ProductController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Customer\OrderController;
use App\Http\Controllers\Customer\ProfileController;

// Route admin
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminDashboard::class, 'index'])->name('admin.dashboard');

    // CRUD Users
    Route::resource('admin/users', AdminUserController::class)->names([
        'index' => 'admin.users.index',
        'create' => 'admin.users.create',
        'store' => 'admin.users.store',
        'edit' => 'admin.users.edit',
        'update' => 'admin.users.update',
        'destroy' => 'admin.users.destroy',
    ]);

    // CRUD Products
    Route::resource('admin/products', AdminProductController::class)->names([
        'index' => 'admin.products.index',
        'show' => 'admin.products.show',
        'create' => 'admin.products.create',
        'store' => 'admin.products.store',
        'edit' => 'admin.products.edit',
        'update' => 'admin.products.update',
        'destroy' => 'admin.products.destroy',
    ]);

    // Orders Management
    Route::get('admin/orders', [AdminOrderController::class, 'index'])->name('admin.orders.index');
    Route::get('admin/orders/{order}', [AdminOrderController::class, 'show'])->name('admin.orders.show');
    Route::patch('admin/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('admin.orders.update-status');
});

// Halaman utama - Public (bisa diakses tanpa login)
Route::get('/', [CustomerDashboard::class, 'index'])->name('home');

// Route public products (untuk visitor)
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

// Route customer (butuh auth)
Route::prefix('customer')->middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/dashboard', [CustomerDashboard::class, 'index'])->name('customer.dashboard');
    Route::post('/orders', [CustomerDashboard::class, 'store'])->name('customer.orders.store');

    // Produk
    Route::get('/products', [ProductController::class, 'index'])->name('customer.products');
    Route::get('/products/{product}', [ProductController::class, 'show'])->name('customer.products.show');

    // Cart / Keranjang (butuh login)
    Route::get('/cart', [CartController::class, 'index'])->name('customer.cart.index');
    Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('customer.cart.add');
    Route::delete('/cart/remove/{item}', [CartController::class, 'remove'])->name('customer.cart.remove');
    Route::patch('/cart/update/{item}', [CartController::class, 'updateQuantity'])->name('customer.cart.update');
    Route::delete('/cart/clear', [CartController::class, 'clear'])->name('customer.cart.clear');

    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('customer.checkout.index');
    Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('customer.checkout.process');

    // Orders
    Route::get('/orders', [OrderController::class, 'index'])->name('customer.orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('customer.orders.show');
    Route::get('/orders/{order}/invoice', [OrderController::class, 'downloadInvoice'])->name('customer.orders.invoice');

    // Profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('customer.profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('customer.profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('customer.profile.update-password');

    // Backward compatibility routes (chart -> cart)
    Route::get('/chart', [CartController::class, 'index'])->name('customer.chart.index');
    Route::post('/chart/add/{product}', [CartController::class, 'add'])->name('customer.chart.add');
    Route::delete('/chart/remove/{item}', [CartController::class, 'remove'])->name('customer.chart.remove');
    Route::patch('/chart/update/{item}', [CartController::class, 'updateQuantity'])->name('customer.chart.update');
});

require __DIR__ . '/auth.php';
