<?php

use App\Http\Controllers\AcademicController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\UniversityController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Guest routes (not logged in)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Authenticated routes (logged in)
Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Universities Management
    Route::resource('universities', UniversityController::class);
    Route::get('universities/{university}/quick-view', [UniversityController::class, 'quickView'])->name('universities.quick-view');
    Route::post('universities/{id}/restore', [UniversityController::class, 'restore'])->name('universities.restore');
    
    // Academics Management
    Route::resource('academics', AcademicController::class);
    Route::get('academics/{academic}/quick-view', [AcademicController::class, 'quickView'])->name('academics.quick-view');
    Route::post('academics/{id}/restore', [AcademicController::class, 'restore'])->name('academics.restore');
    Route::post('academics/{academic}/emails/{email}/verify', [AcademicController::class, 'verifyEmail'])->name('academics.emails.verify');
    Route::get('academics-duplicates', [AcademicController::class, 'findDuplicates'])->name('academics.duplicates');
    
    // Settings Management (Super Admin Only)
    Route::prefix('settings')->name('settings.')->middleware('super_admin')->group(function () {
        Route::get('/', [SettingsController::class, 'index'])->name('index');
        Route::get('/dropdown-data', [SettingsController::class, 'dropdownData'])->name('dropdown-data');
        
        // User Management
        Route::resource('users', UserController::class)->except(['show']);
        
        // Option management routes
        Route::get('options/{type}', [SettingsController::class, 'listOptions'])->name('options.index');
        Route::get('options/{type}/create', [SettingsController::class, 'createOption'])->name('options.create');
        Route::post('options/{type}', [SettingsController::class, 'storeOption'])->name('options.store');
        Route::get('options/{type}/{id}/edit', [SettingsController::class, 'editOption'])->name('options.edit');
        Route::put('options/{type}/{id}', [SettingsController::class, 'updateOption'])->name('options.update');
        Route::delete('options/{type}/{id}', [SettingsController::class, 'destroyOption'])->name('options.destroy');
        Route::post('options/{type}/{id}/restore', [SettingsController::class, 'restoreOption'])->name('options.restore');
        
        // Database Backup routes
        Route::get('/database-backup', [SettingsController::class, 'showBackupPage'])->name('database-backup');
        Route::post('/database-backup/create', [SettingsController::class, 'createBackup'])->name('database-backup.create');
        Route::get('/database-backup/download/{filename}', [SettingsController::class, 'downloadBackup'])->name('database-backup.download');
        Route::delete('/database-backup/{filename}', [SettingsController::class, 'deleteBackup'])->name('database-backup.delete');
    });
    
    // UI Examples (Admin and Super Admin only)
    Route::middleware('admin')->get('/settings/ui-examples', function () {
        return view('examples.ui-components');
    })->name('settings.ui-examples');
});

// API Routes (for AJAX)
Route::middleware('auth')->prefix('api')->group(function () {
    Route::get('universities/search', [UniversityController::class, 'search'])->name('api.universities.search');
});
