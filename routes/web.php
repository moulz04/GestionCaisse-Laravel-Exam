<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\POSController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PaymentMethodController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SystemController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return redirect()->route('pos.index');
    })->name('dashboard');

    // POS Routes
    Route::get('/vente', [POSController::class, 'index'])->name('pos.index');
    Route::post('/vente', [POSController::class, 'store'])->name('pos.store');
    Route::get('/vente/search', [POSController::class, 'search'])->name('pos.search');
    Route::get('/vente/receipt/{id}', [POSController::class, 'showReceipt'])->name('pos.receipt');
    Route::get('/vente/fin-de-journee', [POSController::class, 'endOfDay'])->name('pos.end-of-day');

    // Admin Routes (Paramètres)
    Route::middleware(['can:admin'])->prefix('admin')->group(function () {
        Route::resource('products', ProductController::class);
        Route::resource('categories', CategoryController::class);
        Route::resource('users', UserController::class);
        Route::resource('payment-methods', PaymentMethodController::class);
        
        Route::get('/reports/sales', [ReportController::class, 'salesHistory'])->name('reports.sales');
        Route::get('/reports/benefits', [ReportController::class, 'benefits'])->name('reports.benefits');
        
        Route::get('/system', [SystemController::class, 'index'])->name('system.index');
        Route::post('/system/reset-transactions', [SystemController::class, 'resetTransactions'])->name('system.reset-transactions');
        Route::post('/system/reset-products', [SystemController::class, 'resetProducts'])->name('system.reset-products');
        Route::post('/system/reset-all', [SystemController::class, 'resetAll'])->name('system.reset-all');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
