<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\VendorController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Products
Route::get('/products' , [ProductController::class , 'index'])->name('products.index');

Route::get('/products/{product}' , [ProductController::class , 'show'])->name('products.show');

Route::middleware('auth:sanctum')->group(function () {
    // Route::get('/products/create' , [ProductController::class , 'create'])
    //     ->name('products.create')
    //     ->can('create' , 'product');

    Route::post('/products' , [ProductController::class , 'store'])
        ->name('products.store')
        ->can('create' , 'product');

    // Route::get('/products/{product}/edit' , [ProductController::class , 'edit'])
    //     ->name('products.edit')
    //     ->can('update' , 'product');

    Route::patch('/products/{product}' , [ProductController::class , 'update'])
        ->name('products.update')
        ->can('update' , 'product');

    Route::delete('/products/{product}' , [ProductController::class , 'destroy'])
        ->name('products.destroy')
        ->can('delete' , 'product');
});

// Vendors
Route::get('/vendors' , [VendorController::class , 'index'])->name('vendors.index');

Route::get('/vendors/{vendor}' , [VendorController::class , 'show'])->name('vendors.show');

Route::middleware('auth:sanctum')->group(function () {
    // Route::get('/vendors/create' , [VendorController::class , 'create'])->name('vendors.create');

    Route::post('/vendors' , [VendorController::class , 'store'])
        ->name('vendors.store')
        ->can('create' , 'vendor');

    // Route::get('/vendors/{vendor}/edit' , [VendorController::class , 'edit'])
    //     ->name('vendors.edit')
    //     ->can('update' , 'vendor');

    Route::patch('/vendors/{vendor}' , [VendorController::class , 'update'])
        ->name('vendors.update')
        ->can('update' , 'vendor');

    Route::delete('/vendors/{vendor}' , [VendorController::class , 'destroy'])
        ->name('vendors.destroy')
        ->can('delete' , 'vendor');
});