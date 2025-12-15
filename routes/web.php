<?php

// routes/web.php
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\StoreController as AdminStoreController;
use App\Http\Controllers\Admin\WithdrawalController as AdminWithdrawalController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\Seller\DashboardController as SellerDashboardController;
use App\Http\Controllers\Seller\OrderController as SellerOrderController;
use App\Http\Controllers\Seller\ProductController as SellerProductController;
use App\Http\Controllers\Seller\StoreController as SellerStoreController;
use App\Http\Controllers\Seller\WithdrawalController as SellerWithdrawalController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/stores/{slug}', [StoreController::class, 'show'])->name('stores.show');

// Auth Routes
require __DIR__.'/auth.php';

// Customer Routes (Authenticated)
Route::middleware(['auth'])->group(function () {
    // Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::put('/cart/{cart}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{cart}', [CartController::class, 'remove'])->name('cart.remove');

    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');

    // Orders
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');

    // Reviews
    Route::post('/products/{product}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
});

// Seller Routes
Route::prefix('seller')->name('seller.')->middleware(['auth'])->group(function () {
    
    // Route untuk CUSTOMER yang mau jadi seller (TANPA middleware seller)
    Route::get('/store/create', [SellerStoreController::class, 'create'])->name('store.create');
    Route::post('/store', [SellerStoreController::class, 'store'])->name('store.store');
    
    // Routes yang butuh role SELLER
    Route::middleware(['seller'])->group(function () {
        Route::get('/dashboard', [SellerDashboardController::class, 'index'])->name('dashboard');
        
        // Routes yang butuh store sudah dibuat
        Route::middleware(['has.store'])->group(function () {
            // Store Management
            Route::get('/store/edit', [SellerStoreController::class, 'edit'])->name('store.edit');
            Route::put('/store', [SellerStoreController::class, 'update'])->name('store.update');
            
            // Products
            Route::resource('products', SellerProductController::class);
            
            // Orders
            Route::get('orders', [SellerOrderController::class, 'index'])->name('orders.index');
            Route::get('orders/{order}', [SellerOrderController::class, 'show'])->name('orders.show');
            
            // Withdrawals
            Route::get('withdrawals', [SellerWithdrawalController::class, 'index'])->name('withdrawals.index');
            Route::get('withdrawals/create', [SellerWithdrawalController::class, 'create'])->name('withdrawals.create');
            Route::post('withdrawals', [SellerWithdrawalController::class, 'store'])->name('withdrawals.store');
        });
    });
});

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // Products
    Route::resource('products', AdminProductController::class);
    Route::delete('/products/images/{id}', [AdminProductController::class, 'deleteImage'])->name('products.images.delete');
    
    // Categories
    Route::resource('categories', AdminCategoryController::class);
    
    // Orders
    Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::put('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.update-status');
    
    // Store Management
    Route::get('stores', [AdminStoreController::class, 'index'])->name('stores.index');
    Route::get('stores/{store}', [AdminStoreController::class, 'show'])->name('stores.show');
    Route::put('stores/{store}/approve', [AdminStoreController::class, 'approve'])->name('stores.approve');
    Route::put('stores/{store}/reject', [AdminStoreController::class, 'reject'])->name('stores.reject');
    Route::put('stores/{store}/suspend', [AdminStoreController::class, 'suspend'])->name('stores.suspend');
    Route::put('stores/{store}/activate', [AdminStoreController::class, 'activate'])->name('stores.activate');
    
    // Withdrawals
    Route::get('withdrawals', [AdminWithdrawalController::class, 'index'])->name('withdrawals.index');
    Route::put('withdrawals/{withdrawal}/approve', [AdminWithdrawalController::class, 'approve'])->name('withdrawals.approve');
    Route::put('withdrawals/{withdrawal}/reject', [AdminWithdrawalController::class, 'reject'])->name('withdrawals.reject');
});