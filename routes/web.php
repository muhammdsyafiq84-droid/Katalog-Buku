



<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', [ProductController::class, 'home']);

Route::get('/produk', [ProductController::class, 'index']);

Route::get('/produk/{id}', [ProductController::class, 'show']);