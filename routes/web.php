<?php

use App\Http\Controllers\ProductController;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

// Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';

Route::get('/' , [ProductController::class , 'index'])->name('products.index');
Route::get('/products/{product}' , [ProductController::class , 'show'])->name('products.show');
Route::middleware('auth')->group(function () {
    Route::get('/products/create' , [ProductController::class , 'create'])
        ->name('products.create')
        ->can('create' , Product::class);
    Route::post('/products' , [ProductController::class , 'store'])
        ->name('products.store')
        ->can('create' , Product::class);
    Route::get('/products/{product}/edit' , [ProductController::class , 'edit'])
        ->name('products.edit')
        ->can('edit' , Product::class);
    Route::patch('/products/{product}' , [ProductController::class , 'update'])
        ->name('products.update')
        ->can('edit' , Product::class);
    Route::delete('/products/{product}' , [ProductController::class , 'destroy'])
        ->name('products.destroy')
        ->can('delete' , Product::class);
});