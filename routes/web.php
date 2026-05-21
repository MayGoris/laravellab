<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Products;
use App\Http\Controllers\CartController;
use App\Http\Controllers\LanguageController;

/**Route::get('/', function () {
    return view('index');
});*/

Route::get('/', [Products::class, 'index'])->name('home');

Route::get('/about', function () {
    return view('about');
});

/**Route::get('/products', function () {
    return view('products');
});*/
Route::get('/products', [Products::class, 'products'])->name('products');

Route::get('/single_product/{id}', [Products::class, 'single_product'])->name('single_product');

Route::post('add_to_cart', [CartController::class, 'add_to_cart'])->name('add_to_cart');

Route::get('cart', [CartController::class, 'cart'])->name('cart');

Route::get('/services', function () {
    return view('services');
});

Route::get('/gallery', function () {
    return view('gallery');
});

Route::get('/contact', function () {
    return view('contact');
});

Route::get('/language/{locale}', [LanguageController::class, 'switch'])
    ->name('language.switch');
