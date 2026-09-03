<?php

use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\CalendarController;
use App\Http\Controllers\Admin\CategoryAmenityController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacebookPostController;
use App\Http\Controllers\Admin\InquiryController;
use App\Http\Controllers\Admin\LocationController;
use App\Http\Controllers\Admin\PropertyController;
use App\Http\Controllers\Admin\PropertyImportController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\RolePermissionController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('admin.dashboard');
});

Route::redirect('/dashboard', '/admin/dashboard')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

    Route::get('/properties/import', [PropertyImportController::class, 'create'])->name('properties.import');
    Route::post('/properties/import', [PropertyImportController::class, 'store'])->name('properties.import.store');
    Route::resource('properties', PropertyController::class);

    Route::post('/bookings/{booking}/confirm', [BookingController::class, 'confirm'])->name('bookings.confirm');
    Route::post('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
    Route::post('/bookings/{booking}/complete', [BookingController::class, 'complete'])->name('bookings.complete');
    Route::post('/bookings/{booking}/reschedule', [BookingController::class, 'reschedule'])->name('bookings.reschedule');
    Route::resource('bookings', BookingController::class)->except(['show']);

    Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar.index');

    Route::get('/facebook', [FacebookPostController::class, 'index'])->name('facebook.index');
    Route::post('/facebook', [FacebookPostController::class, 'store'])->name('facebook.store');
    Route::post('/facebook/{facebookPost}/publish', [FacebookPostController::class, 'publish'])->name('facebook.publish');
    Route::delete('/facebook/{facebookPost}', [FacebookPostController::class, 'destroy'])->name('facebook.destroy');
    Route::post('/facebook/account/toggle', [FacebookPostController::class, 'toggleAccount'])->name('facebook.account.toggle');

    Route::get('/categories-amenities', [CategoryAmenityController::class, 'index'])->name('categories-amenities.index');
    Route::post('/categories', [CategoryAmenityController::class, 'storeCategory'])->name('categories.store');
    Route::delete('/categories/{category}', [CategoryAmenityController::class, 'destroyCategory'])->name('categories.destroy');
    Route::post('/amenities', [CategoryAmenityController::class, 'storeAmenity'])->name('amenities.store');
    Route::delete('/amenities/{amenity}', [CategoryAmenityController::class, 'destroyAmenity'])->name('amenities.destroy');

    Route::resource('locations', LocationController::class)->except(['show']);
    Route::resource('customers', CustomerController::class)->except(['show']);

    Route::get('/inquiries', [InquiryController::class, 'index'])->name('inquiries.index');
    Route::post('/inquiries/{inquiry}/status', [InquiryController::class, 'updateStatus'])->name('inquiries.status');

    Route::middleware('admin')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
        Route::get('/roles', [RolePermissionController::class, 'index'])->name('roles.index');
        Route::post('/roles', [RolePermissionController::class, 'update'])->name('roles.update');
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
    });
});

require __DIR__.'/auth.php';
