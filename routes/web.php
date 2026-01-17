<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SellerController;


// Default route
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});
// Login routes
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login-submit', [AuthController::class, 'login'])->name('login.submit');

// Dashboard route
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{id}/pdf', [ProductController::class, 'pdf'])->name('products.pdf');



Route::get('/sellers', [SellerController::class, 'index'])->name('sellers.index');
Route::post('/sellers', [SellerController::class, 'store'])->name('sellers.store');
Route::get('/products/{id}/pdf', [ProductController::class, 'pdf'])
    ->name('products.pdf');

Route::post('/logout', function () {
    auth()->logout(); // Laravel Auth logout
    request()->session()->invalidate(); // invalidate session
    request()->session()->regenerateToken(); // regenerate CSRF token
    return redirect('/login'); // redirect to login
})->name('logout');
