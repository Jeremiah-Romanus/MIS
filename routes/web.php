<?php

use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\BrandingSettingController;
use App\Http\Controllers\Dashboard\DistributionController;
use App\Http\Controllers\Dashboard\InventoryRequestController;
use App\Http\Controllers\Dashboard\MedicineController;
use App\Http\Controllers\Dashboard\NotificationController;
use App\Http\Controllers\Dashboard\ProfileController;
use App\Http\Controllers\Dashboard\ReportController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
require __DIR__.'/auth.php';
Route::view('/home', 'home');
Route::view('/about', 'about')->name('about');

Route::middleware('auth')->prefix('dashboard')->name('dashboard.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('index');
    
    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/dropdown-data', [NotificationController::class, 'dropdownData'])->name('notifications.dropdown-data');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllRead'])->name('notifications.mark-all-read');
    Route::get('/notifications/{notificationId}', [NotificationController::class, 'show'])->name('notifications.show');
    
    // Profile
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::middleware('role:admin,hgadmin,procurement,pharmacist')->group(function () {
        Route::resource('medicines', MedicineController::class)->except(['create', 'show', 'edit']);
        Route::resource('requests', InventoryRequestController::class)->only(['index', 'store'])->parameters([
            'requests' => 'inventoryRequest',
        ]);
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    });

    Route::middleware('role:admin,hgadmin,procurement')->group(function () {
        Route::resource('distributions', DistributionController::class)->only(['index', 'store']);
        Route::patch('/requests/{inventoryRequest}/review', [InventoryRequestController::class, 'review'])->name('requests.review');
        Route::post('/requests/{inventoryRequest}/fulfill', [InventoryRequestController::class, 'fulfill'])->name('requests.fulfill');
    });

    Route::middleware('role:admin,hgadmin')->group(function () {
        Route::get('/settings/branding', [BrandingSettingController::class, 'edit'])->name('settings.branding.edit');
        Route::put('/settings/branding', [BrandingSettingController::class, 'update'])->name('settings.branding.update');
    });
});

Route::get('/e-learning', fn () => redirect()->route('login'))->name('e-learning');
