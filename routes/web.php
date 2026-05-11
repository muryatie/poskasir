<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');

    // POS
    Route::livewire('/pos', 'pos-index')->name('pos.index');

    // Master Data
    Route::livewire('/categories', 'category-index')->name('categories.index');
    Route::livewire('/suppliers', 'supplier-index')->name('suppliers.index');
    Route::livewire('/products', 'product-index')->name('products.index');
    Route::livewire('/users', 'user-index')->name('users.index');

    // Reports
    Route::livewire('/reports/sales', 'report-sales')->name('reports.sales');
    Route::livewire('/reports/stock', 'report-stock')->name('reports.stock');
});

require __DIR__.'/settings.php';
