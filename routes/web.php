<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

// Route cho Dashboard
Route::get('/', [ProductController::class, 'dashboard'])->name('dashboard');

// Route chuẩn Resource cho Product
Route::resource('products', ProductController::class);