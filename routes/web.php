<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController; // Pastikan ini ada

Route::get('/', function () {
    return view('welcome');
});

// Baris ini yang paling penting agar /products bisa diakses
Route::resource('products', ProductController::class);