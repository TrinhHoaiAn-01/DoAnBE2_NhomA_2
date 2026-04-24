<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\RoleReportController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController as StoreProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/san-pham', [StoreProductController::class, 'index'])->name('products.index');
Route::get('/san-pham/{product:slug}', [StoreProductController::class, 'show'])->name('products.show');
Route::get('/gio-hang', [CartController::class, 'index'])->name('cart.index');
Route::post('/gio-hang/{product}', [CartController::class, 'store'])->name('cart.store');
Route::put('/gio-hang/{product}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/gio-hang/{product}', [CartController::class, 'destroy'])->name('cart.destroy');

Route::middleware('guest')->group(function (): void {
    Route::get('/dang-nhap', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/dang-nhap', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/dang-ky', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/dang-ky', [AuthController::class, 'register'])->name('register.submit');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/dang-xuat', [AuthController::class, 'logout'])->name('logout');
    Route::get('/tai-khoan', [AccountController::class, 'show'])->name('account.show');
    Route::put('/tai-khoan', [AccountController::class, 'update'])->name('account.update');
    Route::get('/thanh-toan', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/thanh-toan', [CheckoutController::class, 'store'])->name('checkout.store');
});

Route::prefix('admin')->middleware(['auth', 'role:admin'])->name('admin.')->group(function (): void {
    Route::resource('categories', CategoryController::class)
        ->except(['show', 'create', 'edit']);
    Route::resource('products', ProductController::class)
        ->except(['show', 'create', 'edit']);
    Route::get('users', [UserController::class, 'index'])->name('users.index');
    Route::put('users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
    Route::put('orders/{order}', [OrderController::class, 'update'])->name('orders.update');
    Route::get('roles-reports', [RoleReportController::class, 'index'])->name('roles-reports.index');
});
