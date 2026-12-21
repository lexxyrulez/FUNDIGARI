<?php

use App\Http\Controllers\Admin\BookingAdminController;
use App\Http\Controllers\Admin\ServiceAdminController;
use App\Http\Controllers\BookingController;
use App\Http\Middleware\EnsureAdmin;
use Illuminate\Support\Facades\Route;

require __DIR__.'/account.php';

Route::get('/', [BookingController::class, 'create'])->name('home');
Route::post('/book', [BookingController::class, 'store'])->name('bookings.store')->middleware('throttle:5,1');
// The code is the key to a booking, with or without an account.
Route::get('/b/{booking:code}', [BookingController::class, 'show'])->name('bookings.show')->middleware('throttle:60,1');
Route::patch('/b/{booking:code}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel')->middleware('throttle:10,1');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [BookingController::class, 'mine'])->name('dashboard');

    Route::middleware(EnsureAdmin::class)->prefix('admin')->name('admin.')->group(function () {
        Route::get('/bookings', [BookingAdminController::class, 'index'])->name('bookings.index');
        Route::get('/bookings/{booking}', [BookingAdminController::class, 'show'])->name('bookings.show');
        Route::patch('/bookings/{booking}', [BookingAdminController::class, 'update'])->name('bookings.update');
        Route::get('/workshop', [ServiceAdminController::class, 'index'])->name('workshop');
        Route::post('/services', [ServiceAdminController::class, 'store'])->name('services.store');
        Route::put('/services/{service}', [ServiceAdminController::class, 'update'])->name('services.update');
        Route::put('/settings', [ServiceAdminController::class, 'settings'])->name('settings');
    });
});
