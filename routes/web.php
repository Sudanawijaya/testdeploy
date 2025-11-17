<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\CategoryController;


// Halaman utama (belum login)
Route::get('/', function () {
    return view('home');
})->name('home');

// Auth routes
Auth::routes();

// Halaman yang hanya bisa diakses kalau sudah login
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return redirect()->route('products.index');
    })->name('dashboard');

    Route::resource('products', ProductController::class);
});

Route::resource('categories', CategoryController::class);
