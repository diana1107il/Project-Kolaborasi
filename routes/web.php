<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CheckoutController;

// LOGIN
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->name('login.process');

// REGISTER
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register.form');
Route::post('/register', [AuthController::class, 'registerPost'])->name('register.process');

// LOGOUT
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// HOME
Route::get('/', function () {
    return view('home');
})->name('home');
Route::post('/', function () {
    return view('home');
})->name('home.post');

// PRODUK UNTUK SEMUA
Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');
Route::get('/produk/{produk}', [ProdukController::class, 'show'])->name('produk.show');

// ADMIN ONLY
Route::middleware(['auth'])->group(function () {

    Route::get('/kategori/{kategori}', [ProdukController::class, 'kategori'])->name('produk.kategori');
    
    Route::get('/produk/create', [ProdukController::class, 'create'])->name('produk.create');

    Route::post('/produk', [ProdukController::class, 'store'])->name('produk.store');

    Route::get('/produk/{produk}/edit', [ProdukController::class, 'edit'])->name('produk.edit');
    Route::put('/produk/{produk}', [ProdukController::class, 'update'])->name('produk.update');
    Route::delete('/produk/{produk}', [ProdukController::class, 'destroy'])->name('produk.destroy');

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
});

// CHECKOUT UNTUK USER LOGIN
Route::middleware(['auth'])->group(function () {
    Route::get('/checkout/{id}', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout/process/{id}', [CheckoutController::class, 'process'])->name('checkout.process');
});

// ORDER SUCCESS
Route::get('/order-success', function () {
    return view('order-success');
})->name('order.success');
