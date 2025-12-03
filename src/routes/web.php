<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\MainpageController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MainpageController::class,'index'])->name('mainpage.index');
Route::get('/dashboard', [MainpageController::class, 'dashboard'])->name('mainpage.dashboard');
Route::post('/dashboard/checkout',[MainpageController::class, 'checkout'])->name('mainpage.checkout');
Route::get('/completed/{order}', [MainpageController::class, 'completed'])->name('mainpage.completed');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // PRODUK
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('product.create');
    Route::post('product/store', [ProductController::class, 'store'])->name('product.store');
    Route::get('/product/{product}/edit', [ProductController::class, 'edit'])->name('product.edit');
    Route::put('/product/{product}/update', [ProductController::class, 'update'])->name('product.update');
    Route::delete('product/{product}/delete', [ProductController::class, 'delete'])->name('product.delete');
    
    // KATEGORI
    Route::get('/category', [CategoryController::class, 'index'])->name('category.index');
    Route::get('/category/create',[CategoryController::class, 'create'])->name('category.create');
    Route::post('category/store', [CategoryController::class, 'store'])->name('category.store');
    Route::get('/category/{category}/edit', [CategoryController::class, 'edit'])->name('category.edit');
    Route::put('/category/{category}/update', [CategoryController::class, 'update'])->name('category.update');
    Route::delete('category/{category}/delete', [CategoryController::class, 'delete'])->name('category.delete');
    
    // ORDER
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('order/{order}/show',[OrderController::class, 'show'])->name('order.show');
    Route::get('order/{order}/edit',[OrderController::class, 'edit'])->name('order.edit');
    Route::put('order/{order}/update',[OrderController::class, 'update'])->name('order.update');

    // INVOICE
    Route::get('/invoice', [InvoiceController::class, 'index'])->name('invoices.index');
    Route::get('/invoice/{order}/create', [InvoiceController::class, 'create'])->name('invoice.create');
    Route::post('/invoice/{order}/store', [InvoiceController::class, 'store'])->name('invoice.store');
    Route::get('/invoices/export/excel', [InvoiceController::class, 'exportExcel'])->name('invoices.export.excel');
    Route::get('/invoices/export/pdf', [InvoiceController::class, 'exportPdf'])->name('invoices.export.pdf');

});

require __DIR__.'/auth.php';
