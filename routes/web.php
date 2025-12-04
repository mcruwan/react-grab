<?php

use App\Http\Controllers\AcademicController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\QsSurveyController;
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
    Route::post('universities/ai-lookup', [UniversityController::class, 'aiLookup'])->name('universities.ai-lookup');
    Route::post('universities/ai-lookup-qs', [UniversityController::class, 'aiLookupQs'])->name('universities.ai-lookup-qs');
    
    // Academics Management
    Route::resource('academics', AcademicController::class);
    Route::get('academics/{academic}/quick-view', [AcademicController::class, 'quickView'])->name('academics.quick-view');
    Route::post('academics/{id}/restore', [AcademicController::class, 'restore'])->name('academics.restore');
    Route::post('academics/{academic}/emails/{email}/verify', [AcademicController::class, 'verifyEmail'])->name('academics.emails.verify');
    Route::get('academics-duplicates', [AcademicController::class, 'findDuplicates'])->name('academics.duplicates');
    Route::post('academics/generate-ai', [AcademicController::class, 'generateWithAi'])->name('academics.generate-ai');
    Route::delete('academics/{academic}/discard-ai', [AcademicController::class, 'discardAiGenerated'])->name('academics.discard-ai');
    
    // QS Surveys Management
    Route::prefix('qs-surveys')->name('qs-surveys.')->group(function () {
        // Survey CRUD
        Route::get('/', [QsSurveyController::class, 'index'])->name('index');
        Route::get('/create', [QsSurveyController::class, 'create'])->name('create');
        Route::post('/', [QsSurveyController::class, 'store'])->name('store');
        Route::get('/{qsSurvey}', [QsSurveyController::class, 'show'])->name('show');
        Route::get('/{qsSurvey}/edit', [QsSurveyController::class, 'edit'])->name('edit');
        Route::put('/{qsSurvey}', [QsSurveyController::class, 'update'])->name('update');
        Route::delete('/{qsSurvey}', [QsSurveyController::class, 'destroy'])->name('destroy');
        
        // Participant Management
        Route::get('/{qsSurvey}/participants', [QsSurveyController::class, 'participants'])->name('participants');
        Route::get('/{qsSurvey}/participants/add', [QsSurveyController::class, 'addParticipantsForm'])->name('participants.add');
        Route::post('/{qsSurvey}/participants', [QsSurveyController::class, 'storeParticipants'])->name('participants.store');
        Route::delete('/{qsSurvey}/participants/{participation}', [QsSurveyController::class, 'removeParticipant'])->name('participants.remove');
        Route::patch('/{qsSurvey}/participants/{participation}/status', [QsSurveyController::class, 'updateParticipantStatus'])->name('participants.status');
        Route::patch('/{qsSurvey}/participants/{participation}', [QsSurveyController::class, 'updateParticipant'])->name('participants.update');
        
        // Academic Survey Wizard
        Route::get('/academic/{academic}/start', [QsSurveyController::class, 'startAcademicSurvey'])->name('academic.start');
        Route::post('/academic/{academic}/start-with-ip', [QsSurveyController::class, 'startAcademicSurveyWithIp'])->name('academic.start-with-ip');
        Route::get('/academic/{academic}/page/{page}', [QsSurveyController::class, 'academicWizardPage'])->name('academic.page');
        Route::post('/academic/{academic}/complete', [QsSurveyController::class, 'completeAcademicSurvey'])->name('academic.complete');
        Route::post('/academic/{academic}/save-voting', [QsSurveyController::class, 'saveVotingData'])->name('academic.save-voting');
        
        // IP Address Check API
        Route::post('/{qsSurvey}/check-ip', [QsSurveyController::class, 'checkIpAddress'])->name('check-ip');
    });
    
    // Settings Management (Super Admin Only)
    Route::prefix('settings')->name('settings.')->middleware('super_admin')->group(function () {
        Route::get('/', [SettingsController::class, 'index'])->name('index');
        Route::get('/dropdown-data', [SettingsController::class, 'dropdownData'])->name('dropdown-data');
        
        // API Settings
        Route::get('/api', [SettingsController::class, 'apiSettings'])->name('api');
        Route::post('/api', [SettingsController::class, 'saveApiSettings'])->name('api.save');
        Route::post('/api/test', [SettingsController::class, 'testApiConnection'])->name('api.test');
        Route::post('/api/test-model', [SettingsController::class, 'testModel'])->name('api.test-model');
        Route::get('/api/models', [SettingsController::class, 'fetchModels'])->name('api.models');
        Route::delete('/api/key', [SettingsController::class, 'deleteApiKey'])->name('api.delete-key');
        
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

        // Names Database routes
        Route::prefix('names')->name('names.')->group(function () {
            Route::get('/', [SettingsController::class, 'listNames'])->name('index');
            Route::get('/create', [SettingsController::class, 'createName'])->name('create');
            Route::post('/', [SettingsController::class, 'storeName'])->name('store');
            Route::get('/{id}/edit', [SettingsController::class, 'editName'])->name('edit');
            Route::put('/{id}', [SettingsController::class, 'updateName'])->name('update');
            Route::delete('/{id}', [SettingsController::class, 'destroyName'])->name('destroy');
            Route::post('/{id}/restore', [SettingsController::class, 'restoreName'])->name('restore');
            Route::post('/bulk-delete', [SettingsController::class, 'bulkDeleteNames'])->name('bulk-delete');
            Route::get('/generate', [SettingsController::class, 'showGenerateNames'])->name('generate');
            Route::post('/generate', [SettingsController::class, 'generateNames'])->name('generate.store');
            Route::post('/save-selected', [SettingsController::class, 'saveSelectedNames'])->name('save-selected');
            Route::get('/import', [SettingsController::class, 'showImportNames'])->name('import');
            Route::post('/import', [SettingsController::class, 'importNames'])->name('import.store');
            Route::get('/template', [SettingsController::class, 'exportNamesTemplate'])->name('template');
            Route::get('/count', [SettingsController::class, 'getNameCountForCountry'])->name('count');
        });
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

// Settings API routes (accessible to authenticated users for AI features)
Route::middleware('auth')->group(function () {
    Route::get('/settings/api/enabled-models', [SettingsController::class, 'getEnabledModels'])->name('settings.api.enabled-models');
});
