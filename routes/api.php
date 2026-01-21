<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Authentication
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);


// Brands CRUD (protected by auth:sanctum)
Route::middleware('auth:sanctum')->group(function () {


Route::prefix('brands')->name('brands.')->group(function () {

    Route::get('/get', [BrandController::class, 'index'])->name('index');
    Route::post('/store', [BrandController::class, 'store'])->name('store');
    Route::get('/show/{brand}', [BrandController::class, 'show'])->name('show');
    Route::put('/update/{brand}', [BrandController::class, 'update'])->name('update');
    Route::delete('/delete/{brand}', [BrandController::class, 'destroy'])->name('destroy');
    
});

Route::prefix('categories')->name('categories.')->group(function () {

    Route::get('/get', [CategoryController::class, 'index'])->name('index');
    Route::post('/store', [CategoryController::class, 'store'])->name('store');
    Route::get('/show/{category}', [CategoryController::class, 'show'])->name('show');
    Route::put('/update/{category}', [CategoryController::class, 'update'])->name('update');
    Route::delete('/delete/{category}', [CategoryController::class, 'destroy'])->name('destroy');
    
});

Route::prefix('clients')->name('clients.')->group(function () {

    Route::get('/get', [ClientController::class, 'index'])->name('index');
    Route::post('/store', [ClientController::class, 'store'])->name('store');
    Route::get('/show/{client}', [ClientController::class, 'show'])->name('show');
    Route::put('/update/{client}', [ClientController::class, 'update'])->name('update');
    Route::delete('/delete/{client}', [ClientController::class, 'destroy'])->name('destroy');
    
});




});