<?php

use App\Http\Controllers\BrandsController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\Product_imagesController;
use App\Http\Controllers\Product_SizesController;
use App\Http\Controllers\Product_VariantsController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('size', Product_SizesController::class); 
    Route::resource('images', Product_imagesController::class); 
    Route::resource('variant', Product_VariantsController::class);
    Route::resource('brands', BrandsController::class);
    Route::resource('categories', CategoriesController::class);
    Route::resource('products', ProductsController::class);
    
});

require __DIR__.'/auth.php';
