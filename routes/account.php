<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LocaleController;
use Illuminate\Support\Facades\Route;

// Signing in, the account and the admin's list of people. Loaded by web.php.
Route::get('/lang/{locale}', LocaleController::class)->name('locale');

Route::middleware('guest')->controller(AuthController::class)->group(function () {
    Route::get('/login', 'login')->name('login');
    Route::post('/login', 'authenticate')->middleware('throttle:6,1');
    Route::get('/register', 'register')->name('register');
    Route::post('/register', 'store')->middleware('throttle:6,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::controller(AccountController::class)->group(function () {
        Route::get('/account', 'edit')->name('account.edit');
        Route::put('/account', 'update')->name('account.update');
        Route::put('/account/password', 'password')->name('account.password');
        Route::delete('/account', 'destroy')->name('account.destroy');
    });

    Route::middleware('admin')->prefix('admin')->name('admin.')->controller(AdminController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::patch('/users/{user}/suspend', 'suspend')->name('users.suspend');
        Route::patch('/users/{user}/password', 'password')->name('users.password');
    });
});
