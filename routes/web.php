<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EventTypeController as AdminEventTypeController;
use App\Http\Controllers\Admin\MusicTrackController as AdminMusicTrackController;
use App\Http\Controllers\Admin\PackageController as AdminPackageController;
use App\Http\Controllers\Admin\PaymentVerificationController as AdminPaymentVerificationController;
use App\Http\Controllers\Admin\PromoController as AdminPromoController;
use App\Http\Controllers\Admin\QrisSettingController as AdminQrisSettingController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\ThemeController as AdminThemeController;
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
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/payments', [AdminPaymentVerificationController::class, 'index'])->name('payments.index');
    Route::get('/payments/proofs/{confirmation}', [AdminPaymentVerificationController::class, 'proof'])->name('payments.proof');
    Route::post('/payments/{order}/approve', [AdminPaymentVerificationController::class, 'approve'])->name('payments.approve');
    Route::post('/payments/{order}/reject', [AdminPaymentVerificationController::class, 'reject'])->name('payments.reject');

    Route::get('/packages', [AdminPackageController::class, 'index'])->name('packages.index');
    Route::post('/packages', [AdminPackageController::class, 'store'])->name('packages.store');
    Route::get('/packages/{package}/edit', [AdminPackageController::class, 'edit'])->name('packages.edit');
    Route::put('/packages/{package}', [AdminPackageController::class, 'update'])->name('packages.update');
    Route::delete('/packages/{package}', [AdminPackageController::class, 'destroy'])->name('packages.destroy');

    Route::get('/promos', [AdminPromoController::class, 'index'])->name('promos.index');
    Route::post('/promos', [AdminPromoController::class, 'store'])->name('promos.store');
    Route::get('/promos/{promo}/edit', [AdminPromoController::class, 'edit'])->name('promos.edit');
    Route::put('/promos/{promo}', [AdminPromoController::class, 'update'])->name('promos.update');
    Route::delete('/promos/{promo}', [AdminPromoController::class, 'destroy'])->name('promos.destroy');

    Route::get('/event-types', [AdminEventTypeController::class, 'index'])->name('event-types.index');
    Route::post('/event-types', [AdminEventTypeController::class, 'store'])->name('event-types.store');
    Route::put('/event-types/{eventType}', [AdminEventTypeController::class, 'update'])->name('event-types.update');
    Route::delete('/event-types/{eventType}', [AdminEventTypeController::class, 'destroy'])->name('event-types.destroy');

    Route::get('/themes', [AdminThemeController::class, 'index'])->name('themes.index');
    Route::post('/themes', [AdminThemeController::class, 'store'])->name('themes.store');
    Route::put('/themes/{theme}', [AdminThemeController::class, 'update'])->name('themes.update');
    Route::delete('/themes/{theme}', [AdminThemeController::class, 'destroy'])->name('themes.destroy');

    Route::get('/music-tracks', [AdminMusicTrackController::class, 'index'])->name('music-tracks.index');
    Route::post('/music-tracks', [AdminMusicTrackController::class, 'store'])->name('music-tracks.store');
    Route::patch('/music-tracks/{musicTrack}/toggle', [AdminMusicTrackController::class, 'toggle'])->name('music-tracks.toggle');
    Route::delete('/music-tracks/{musicTrack}', [AdminMusicTrackController::class, 'destroy'])->name('music-tracks.destroy');

    Route::get('/qris', [AdminQrisSettingController::class, 'edit'])->name('qris.edit');
    Route::put('/qris', [AdminQrisSettingController::class, 'update'])->name('qris.update');
    Route::delete('/qris', [AdminQrisSettingController::class, 'destroy'])->name('qris.destroy');

    Route::get('/settings', [AdminSettingController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [AdminSettingController::class, 'update'])->name('settings.update');
});
