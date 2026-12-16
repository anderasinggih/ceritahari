<?php

use App\Http\Controllers\Admin\ChatController as AdminChatController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EventTypeController as AdminEventTypeController;
use App\Http\Controllers\Admin\InvitationController as AdminInvitationController;
use App\Http\Controllers\Admin\MusicTrackController as AdminMusicTrackController;
use App\Http\Controllers\Admin\PackageController as AdminPackageController;
use App\Http\Controllers\Admin\PaymentVerificationController as AdminPaymentVerificationController;
use App\Http\Controllers\Admin\PromoController as AdminPromoController;
use App\Http\Controllers\Admin\QrisSettingController as AdminQrisSettingController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\ThemeController as AdminThemeController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Customer\ChatController as CustomerChatController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;
use App\Http\Controllers\Customer\GuestStudioController;
use App\Http\Controllers\Customer\InvitationController;
use App\Http\Controllers\Customer\InvitationItemController;
use App\Http\Controllers\Customer\OrderController;
use App\Http\Controllers\PublicSite\InvitationPublicController;
use App\Http\Controllers\PublicSite\LandingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/demo/{theme:slug}', [InvitationPublicController::class, 'demo'])->name('public.theme.demo');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::get('/preview/{invitation}', [InvitationPublicController::class, 'preview'])
    ->middleware('auth')
    ->name('customer.invitations.preview');

Route::middleware(['auth', 'role:customer,admin'])->group(function () {
    Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('customer.dashboard');

    Route::get('/invitations/create', [InvitationController::class, 'create'])->name('customer.invitations.create');
    Route::post('/invitations', [InvitationController::class, 'store'])->name('customer.invitations.store');
    Route::get('/invitations/{invitation}/edit', [InvitationController::class, 'edit'])->name('customer.invitations.edit');
    Route::put('/invitations/{invitation}', [InvitationController::class, 'update'])->name('customer.invitations.update');
    Route::put('/invitations/{invitation}/inline-save', [InvitationController::class, 'saveInline'])->name('customer.invitations.inline-save');
    Route::put('/invitations/{invitation}/sections', [InvitationController::class, 'updateSections'])->name('customer.invitations.sections.update');
    Route::delete('/invitations/{invitation}', [InvitationController::class, 'destroy'])->name('customer.invitations.destroy');

    Route::post('/invitations/{invitation}/events', [InvitationItemController::class, 'storeEvent'])->name('customer.invitations.events.store');
    Route::delete('/invitations/{invitation}/events/{event}', [InvitationItemController::class, 'destroyEvent'])->name('customer.invitations.events.destroy');
    Route::post('/invitations/{invitation}/galleries', [InvitationItemController::class, 'storeGallery'])->name('customer.invitations.galleries.store');
    Route::delete('/invitations/{invitation}/galleries/{gallery}', [InvitationItemController::class, 'destroyGallery'])->name('customer.invitations.galleries.destroy');
    Route::post('/invitations/{invitation}/gifts', [InvitationItemController::class, 'storeGift'])->name('customer.invitations.gifts.store');
    Route::delete('/invitations/{invitation}/gifts/{gift}', [InvitationItemController::class, 'destroyGift'])->name('customer.invitations.gifts.destroy');

    Route::get('/invitations/{invitation}/guests', [GuestStudioController::class, 'index'])->name('customer.guests.index');
    Route::get('/invitations/{invitation}/guests/export', [GuestStudioController::class, 'exportCsv'])->name('customer.guests.export');
    Route::post('/invitations/{invitation}/guests', [GuestStudioController::class, 'storeGuest'])->name('customer.guests.store');
    Route::delete('/invitations/{invitation}/guests/{guest}', [GuestStudioController::class, 'destroyGuest'])->name('customer.guests.destroy');
    Route::post('/invitations/{invitation}/guests/checkin', [GuestStudioController::class, 'checkIn'])->name('customer.guests.checkin');
    Route::patch('/invitations/{invitation}/wishes/{wish}/toggle', [GuestStudioController::class, 'toggleWish'])->name('customer.wishes.toggle');
    Route::delete('/invitations/{invitation}/wishes/{wish}', [GuestStudioController::class, 'destroyWish'])->name('customer.wishes.destroy');

    Route::get('/orders', [OrderController::class, 'index'])->name('customer.orders.index');
    Route::get('/orders/create/{invitation}', [OrderController::class, 'create'])->name('customer.orders.create');
    Route::post('/orders/preview-promo', [OrderController::class, 'previewPromo'])->name('customer.orders.preview-promo');
    Route::post('/orders/create/{invitation}', [OrderController::class, 'store'])->name('customer.orders.store');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('customer.orders.show');
    Route::post('/orders/{order}/proof', [OrderController::class, 'uploadProof'])->name('customer.orders.upload-proof');

    Route::get('/chat', [CustomerChatController::class, 'index'])->name('customer.chat.index');
    Route::get('/chat/messages', [CustomerChatController::class, 'messages'])->name('customer.chat.messages');
    Route::post('/chat/messages', [CustomerChatController::class, 'store'])->name('customer.chat.store');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::patch('/users/{user}/toggle-active', [AdminUserController::class, 'toggleActive'])->name('users.toggle-active');

    Route::get('/invitations', [AdminInvitationController::class, 'index'])->name('invitations.index');
    Route::patch('/invitations/{invitation}/status', [AdminInvitationController::class, 'updateStatus'])->name('invitations.status');

    Route::get('/chat', [AdminChatController::class, 'index'])->name('chat.index');
    Route::get('/chat/{conversation}/messages', [AdminChatController::class, 'messages'])->name('chat.messages');
    Route::post('/chat/{conversation}/messages', [AdminChatController::class, 'store'])->name('chat.store');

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
    Route::get('/themes/create', [AdminThemeController::class, 'create'])->name('themes.create');
    Route::post('/themes', [AdminThemeController::class, 'store'])->name('themes.store');
    Route::get('/themes/{theme}/edit', [AdminThemeController::class, 'edit'])->name('themes.edit');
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

Route::post('/{slug}/rsvp', [InvitationPublicController::class, 'submitRsvp'])
    ->middleware('throttle:20,1')
    ->name('public.invitation.rsvp');
Route::post('/{slug}/wishes', [InvitationPublicController::class, 'submitWish'])
    ->middleware('throttle:20,1')
    ->name('public.invitation.wishes');
Route::post('/{slug}/wishes/{wish}/react', [InvitationPublicController::class, 'reactWish'])
    ->middleware('throttle:60,1')
    ->name('public.invitation.wishes.react');
Route::get('/{slug}', [InvitationPublicController::class, 'show'])->name('public.invitation');
