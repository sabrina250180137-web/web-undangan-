<?php

use App\Http\Controllers\AdminActivityLogController;
use App\Http\Controllers\AdminCatalogController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminQuotaController;
use App\Http\Controllers\AdminRsvpController;
use App\Http\Controllers\AdminSettingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\GuestPortalController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SalesReportController;
use App\Http\Controllers\TemplateController;
use Illuminate\Support\Facades\Route;

// =====================================
// HALAMAN PUBLIK & KATALOG
// =====================================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/demo/{slug}', [HomeController::class, 'demoTemplate'])->name('templates.demo');

// =====================================
// PORTAL GENERATE TAMU TANPA LOGIN (TOKEN UNIK)
// =====================================
Route::prefix('tamu')->name('guest-portal.')->group(function () {
    Route::get('/{token}', [GuestPortalController::class, 'show'])->name('show');
    Route::post('/{token}/guests', [GuestPortalController::class, 'storeGuest'])->name('guests.store');
    Route::put('/{token}/guests/{guestId}', [GuestPortalController::class, 'updateGuest'])->whereNumber('guestId')->name('guests.update');
    Route::delete('/{token}/guests/{guestId}', [GuestPortalController::class, 'destroyGuest'])->whereNumber('guestId')->name('guests.destroy');
    Route::patch('/{token}/guests/{guestId}/toggle-sent', [GuestPortalController::class, 'toggleSent'])->whereNumber('guestId')->name('guests.toggle-sent');
    Route::get('/{token}/export/xlsx', [GuestPortalController::class, 'exportXlsx'])->name('export.xlsx');
    Route::get('/{token}/export/pdf', [GuestPortalController::class, 'exportPdf'])->name('export.pdf');
});

// =====================================
// AUTENTIKASI & LUPA PASSWORD
// =====================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.process');

    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// =====================================
// ADMIN PANEL
// =====================================
Route::middleware(['auth'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

        // Manajemen User
        Route::get('/customers', [AdminController::class, 'customers'])->name('customers.index');
        Route::get('/customers/create', [AdminController::class, 'createCustomer'])->name('customers.create');
        Route::post('/customers', [AdminController::class, 'storeCustomer'])->name('customers.store');
        Route::get('/customers/{id}', [AdminController::class, 'showCustomer'])->whereNumber('id')->name('customers.show');
        Route::get('/customers/{id}/edit', [AdminController::class, 'editCustomer'])->whereNumber('id')->name('customers.edit');
        Route::put('/customers/{id}', [AdminController::class, 'updateCustomer'])->whereNumber('id')->name('customers.update');
        Route::patch('/customers/{id}/toggle-active', [AdminController::class, 'toggleCustomerActive'])->whereNumber('id')->name('customers.toggle-active');
        Route::put('/customers/{id}/reset-password', [AdminController::class, 'resetCustomerPassword'])->whereNumber('id')->name('customers.reset-password');
        Route::delete('/customers/{id}', [AdminController::class, 'deleteCustomer'])->whereNumber('id')->name('customers.destroy');

        // Manajemen Kuota
        Route::get('/quotas', [AdminQuotaController::class, 'index'])->name('quotas.index');
        Route::put('/quotas/{id}', [AdminQuotaController::class, 'update'])->whereNumber('id')->name('quotas.update');

        // Semua Undangan + Buat atas nama Customer + Token Tamu + Perpanjang
        Route::get('/invitations', [AdminController::class, 'invitations'])->name('invitations.index');
        Route::get('/invitations/create', [AdminController::class, 'createInvitation'])->name('invitations.create');
        Route::post('/invitations', [AdminController::class, 'storeInvitation'])->name('invitations.store');
        Route::get('/invitations/{id}', [AdminController::class, 'showInvitation'])->whereNumber('id')->name('invitations.detail');
        Route::patch('/invitations/{id}/status', [AdminController::class, 'updateInvitationStatus'])->whereNumber('id')->name('invitations.status');
        Route::patch('/invitations/{id}/renew', [AdminController::class, 'renewInvitation'])->whereNumber('id')->name('invitations.renew');
        Route::patch('/invitations/{id}/token/regenerate', [AdminController::class, 'regenerateGuestToken'])->whereNumber('id')->name('invitations.token.regenerate');
        Route::patch('/invitations/{id}/token/toggle', [AdminController::class, 'toggleGuestToken'])->whereNumber('id')->name('invitations.token.toggle');
        Route::get('/invitations/{id}/export/xlsx', [AdminController::class, 'exportInvitationXlsx'])->whereNumber('id')->name('invitations.export.xlsx');
        Route::get('/invitations/{id}/export/pdf', [AdminController::class, 'exportInvitationPdf'])->whereNumber('id')->name('invitations.export.pdf');
        Route::delete('/invitations/{id}', [AdminController::class, 'deleteInvitation'])->whereNumber('id')->name('invitations.destroy');

        // Manajemen Template
        Route::get('/templates', [TemplateController::class, 'index'])->name('templates.index');
        Route::get('/templates/create', [TemplateController::class, 'create'])->name('templates.create');
        Route::post('/templates', [TemplateController::class, 'store'])->name('templates.store');
        Route::get('/templates/{id}/edit', [TemplateController::class, 'edit'])->whereNumber('id')->name('templates.edit');
        Route::put('/templates/{id}', [TemplateController::class, 'update'])->whereNumber('id')->name('templates.update');
        Route::patch('/templates/{id}/toggle', [TemplateController::class, 'toggleStatus'])->whereNumber('id')->name('templates.toggle');
        Route::delete('/templates/{id}', [TemplateController::class, 'destroy'])->whereNumber('id')->name('templates.destroy');

        // Manajemen Katalog
        Route::get('/catalogs', [AdminCatalogController::class, 'index'])->name('catalogs.index');
        Route::get('/catalogs/create', [AdminCatalogController::class, 'create'])->name('catalogs.create');
        Route::post('/catalogs', [AdminCatalogController::class, 'store'])->name('catalogs.store');
        Route::get('/catalogs/{id}/edit', [AdminCatalogController::class, 'edit'])->whereNumber('id')->name('catalogs.edit');
        Route::put('/catalogs/{id}', [AdminCatalogController::class, 'update'])->whereNumber('id')->name('catalogs.update');
        Route::patch('/catalogs/{id}/toggle', [AdminCatalogController::class, 'toggle'])->whereNumber('id')->name('catalogs.toggle');
        Route::delete('/catalogs/{id}', [AdminCatalogController::class, 'destroy'])->whereNumber('id')->name('catalogs.destroy');

        // Kelola RSVP
        Route::get('/rsvps', [AdminRsvpController::class, 'index'])->name('rsvps.index');
        Route::get('/rsvps/{id}', [AdminRsvpController::class, 'show'])->whereNumber('id')->name('rsvps.show');
        Route::delete('/rsvps/{id}', [AdminRsvpController::class, 'destroy'])->whereNumber('id')->name('rsvps.destroy');

        // Pengaturan Sistem
        Route::get('/settings', [AdminSettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [AdminSettingController::class, 'update'])->name('settings.update');

        // Log Aktivitas
        Route::get('/activities', [AdminActivityLogController::class, 'index'])->name('activities.index');

        // Laporan Penjualan
        Route::get('/sales', [SalesReportController::class, 'index'])->name('sales.index');
        Route::get('/sales/create', [SalesReportController::class, 'create'])->name('sales.create');
        Route::post('/sales', [SalesReportController::class, 'store'])->name('sales.store');
        Route::delete('/sales/{id}', [SalesReportController::class, 'destroy'])->whereNumber('id')->name('sales.destroy');
    });

// =====================================
// CUSTOMER PANEL
// =====================================
Route::middleware(['auth'])
    ->prefix('customer')
    ->name('customer.')
    ->group(function () {
        Route::get('/dashboard', [CustomerController::class, 'dashboard'])->name('dashboard');

        Route::get('/profil', [CustomerController::class, 'profile'])->name('profile');
        Route::put('/profil/update', [CustomerController::class, 'updateProfile'])->name('profile.update');

        Route::get('/templates', [CustomerController::class, 'templates'])->name('templates');
        Route::get('/templates/{template}', [CustomerController::class, 'previewTemplate'])->whereNumber('template')->name('templates.preview');
        Route::get('/templates/{template}/use', [CustomerController::class, 'createInvitation'])->whereNumber('template')->name('invitations.create');
        Route::post('/templates/{template}/use', [CustomerController::class, 'storeInvitation'])->whereNumber('template')->name('invitations.store');

        Route::get('/invitations', [CustomerController::class, 'myInvitations'])->name('invitations.index');
        Route::get('/invitations/{id}', [CustomerController::class, 'detailMyInvitation'])->whereNumber('id')->name('invitations.detail');
        Route::get('/invitations/{id}/edit', [CustomerController::class, 'editMyInvitation'])->whereNumber('id')->name('invitations.edit');
        Route::put('/invitations/{id}', [CustomerController::class, 'updateMyInvitation'])->whereNumber('id')->name('invitations.update');

        Route::get('/invitations/{id}/gallery', [CustomerController::class, 'gallery'])->whereNumber('id')->name('invitations.gallery');
        Route::post('/invitations/{id}/gallery', [CustomerController::class, 'storeGallery'])->whereNumber('id')->name('invitations.gallery.store');
        Route::delete('/invitations/{id}/gallery/{gallery}', [CustomerController::class, 'deleteGallery'])->whereNumber('id')->whereNumber('gallery')->name('invitations.gallery.destroy');

        Route::get('/invitations/{id}/guests', [CustomerController::class, 'guests'])->whereNumber('id')->name('invitations.guests');
        Route::post('/invitations/{id}/guests', [CustomerController::class, 'storeGuest'])->whereNumber('id')->name('invitations.guests.store');
        Route::post('/invitations/{id}/guests/import', [CustomerController::class, 'importGuests'])->whereNumber('id')->name('invitations.guests.import');
        Route::put('/invitations/{id}/guests/{guest}', [CustomerController::class, 'updateGuest'])->whereNumber('id')->whereNumber('guest')->name('invitations.guests.update');
        Route::patch('/invitations/{id}/guests/{guest}/toggle-sent', [CustomerController::class, 'toggleGuestSent'])->whereNumber('id')->whereNumber('guest')->name('invitations.guests.toggle-sent');
        Route::delete('/invitations/{id}/guests/{guest}', [CustomerController::class, 'deleteGuest'])->whereNumber('id')->whereNumber('guest')->name('invitations.guests.destroy');

        Route::get('/invitations/{id}/rsvp', [CustomerController::class, 'rsvps'])->whereNumber('id')->name('invitations.rsvps');
        Route::patch('/invitations/{id}/wishes/{wish}/toggle', [CustomerController::class, 'toggleWishVisibility'])->whereNumber('id')->whereNumber('wish')->name('invitations.wishes.toggle');
        Route::delete('/invitations/{id}/wishes/{wish}', [CustomerController::class, 'deleteWish'])->whereNumber('id')->whereNumber('wish')->name('invitations.wishes.destroy');
        Route::get('/invitations/{id}/export/xlsx', [CustomerController::class, 'exportXlsx'])->whereNumber('id')->name('invitations.export.xlsx');
        Route::get('/invitations/{id}/export/pdf', [CustomerController::class, 'exportPdf'])->whereNumber('id')->name('invitations.export.pdf');

        Route::get('/invitations/{id}/share', [CustomerController::class, 'share'])->whereNumber('id')->name('invitations.share');
    });

// =====================================
// HALAMAN UNDANGAN PUBLIK (SLUG & PERSONAL GUEST)
// =====================================
Route::post('/undangan/{slug}/rsvp', [HomeController::class, 'storeRsvp'])->name('invitations.rsvp.store');
Route::post('/undangan/{slug}/wish', [HomeController::class, 'storeWish'])->name('invitations.wish.store');
Route::get('/undangan/{slug}/{guestCode?}', [HomeController::class, 'showPublicInvitation'])->name('invitations.show');

// Mendukung akses langsung /{slug} sesuai BRD Section 9
Route::get('/{slug}/{guestCode?}', [HomeController::class, 'showPublicInvitation'])
    ->where('slug', '^(?!admin|customer|login|register|logout|forgot-password|reset-password|demo|tamu|undangan|up|storage|images|build)[A-Za-z0-9\-]+$')
    ->name('invitations.short');
