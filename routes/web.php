<?php

use App\Http\Controllers\OrderController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// Halaman statis
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

// Mengelola produk (CRUD)
Route::resource('products', ProductController::class);

// Keranjang belanja
Route::get('/cart', [OrderController::class, 'cart'])->name('cart');

// Checkout
Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
