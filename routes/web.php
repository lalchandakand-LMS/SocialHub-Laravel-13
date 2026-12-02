<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Enums\UserRole;
Route::get('/', fn () => view('welcome'))->name('home');
Route::middleware('guest')->group(function () {
    Route::view('/login','auth.login')->name('login');
    Route::post('/login',[AuthenticatedSessionController::class,'store'])->name('login.store');
    Route::view('/register','auth.register')->name('register');
    Route::post('/register',[RegisteredUserController::class,'store'])->name('register.store');
});
Route::middleware('auth')->group(function () {
    Route::post('/logout',[AuthenticatedSessionController::class,'destroy'])->name('logout');
    Route::get('/dashboard',DashboardController::class)->name('dashboard');
    Route::get('/orders',[OrderController::class,'index'])->name('orders.index');
    Route::post('/orders',[OrderController::class,'store'])->name('orders.store');
});
Route::middleware(['auth','role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::view('/dashboard','admin.dashboard')->name('dashboard');
});
Route::middleware(['auth','role:reseller'])->prefix('reseller')->name('reseller.')->group(function () {
    Route::view('/dashboard','reseller.dashboard')->name('dashboard');
});
