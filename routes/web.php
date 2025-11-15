<?php

use App\Http\Controllers\Product\ProductController;
use Illuminate\Support\Facades\Route;




Route::get('/', [ProductController::class, 'index'])->name('product.index');
Route::post('/product/store', [ProductController::class, 'store'])->name('product.store');
Route::get('/product/edit/{product_id}', [ProductController::class, 'edit'])->name('product.edit');
Route::put('/product/update/{product_id}', [ProductController::class, 'update'])->name('product.update');
Route::delete('/product/delete/{product_id}', [ProductController::class, 'destroy'])->name('product.destroy');
