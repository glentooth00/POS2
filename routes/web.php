
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\StockEntryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\SaleHistoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SalesSummaryController;
use App\Http\Controllers\QaStockController;

Route::middleware('guest')->group(function () {
    Route::get('/', [LoginController::class, 'create'])->name('login');

    Route::post('/login', [LoginController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Products
    Route::get('/products', [ProductController::class, 'index'])
        ->name('products.index');

    Route::post('/products', [ProductController::class, 'store'])
        ->name('products.store');

    Route::put('/products/{product}', [ProductController::class, 'update'])
        ->name('products.update');

    Route::delete('/products/{product}', [ProductController::class, 'destroy'])
        ->name('products.destroy');

    // Stock Inventory
    Route::get('/inventory', [InventoryController::class, 'index'])
        ->name('inventory.index');

    Route::get('/inventory/export/excel', [InventoryController::class, 'exportExcel'])
        ->name('inventory.export.excel');

    Route::get('/inventory/export/pdf', [InventoryController::class, 'exportPdf'])
        ->name('inventory.export.pdf');

    // Stock Entries
    Route::get('/stock-entries', [StockEntryController::class, 'index'])
        ->name('stock-entries.index');

    Route::post('/stock-entries', [StockEntryController::class, 'store'])
        ->name('stock-entries.store');

    // Purchase Returns
    Route::view('/purchase-returns', 'pages.purchase-returns.index')
        ->name('purchase-returns.index');

    // QA Stocks
    Route::view('/qa-stocks', 'pages.qa-stocks.index')
        ->name('qa-stocks.index');

    // POS Checkout
    Route::get('/pos', [SalesController::class, 'index'])
        ->name('pos.index');

    Route::post('/sales', [SalesController::class, 'store'])
        ->name('sales.store');

    // Sales History
    Route::get('/sales', [SaleHistoryController::class, 'index'])
        ->name('sales.index');

    // Sales Summary
    Route::view('/sales-summary', 'pages.sales-summary.index')
        ->name('sales-summary.index');

    // Suppliers
    Route::get('/suppliers', [SupplierController::class, 'index'])
        ->name('suppliers.index');

    Route::post('/suppliers', [SupplierController::class, 'store'])
        ->name('suppliers.store');

    Route::put('/suppliers/{supplier}', [SupplierController::class, 'update'])
        ->name('suppliers.update');

    Route::delete('/suppliers/{supplier}', [SupplierController::class, 'destroy'])
        ->name('suppliers.destroy');

    // Categories
    Route::get('/categories', [CategoryController::class, 'index'])
        ->name('categories.index');

    Route::post('/categories', [CategoryController::class, 'store'])
        ->name('categories.store');

    // System Users
    Route::get('/users', [UserController::class, 'index'])
        ->name('users.index');

    Route::post('/users', [UserController::class, 'store'])
        ->name('users.store');

    Route::delete('/users/{user}', [UserController::class, 'destroy'])
        ->name('users.destroy');

    // Customers
    Route::get('/customers', [CustomerController::class, 'index'])
        ->name('customers.index');

    Route::post('/customers', [CustomerController::class, 'store'])
        ->name('customers.store');

    Route::put('/customers/{customer}', [CustomerController::class, 'update'])
        ->name('customers.update');

    Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])
        ->name('customers.destroy');


    Route::get('/sales-summary', [SalesSummaryController::class, 'index'])
        ->name('sales-summary.index');

    Route::get('/sales-summary/pdf', [SalesSummaryController::class, 'pdf'])
        ->name('sales-summary.pdf');

    Route::get('/qa-stocks', [QaStockController::class, 'index'])
        ->name('qa-stocks.index');

    Route::post('/qa-stocks', [QaStockController::class, 'store'])
        ->name('qa-stocks.store');

    // Settings
    Route::view('/settings', 'pages.settings.index')
        ->name('settings.index');

    // Logout
    Route::post('/logout', [LoginController::class, 'destroy'])
        ->name('logout');
});
