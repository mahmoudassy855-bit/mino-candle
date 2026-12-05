<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\StoreController;
use Illuminate\Support\Facades\Route;

// المتجر
Route::get('/', [StoreController::class, 'home'])->name('home');
Route::get('/shop', [StoreController::class, 'shop'])->name('shop');
Route::get('/product/{slug}', [StoreController::class, 'product'])->name('product');

// السلة
Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update/{product}', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove/{product}', [CartController::class, 'remove'])->name('cart.remove');

// إتمام الطلب
Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/order/{order}/success', [CheckoutController::class, 'success'])->name('order.success');

// النشرة البريدية
Route::post('/newsletter', [NewsletterController::class, 'store'])->name('newsletter');

// حسابات العملاء
Route::get('/register', [CustomerAuthController::class, 'showRegister'])->name('register');
Route::post('/register', [CustomerAuthController::class, 'register'])->name('register.post');
Route::get('/login', [CustomerAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [CustomerAuthController::class, 'login'])->name('login.post');
Route::post('/logout', [CustomerAuthController::class, 'logout'])->name('logout');

Route::middleware('customer')->group(function () {
    Route::get('/account', [AccountController::class, 'orders'])->name('account.orders');
});

// لوحة التحكم
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

Route::middleware('admin')->prefix('admin')->group(function () {
    Route::get('/', fn () => redirect()->route('admin.orders'));

    // الطلبات
    Route::get('/orders', [OrderController::class, 'index'])->name('admin.orders');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('admin.order');
    Route::post('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('admin.order.status');

    // المنتجات
    Route::get('/products', [ProductController::class, 'index'])->name('admin.products');
    Route::get('/products/create', [ProductController::class, 'create'])->name('admin.product.create');
    Route::post('/products', [ProductController::class, 'store'])->name('admin.product.store');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('admin.product.edit');
    Route::post('/products/{product}', [ProductController::class, 'update'])->name('admin.product.update');
    Route::post('/products/{product}/toggle', [ProductController::class, 'toggle'])->name('admin.product.toggle');
    Route::post('/products/{product}/delete', [ProductController::class, 'destroy'])->name('admin.product.delete');
});
