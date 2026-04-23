<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::resource('categories', CategoryController::class)
        ->except(['show', 'create', 'edit']);
    Route::resource('products', ProductController::class)
        ->except(['show', 'create', 'edit']);
});
