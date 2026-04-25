<?php

use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\AdminDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/produks', [ProdukController::class, 'index'])->name('produks.index');
Route::get('/produks/{produk}', [ProdukController::class, 'show'])->name('produks.show');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/produks/create', [ProdukController::class, 'create'])->name('produks.create');
    Route::post('/produks', [ProdukController::class, 'store'])->name('produks.store');
    Route::get('/produks/{produk}/edit', [ProdukController::class, 'edit'])->name('produks.edit');
    Route::put('/produks/{produk}', [ProdukController::class, 'update'])->name('produks.update');
    Route::patch('/produks/{produk}', [ProdukController::class, 'update']);
    Route::delete('/produks/{produk}', [ProdukController::class, 'destroy'])->name('produks.destroy');
});
Route::post('/checkout/{produk}', [PaymentController::class, 'checkout'])->name('checkout');
Route::post('/payment/callback', [PaymentController::class, 'callback']);
Route::get('/payment/success', [PaymentController::class, 'success'])->name('payment.success');

use App\Http\Controllers\UserDashboardController;

Route::middleware(['auth'])->prefix('dashboard')->group(function () {
    Route::get('/', [UserDashboardController::class, 'index'])->name('dashboard');
    Route::get('/orders', [UserDashboardController::class, 'myOrders'])->name('user.orders');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/users', [AdminDashboardController::class, 'users'])->name('users');
    Route::delete('/users/{user}', [AdminDashboardController::class, 'deleteUser'])->name('users.delete');
    Route::get('/products', [AdminProductController::class, 'index'])->name('products');
    Route::get('/products/create', [AdminProductController::class, 'create'])->name('products.create');
    Route::post('/products', [AdminProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [AdminProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [AdminProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [AdminProductController::class, 'destroy'])->name('products.delete');
    Route::get('/transactions', [AdminDashboardController::class, 'transactions'])->name('transactions');
});

use App\Http\Controllers\ProfileController;

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

use App\Http\Controllers\Auth\RegisteredUserController;

Route::get('/admin/register', [RegisteredUserController::class, 'adminCreate'])->name('admin.register');
Route::post('/admin/register', [RegisteredUserController::class, 'adminStore']);

require __DIR__.'/auth.php';
