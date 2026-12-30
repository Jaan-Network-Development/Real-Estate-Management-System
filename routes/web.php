<?php

use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\CalendarController;
use App\Http\Controllers\Admin\CategoryAmenityController;
use App\Http\Controllers\Admin\ClientRequirementController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacebookPostController;
use App\Http\Controllers\Admin\FinanceController;
use App\Http\Controllers\Admin\InquiryController;
use App\Http\Controllers\Admin\LocationController;
use App\Http\Controllers\Admin\MonthEndReportController;
use App\Http\Controllers\Admin\PropertyController;
use App\Http\Controllers\Admin\PropertyImageController;
use App\Http\Controllers\Admin\PropertyImportController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\RolePermissionController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\StaffProfileController;
use App\Http\Controllers\Admin\TaskController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Platform\AgencyController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicInquiryController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('admin.dashboard');
});

Route::redirect('/dashboard', '/admin/dashboard')->name('dashboard');

Route::middleware('signed')->group(function () {
    Route::get('/enquire/{agency}', [PublicInquiryController::class, 'create'])->middleware('throttle:60,1')->name('enquiry.create');
    Route::post('/enquire/{agency}', [PublicInquiryController::class, 'store'])->middleware('throttle:5,1')->name('enquiry.store');
});

Route::middleware(['auth', 'throttle:app'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::delete('/profile/sessions', [ProfileController::class, 'destroyOtherSessions'])->middleware('throttle:6,1')->name('profile.sessions.destroy');
});

Route::middleware(['auth', 'throttle:app', 'role:super_admin'])->prefix('platform')->name('platform.')->group(function () {
    Route::resource('agencies', AgencyController::class)->only(['index', 'create', 'store', 'edit', 'update']);
    Route::post('/agencies/{agency}/reset-mfa/{member}', [AgencyController::class, 'resetMfa'])->name('agencies.reset-mfa');
    Route::get('/audit', [AgencyController::class, 'audit'])->name('audit');
});

Route::middleware(['auth', 'throttle:app', 'agency'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('permission:dashboard.view')->name('dashboard');
    Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::post('/tasks/{task}/complete', [TaskController::class, 'complete'])->name('tasks.complete');
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');
    Route::get('/staff/{user}', [StaffProfileController::class, 'show'])->name('staff.show');
    Route::get('/staff/{user}/photo', [StaffProfileController::class, 'photo'])->name('staff.photo');
    Route::post('/staff/{user}/photo', [StaffProfileController::class, 'storePhoto'])->middleware('throttle:10,1')->name('staff.photo.store');
    Route::post('/staff/{user}/leaves', [StaffProfileController::class, 'storeLeave'])->name('staff.leaves.store');
    Route::delete('/leaves/{leave}', [StaffProfileController::class, 'destroyLeave'])->name('leaves.destroy');

    Route::middleware('permission:reports.view')->group(function () {
        Route::get('/reports/month-end', [MonthEndReportController::class, 'index'])->name('month-end.index');
        Route::post('/reports/month-end', [MonthEndReportController::class, 'comment'])->name('month-end.comment');
    });

    Route::middleware('permission:customers.manage')->group(function () {
        Route::put('/customers/{customer}/requirements', [ClientRequirementController::class, 'update'])->name('customers.requirements');
        Route::post('/customers/{customer}/notes', [ClientRequirementController::class, 'storeNote'])->name('customers.notes');
        Route::post('/customers/{customer}/calls', [ClientRequirementController::class, 'storeCall'])->name('customers.calls');
    });

    Route::get('/reports', [ReportController::class, 'index'])->middleware('permission:reports.view')->name('reports.index');
    Route::get('/calendar', [CalendarController::class, 'index'])->middleware('permission:calendar.view')->name('calendar.index');

    Route::middleware('permission:properties.manage')->group(function () {
        Route::get('/properties/import', [PropertyImportController::class, 'create'])->name('properties.import');
        Route::post('/properties/import', [PropertyImportController::class, 'store'])->middleware('throttle:5,1')->name('properties.import.store');
    });
    Route::get('/properties/{property}/photos/{image}', [PropertyImageController::class, 'show'])->scopeBindings()->middleware('permission:properties.view')->name('properties.photos.show');
    Route::middleware('permission:properties.manage')->scopeBindings()->group(function () {
        Route::post('/properties/{property}/photos', [PropertyImageController::class, 'store'])->middleware('throttle:20,1')->name('properties.photos.store');
        Route::delete('/properties/{property}/photos/{image}', [PropertyImageController::class, 'destroy'])->name('properties.photos.destroy');
    });
    Route::resource('properties', PropertyController::class)
        ->middlewareFor(['index', 'show'], 'permission:properties.view')
        ->middlewareFor(['create', 'store', 'edit', 'update', 'destroy'], 'permission:properties.manage');

    Route::middleware('permission:bookings.manage')->group(function () {
        Route::post('/bookings/{booking}/confirm', [BookingController::class, 'confirm'])->name('bookings.confirm');
        Route::post('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
        Route::post('/bookings/{booking}/complete', [BookingController::class, 'complete'])->name('bookings.complete');
        Route::post('/bookings/{booking}/reschedule', [BookingController::class, 'reschedule'])->name('bookings.reschedule');
    });
    Route::resource('bookings', BookingController::class)->except(['show'])
        ->middlewareFor(['index'], 'permission:bookings.view')
        ->middlewareFor(['create', 'store', 'edit', 'update', 'destroy'], 'permission:bookings.manage');

    Route::middleware('permission:facebook.manage')->group(function () {
        Route::get('/facebook', [FacebookPostController::class, 'index'])->name('facebook.index');
        Route::post('/facebook', [FacebookPostController::class, 'store'])->name('facebook.store');
        Route::post('/facebook/{facebookPost}/publish', [FacebookPostController::class, 'publish'])->name('facebook.publish');
        Route::delete('/facebook/{facebookPost}', [FacebookPostController::class, 'destroy'])->name('facebook.destroy');
        Route::post('/facebook/account/toggle', [FacebookPostController::class, 'toggleAccount'])->name('facebook.account.toggle');
    });

    Route::middleware('permission:categories.manage')->group(function () {
        Route::get('/categories-amenities', [CategoryAmenityController::class, 'index'])->name('categories-amenities.index');
        Route::post('/categories', [CategoryAmenityController::class, 'storeCategory'])->name('categories.store');
        Route::delete('/categories/{category}', [CategoryAmenityController::class, 'destroyCategory'])->name('categories.destroy');
        Route::post('/amenities', [CategoryAmenityController::class, 'storeAmenity'])->name('amenities.store');
        Route::delete('/amenities/{amenity}', [CategoryAmenityController::class, 'destroyAmenity'])->name('amenities.destroy');
    });

    Route::resource('locations', LocationController::class)->except(['show'])->middleware('permission:locations.manage');
    Route::resource('customers', CustomerController::class)->except(['show'])->middleware('permission:customers.manage');

    Route::middleware('permission:inquiries.manage')->group(function () {
        Route::get('/inquiries', [InquiryController::class, 'index'])->name('inquiries.index');
        Route::post('/inquiries', [InquiryController::class, 'store'])->name('inquiries.store');
        Route::post('/inquiries/{inquiry}/status', [InquiryController::class, 'updateStatus'])->name('inquiries.status');
    });

    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
        Route::post('/users/{user}/reset-mfa', [UserController::class, 'resetMfa'])->name('users.reset-mfa');
        Route::get('/roles', [RolePermissionController::class, 'index'])->name('roles.index');
        Route::post('/roles', [RolePermissionController::class, 'update'])->name('roles.update');
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
        Route::get('/audit', [AuditLogController::class, 'index'])->name('audit.index');
        Route::get('/finance', [FinanceController::class, 'index'])->name('finance.index');
        Route::post('/finance', [FinanceController::class, 'store'])->name('finance.store');
        Route::post('/finance/{entry}/reverse', [FinanceController::class, 'reverse'])->name('finance.reverse');
    });
});

require __DIR__.'/auth.php';
