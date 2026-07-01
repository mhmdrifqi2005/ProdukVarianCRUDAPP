<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductVariantController;

Route::resource('product', ProductController::class);
Route::resource('product-variant', ProductVariantController::class);

