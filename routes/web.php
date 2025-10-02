<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\FrontProductController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CustomOrderController;





Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('login.google');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback']);


// dashboard admin (hanya bisa diakses setelah login & role admin)
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])
    ->name('admin.dashboard')
    ->middleware('auth');

Route::get('/tentang', function () {
    return view('tentang');
})->name('tentang');

Route::middleware('auth')->group(function () {
    // Profil
    Route::get('/profile', [UserController::class, 'profile'])->name('user.profile');
    Route::get('/profile/edit', [UserController::class, 'edit'])->name('user.profile.edit');
    Route::post('/profile/update', [UserController::class, 'update'])->name('user.profile.update');

    // Pesanan Saya
    Route::get('/pesanan-saya', [OrderController::class, 'index'])->name('user.orders');
});



Route::prefix('admin')->name('admin.')->group(function(){
    Route::resource('product', ProductController::class);
});

Route::prefix('admin')->name('admin.')->group(function () {
    
    Route::get('products/manage', [ProductController::class, 'index'])->name('products.manage');
    Route::get('products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('products/store', [ProductController::class, 'store'])->name('products.store');
    Route::get('products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
    Route::get('products/{id}', [ProductController::class, 'show'])->name('admin.products.show');
    Route::delete('/admin/product/photo/{id}', [ProductController::class, 'deletePhoto']);
Route::delete('/admin/product/{id}/remove-size-guide', [ProductController::class, 'deleteSizeGuide']);

});


// Tambah ke keranjang
Route::post('/cart/{product}/add', [CartController::class, 'add'])
    ->name('cart.add');

Route::get('/cart', [CartController::class, 'index'])
    ->name('cart.index');

// Produk best seller
Route::get('/best-seller', [FrontProductController::class, 'bestSeller'])
    ->name('product.best_seller');




    // Order
Route::get('/order/{product}/beli', [OrderController::class, 'beli'])->name('order.beli');
Route::post('/order/store', [OrderController::class, 'store'])->name('order.store');



Route::get('/products', [FrontProductController::class, 'index'])->name('product.index');
Route::get('/best-seller', [FrontProductController::class, 'bestSeller'])->name('product.best_seller');


Route::get('/custom-order', [CustomOrderController::class, 'index'])->name('custom.order');
Route::post('/custom-order', [CustomOrderController::class, 'store'])->name('custom.order.store');

Route::get('/', [HomeController::class, 'index'])->name('home');