<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BillingSessionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PcCategoryController;
use App\Http\Controllers\PcController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.authenticate');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');

    Route::get('/sessions', [BillingSessionController::class, 'index'])->name('sessions.index');
    Route::get('/sessions/create', [BillingSessionController::class, 'create'])->name('sessions.create');
    Route::get('/sessions/report', [BillingSessionController::class, 'report'])->name('sessions.report');
    Route::post('/sessions', [BillingSessionController::class, 'store'])->name('sessions.store');
    Route::get('/sessions/{session}', [BillingSessionController::class, 'show'])->name('sessions.show');
    Route::post('/sessions/{session}/orders', [BillingSessionController::class, 'storeOrder'])->name('sessions.orders.store');
    Route::delete('/sessions/{session}/orders/{order}', [BillingSessionController::class, 'destroyOrder'])->name('sessions.orders.destroy');
    Route::put('/sessions/{session}/checkout', [BillingSessionController::class, 'checkout'])->name('sessions.checkout');

    Route::middleware('admin')->group(function () {
        Route::resource('pc-categories', PcCategoryController::class)->except(['show']);
        Route::resource('pcs', PcController::class)->except(['show']);
        Route::resource('menus', MenuController::class)->except(['show']);
    });
});
