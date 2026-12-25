<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CourierController;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('courier.dashboard');
    }
    return view('auth.login');
});

Auth::routes();

// კურიერი
Route::middleware(['auth'])->prefix('courier')->group(function () {
    Route::get('/dashboard', [CourierController::class, 'index'])->name('courier.dashboard');
    Route::get('/pdf/{id}', [CourierController::class, 'downloadPDF'])->name('courier.pdf');
    Route::post('/order/{id}/report', [CourierController::class, 'uploadReport'])->name('courier.report');
    Route::post('/upload/{orderId}', [CourierController::class, 'uploadReport'])->name('courier.upload');
});

// ადმინი
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::post('/restaurant/store', [AdminController::class, 'storeRestaurant'])->name('admin.restaurant.store');
});