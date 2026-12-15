<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\PublicSite\LandingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('landing');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/dashboard', fn () => redirect()->route('landing'))->name('customer.dashboard');
    Route::get('/invitations/create', fn () => redirect()->route('landing'))->name('customer.invitations.create');
    Route::get('/orders', fn () => redirect()->route('landing'))->name('customer.orders.index');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn () => redirect()->route('landing'))->name('dashboard');
    Route::get('/payments', fn () => redirect()->route('landing'))->name('payments.index');
    Route::get('/packages', fn () => redirect()->route('landing'))->name('packages.index');
    Route::get('/promos', fn () => redirect()->route('landing'))->name('promos.index');
    Route::get('/event-types', fn () => redirect()->route('landing'))->name('event-types.index');
    Route::get('/themes', fn () => redirect()->route('landing'))->name('themes.index');
    Route::get('/music-tracks', fn () => redirect()->route('landing'))->name('music-tracks.index');
    Route::get('/qris', fn () => redirect()->route('landing'))->name('qris.edit');
    Route::get('/settings', fn () => redirect()->route('landing'))->name('settings.edit');
});
