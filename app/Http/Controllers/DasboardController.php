<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;   
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
// Redirect ke produk.index
Route::get('/', function () {
    return redirect()->route('produk.index');
});
// Home
Route::get('/home', function () {
    return view('home');
})->name('home');
// Auth routes
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('
register.form');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->name('login.process
');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
// -----------------------------------
//  LANGKAH PENTING:
//  Route create HARUS DI ATAS resource!
// -----------------------------------
// Route untuk membuat produk (tampilan form)
Route::middleware('auth')->group(function () {  
    Route::get('/produk/create', [ProdukController::class, 'create'])->name('produk.create');
});
// Resource route (index & show)
Route::resource('produk', ProdukController::class)->only(['index', 'show']);
Route::middleware('auth')->group(function () {  
    // Simpan produk baru
    Route::post('/produk', [ProdukController::class, 'store'])->name('produk.store');
    // Edit & Update
    Route::get('/produk/{produk}/edit', [ProdukController::class, 'edit'])->name('produk.edit');
    Route::put('/produk/{produk}', [ProdukController::class, 'update'])->name('produk.update');
    // Hapus
    Route::delete('/produk/{produk}', [ProdukController::class, 'destroy'])->name('produk.destroy');
    // Checkout by ID (PERBAIKAN)
    Route::get('/checkout/{id}', [CheckoutController::class, 'checkout'])->name('checkout');
    Route::post('/checkout/{id}', [CheckoutController::class, 'process'])->name('checkout.process');
    // Order routes
    Route::get('/orders', [OrderController::class, 'index']);
    Route::get('/orders/{id}', [OrderController::class, 'show']);
});
// Order success
Route::get('/order-success', function () {
    return view('order-success');
})->name('order.success');
// Dashboard
