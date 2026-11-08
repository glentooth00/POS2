<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ProductController;

Route::middleware('guest')->group(function () {
    Route::get('/', [LoginController::class, 'create'])->name('login');

    Route::post('/login', [LoginController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Products
    Route::get('/products', [ProductController::class, 'index'])
        ->name('products.index');

    Route::post('/products', [ProductController::class, 'store'])
        ->name('products.store');

    Route::delete('/products/{product}', [ProductController::class, 'destroy'])
        ->name('products.destroy');

    // Other modules
    Route::view('/inventory', 'pages.inventory.index')->name('inventory.index');
    Route::view('/stock-entries', 'pages.stock-entries.index')->name('stock-entries.index');
    Route::view('/purchase-returns', 'pages.purchase-returns.index')->name('purchase-returns.index');
    Route::view('/qa-stocks', 'pages.qa-stocks.index')->name('qa-stocks.index');
    Route::view('/daily-sales', 'pages.daily-sales.index')->name('daily-sales.index');
    Route::view('/sales-summary', 'pages.sales-summary.index')->name('sales-summary.index');
    Route::view('/suppliers', 'pages.suppliers.index')->name('suppliers.index');
    Route::view('/categories', 'pages.categories.index')->name('categories.index');
    Route::view('/users', 'pages.users.index')->name('users.index');
    Route::view('/settings', 'pages.settings.index')->name('settings.index');

    // Logout
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});