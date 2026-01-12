<?php

use App\Http\Controllers\AcademicController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployerController;
use App\Http\Controllers\EmployerContactController;
use App\Http\Controllers\QsSurveyController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\UniversityController;
use App\Http\Controllers\UniversityImportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SpotlightUniversityController;
use App\Http\Controllers\UniversitySubjectController;
use App\Http\Controllers\QsSurveyPlanController;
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
    // Bulk AI Lookup (must be before resource route to avoid wildcard conflict)
    Route::get('universities/bulk-ai-lookup', [UniversityController::class, 'bulkAiLookupPage'])
        ->name('universities.bulk-ai-lookup');
    Route::post('universities/bulk-ai-lookup', [UniversityController::class, 'bulkAiLookup'])
        ->name('universities.bulk-ai-lookup.process');
    Route::post('universities/bulk-ai-lookup/save', [UniversityController::class, 'bulkSaveResults'])
        ->name('universities.bulk-ai-lookup.save');
    
    // Bulk Subject Tagging (must be before resource route to avoid wildcard conflict)
    Route::get('universities/bulk-subject-tagging', [UniversityController::class, 'bulkSubjectTaggingPage'])
        ->name('universities.bulk-subject-tagging');
    Route::post('universities/bulk-subject-tagging', [UniversityController::class, 'bulkSubjectTagging'])
        ->name('universities.bulk-subject-tagging.process');
    Route::post('universities/bulk-subject-tagging/save', [UniversityController::class, 'bulkSubjectTaggingSave'])
        ->name('universities.bulk-subject-tagging.save');
    
    Route::resource('universities', UniversityController::class);
    Route::get('universities-export', [UniversityController::class, 'export'])->name('universities.export');
    Route::get('universities/{university}/quick-view', [UniversityController::class, 'quickView'])->name('universities.quick-view');
    Route::get('universities/{university}/edit/rankings', [UniversityController::class, 'editRankings'])->name('universities.edit.rankings');
    Route::get('universities/{university}/edit/metadata', [UniversityController::class, 'editMetadata'])->name('universities.edit.metadata');
    Route::post('universities/{id}/restore', [UniversityController::class, 'restore'])->name('universities.restore');
    Route::post('universities/ai-lookup', [UniversityController::class, 'aiLookup'])->name('universities.ai-lookup');
    Route::post('universities/ai-lookup-qs', [UniversityController::class, 'aiLookupQs'])->name('universities.ai-lookup-qs');
    
    // University Duplicates Management
    Route::get('universities-duplicates', [UniversityController::class, 'duplicates'])->name('universities.duplicates');
    Route::post('universities-duplicates/find', [UniversityController::class, 'findDuplicates'])->name('universities.duplicates.find');
    Route::post('universities-merge', [UniversityController::class, 'merge'])->name('universities.merge');
    
    // University Import
    // University Import Routes
    Route::get('universities-import', [UniversityImportController::class, 'showImport'])->name('universities.import');
    Route::get('universities-import/csv', [UniversityImportController::class, 'showCsvImport'])->name('universities.import.csv');
    Route::get('universities-import/text', [UniversityImportController::class, 'showTextImport'])->name('universities.import.text');
    Route::get('universities-import/ai', [UniversityImportController::class, 'showAiImport'])->name('universities.import.ai');
    
    // CSV Import Routes
    Route::match(['get', 'post'], 'universities-import/csv/preview', [UniversityImportController::class, 'preview'])->name('universities.import.csv.preview');
    Route::post('universities-import/csv/confirm', [UniversityImportController::class, 'import'])->name('universities.import.csv.confirm');
    Route::get('universities-import/csv/template', [UniversityImportController::class, 'downloadTemplate'])->name('universities.import.csv.template');
    
    // Text Import Routes
    Route::post('universities-import/text/preview', [UniversityImportController::class, 'previewText'])->name('universities.import.text.preview');
    Route::post('universities-import/text/confirm', [UniversityImportController::class, 'importTextConfirm'])->name('universities.import.text.confirm');
    
    // AI Search Import Routes
    Route::post('universities-import/ai/preview', [UniversityImportController::class, 'aiSearchPreview'])->name('universities.import.ai.preview');
    Route::post('universities-import/ai/confirm', [UniversityImportController::class, 'aiSearchConfirm'])->name('universities.import.ai.confirm');
    
    // University Rankings Management
    Route::prefix('universities/{university}/rankings')->name('universities.rankings.')->group(function () {
        Route::get('/', [\App\Http\Controllers\UniversityRankingController::class, 'index'])->name('index');
        Route::get('/analytics', [\App\Http\Controllers\UniversityRankingController::class, 'analytics'])->name('analytics');
        Route::get('/create', [\App\Http\Controllers\UniversityRankingController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\UniversityRankingController::class, 'store'])->name('store');
        Route::get('/{ranking}/edit', [\App\Http\Controllers\UniversityRankingController::class, 'edit'])->name('edit');
        Route::put('/{ranking}', [\App\Http\Controllers\UniversityRankingController::class, 'update'])->name('update');
        Route::delete('/{ranking}', [\App\Http\Controllers\UniversityRankingController::class, 'destroy'])->name('destroy');
    });

    // University Internal Websites Management
    Route::prefix('universities/{university}/internal-websites')->name('universities.internal-websites.')->group(function () {
        Route::get('/', [\App\Http\Controllers\UniversityInternalWebsiteController::class, 'index'])->name('index');
        Route::post('/', [\App\Http\Controllers\UniversityInternalWebsiteController::class, 'store'])->name('store');
        Route::put('/{internalWebsite}', [\App\Http\Controllers\UniversityInternalWebsiteController::class, 'update'])->name('update');
        Route::delete('/{internalWebsite}', [\App\Http\Controllers\UniversityInternalWebsiteController::class, 'destroy'])->name('destroy');
        Route::post('/{internalWebsite}/set-default', [\App\Http\Controllers\UniversityInternalWebsiteController::class, 'setDefault'])->name('set-default');
    });
    
    // Academics Management
    Route::resource('academics', AcademicController::class);
    Route::get('academics/{academic}/quick-view', [AcademicController::class, 'quickView'])->name('academics.quick-view');
    Route::get('academics/{academic}/edit/metadata', [AcademicController::class, 'editMetadata'])->name('academics.edit.metadata');
    Route::get('academics/{academic}/participation', [AcademicController::class, 'showParticipation'])->name('academics.participation');
    
    // Email Management
    Route::get('academics/{academic}/emails', [AcademicController::class, 'showEmails'])->name('academics.emails');
    Route::post('academics/{academic}/emails', [AcademicController::class, 'storeEmail'])->name('academics.emails.store');
    Route::put('academics/{academic}/emails/{email}', [AcademicController::class, 'updateEmail'])->name('academics.emails.update');
    Route::delete('academics/{academic}/emails/{email}', [AcademicController::class, 'deleteEmail'])->name('academics.emails.delete');
    Route::post('academics/{academic}/emails/{email}/set-primary', [AcademicController::class, 'setPrimaryEmail'])->name('academics.emails.set-primary');
    Route::post('academics/{academic}/emails/{email}/verify', [AcademicController::class, 'verifyEmail'])->name('academics.emails.verify');
    
    Route::post('academics/{id}/restore', [AcademicController::class, 'restore'])->name('academics.restore');
    Route::get('academics-duplicates', [AcademicController::class, 'findDuplicates'])->name('academics.duplicates');
    Route::post('academics/generate-ai', [AcademicController::class, 'generateWithAi'])->name('academics.generate-ai');
    Route::delete('academics/{academic}/discard-ai', [AcademicController::class, 'discardAiGenerated'])->name('academics.discard-ai');
    Route::get('academics/{academic}/analyze-profile', [AcademicController::class, 'analyzeProfile'])->name('academics.analyze-profile');
    Route::post('academics/{academic}/complete-with-ai', [AcademicController::class, 'completeWithAi'])->name('academics.complete-with-ai');
    
    // Employers Management
    Route::get('employers/{employer}/confirm-delete', [EmployerController::class, 'confirmDelete'])->name('employers.confirm-delete');
    Route::resource('employers', EmployerController::class);
    Route::get('employers/{employer}/quick-view', [EmployerController::class, 'quickView'])->name('employers.quick-view');
    
    // Employer Contacts Management
    Route::get('employer-contacts/{employerContact}/confirm-delete', [EmployerContactController::class, 'confirmDelete'])->name('employer-contacts.confirm-delete');
    Route::resource('employer-contacts', EmployerContactController::class);
    Route::get('employer-contacts/{employerContact}/quick-view', [EmployerContactController::class, 'quickView'])->name('employer-contacts.quick-view');
    Route::post('employer-contacts/{employerContact}/emails', [EmployerContactController::class, 'addEmail'])
        ->name('employer-contacts.emails.add');
    Route::delete('employer-contacts/{employerContact}/emails/{email}', [EmployerContactController::class, 'removeEmail'])
        ->name('employer-contacts.emails.remove');
    Route::patch('employer-contacts/{employerContact}/emails/{email}/primary', [EmployerContactController::class, 'setPrimaryEmail'])
        ->name('employer-contacts.emails.primary');
    Route::post('employer-contacts/{id}/restore', [EmployerContactController::class, 'restore'])
        ->name('employer-contacts.restore');
    
    // QS Surveys Management
    Route::prefix('qs-surveys')->name('qs-surveys.')->group(function () {
        // Survey CRUD
        Route::get('/', [QsSurveyController::class, 'index'])->name('index');
        Route::get('/create', [QsSurveyController::class, 'create'])->name('create');
        Route::post('/', [QsSurveyController::class, 'store'])->name('store');
        Route::get('/{qsSurvey}', [QsSurveyController::class, 'show'])->name('show');
        Route::get('/{qsSurvey}/overview', [QsSurveyController::class, 'overview'])->name('overview');
        Route::get('/{qsSurvey}/responses', [QsSurveyController::class, 'responses'])->name('responses');
        Route::get('/{qsSurvey}/responses/{participation}/details', [QsSurveyController::class, 'getResponseDetails'])->name('responses.details');
        Route::get('/{qsSurvey}/activity-log', [QsSurveyController::class, 'activityLog'])->name('activity-log');
        Route::get('/{qsSurvey}/check-ip-page', [QsSurveyController::class, 'checkIpPage'])->name('check-ip-page');
        Route::get('/{qsSurvey}/add-link-page', [QsSurveyController::class, 'addLinkPage'])->name('add-link');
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
        
        // Isolated Academic Participant Management
        Route::get('/{qsSurvey}/participants/add-academics', [QsSurveyController::class, 'addAcademicParticipantsForm'])->name('participants.add-academics');
        Route::post('/{qsSurvey}/participants/store-academics', [QsSurveyController::class, 'storeAcademicParticipants'])->name('participants.store-academics');
        
        // Isolated Employer Participant Management
        Route::get('/{qsSurvey}/participants/add-employers', [QsSurveyController::class, 'addEmployerParticipantsForm'])->name('participants.add-employers');
        Route::post('/{qsSurvey}/participants/store-employers', [QsSurveyController::class, 'storeEmployerParticipants'])->name('participants.store-employers');
        
        // Survey URL Management (multiple URLs per participant)
        Route::post('/{qsSurvey}/participants/{participation}/urls', [QsSurveyController::class, 'addSurveyUrl'])->name('participants.urls.add');
        Route::patch('/{qsSurvey}/participants/{participation}/urls/{surveyUrl}', [QsSurveyController::class, 'updateSurveyUrl'])->name('participants.urls.update');
        Route::delete('/{qsSurvey}/participants/{participation}/urls/{surveyUrl}', [QsSurveyController::class, 'deleteSurveyUrl'])->name('participants.urls.delete');
        
        // Academic Survey Wizard
        Route::get('/academic/{academic}/start', [QsSurveyController::class, 'startAcademicSurvey'])->name('academic.start');
        Route::post('/academic/{academic}/start-with-ip', [QsSurveyController::class, 'startAcademicSurveyWithIp'])->name('academic.start-with-ip');
        Route::get('/academic/{academic}/page/{page}', [QsSurveyController::class, 'academicWizardPage'])->name('academic.page');
        Route::post('/academic/{academic}/complete', [QsSurveyController::class, 'completeAcademicSurvey'])->name('academic.complete');
        Route::post('/academic/{academic}/save-voting', [QsSurveyController::class, 'saveVotingData'])->name('academic.save-voting');
        
        // Employer Survey Wizard
        Route::get('/employer/{employerContact}/start', [QsSurveyController::class, 'startEmployerSurvey'])->name('employer.start');
        Route::post('/employer/{employerContact}/start-with-ip', [QsSurveyController::class, 'startEmployerSurveyWithIp'])->name('employer.start-with-ip');
        Route::get('/employer/{employerContact}/page/{page}', [QsSurveyController::class, 'employerWizardPage'])->name('employer.page');
        Route::post('/employer/{employerContact}/complete', [QsSurveyController::class, 'completeEmployerSurvey'])->name('employer.complete');
        Route::post('/employer/{employerContact}/save-voting', [QsSurveyController::class, 'saveEmployerVotingData'])->name('employer.save-voting');
        
        // IP Address Check API
        Route::post('/{qsSurvey}/check-ip', [QsSurveyController::class, 'checkIpAddress'])->name('check-ip');
        
        // Add Survey Link by Email Search
        Route::post('/{qsSurvey}/search-by-email', [QsSurveyController::class, 'searchByEmail'])->name('search-by-email');
        Route::post('/{qsSurvey}/add-survey-link', [QsSurveyController::class, 'addSurveyLinkFromSearch'])->name('add-survey-link');
        
        // Analytics Routes
        Route::prefix('{qsSurvey}/analytics')->name('analytics.')->group(function () {
            Route::get('/email-statistics', [QsSurveyController::class, 'emailStatistics'])->name('email-statistics');
            Route::get('/universities', [QsSurveyController::class, 'universityAnalytics'])->name('universities');
        });
        
        // Plan Management (nested under survey)
        Route::prefix('{qsSurvey}/plan')->name('plan.')->group(function () {
            // Plan Overview / Initialize
            Route::get('/', [QsSurveyPlanController::class, 'show'])->name('show');
            Route::post('/initialize', [QsSurveyPlanController::class, 'initialize'])->name('initialize');
            Route::get('/edit', [QsSurveyPlanController::class, 'edit'])->name('edit');
            Route::put('/', [QsSurveyPlanController::class, 'update'])->name('update');
            Route::delete('/', [QsSurveyPlanController::class, 'destroy'])->name('destroy');
            Route::patch('/notes', [QsSurveyPlanController::class, 'updateNotes'])->name('update-notes');
            
            // Countries Management
            Route::get('/countries', [QsSurveyPlanController::class, 'countries'])->name('countries');
            Route::post('/countries', [QsSurveyPlanController::class, 'addCountry'])->name('countries.add');
            Route::patch('/countries/{country}', [QsSurveyPlanController::class, 'updateCountry'])->name('countries.update');
            Route::delete('/countries/{country}', [QsSurveyPlanController::class, 'removeCountry'])->name('countries.remove');
            Route::post('/countries/{country}/accept', [QsSurveyPlanController::class, 'acceptCountrySuggestion'])->name('countries.accept');
            Route::post('/countries/{country}/reset', [QsSurveyPlanController::class, 'resetCountryAcceptance'])->name('countries.reset');
            Route::post('/countries/{country}/quota', [QsSurveyPlanController::class, 'updateCountryQuotaAjax'])->name('countries.quota');
            Route::patch('/regions/{region}', [QsSurveyPlanController::class, 'updateRegion'])->name('regions.update');
            Route::post('/regions/{region}/accept-suggestions', [QsSurveyPlanController::class, 'acceptRegionSuggestions'])->name('regions.accept-suggestions');
            Route::get('/regions/{region}/quota-data', [QsSurveyPlanController::class, 'getRegionQuotaData'])->name('regions.quota-data');
            
            // Universities Management
            Route::get('/universities', [QsSurveyPlanController::class, 'universities'])->name('universities');
            Route::get('/universities/search', [QsSurveyPlanController::class, 'searchUniversities'])->name('universities.search');
            Route::post('/universities', [QsSurveyPlanController::class, 'addUniversity'])->name('universities.add');
            Route::patch('/universities/{university}', [QsSurveyPlanController::class, 'updateUniversity'])->name('universities.update');
            Route::delete('/universities/{university}', [QsSurveyPlanController::class, 'removeUniversity'])->name('universities.remove');
            
            // University Finder (advanced search with bulk add)
            Route::get('/university-finder', [QsSurveyPlanController::class, 'universityFinder'])->name('university-finder');
            Route::get('/university-finder/search', [QsSurveyPlanController::class, 'searchUniversitiesForFinder'])->name('university-finder.search');
            Route::post('/university-finder/bulk-add', [QsSurveyPlanController::class, 'bulkAddUniversities'])->name('university-finder.bulk-add');
            
            // Progress Dashboard
            Route::get('/progress', [QsSurveyPlanController::class, 'progress'])->name('progress');
            
            // Generate Academics (AI-generated voter academics for spotlights)
            Route::get('/generate-academics', [QsSurveyPlanController::class, 'generateAcademics'])->name('generate-academics');
            Route::post('/generate-academics/generate', [QsSurveyPlanController::class, 'generateAcademicProfile'])->name('generate-academics.generate');
            Route::post('/generate-academics/store', [QsSurveyPlanController::class, 'storeGeneratedAcademic'])->name('generate-academics.store');
        });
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
        
        // Sentry Settings
        Route::get('/sentry', [SettingsController::class, 'sentrySettings'])->name('sentry');
        Route::post('/sentry', [SettingsController::class, 'saveSentrySettings'])->name('sentry.save');
        Route::post('/sentry/test', [SettingsController::class, 'testSentryConnection'])->name('sentry.test');
        Route::get('/sentry/test-frontend', [SettingsController::class, 'showSentryFrontendTest'])->name('sentry.test-frontend');
        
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
        Route::post('/database-backup/restore/{filename}', [SettingsController::class, 'restoreBackup'])->name('database-backup.restore');
        Route::post('/database-backup/upload-restore', [SettingsController::class, 'uploadAndRestore'])->name('database-backup.upload-restore');
        
        // Version History
        Route::get('/version', [SettingsController::class, 'showVersion'])->name('version');

        // Prototypes
        Route::get('/prototypes', [SettingsController::class, 'prototypes'])->name('prototypes');

        // AI Prompt Management
        Route::prefix('ai-prompts')->name('ai-prompts.')->group(function () {
            Route::get('/', [\App\Http\Controllers\AiPromptController::class, 'index'])->name('index');
            Route::get('/{prompt}', [\App\Http\Controllers\AiPromptController::class, 'show'])->name('show');
            Route::get('/{prompt}/edit', [\App\Http\Controllers\AiPromptController::class, 'edit'])->name('edit');
            Route::put('/{prompt}', [\App\Http\Controllers\AiPromptController::class, 'update'])->name('update');
            Route::get('/{prompt}/versions', [\App\Http\Controllers\AiPromptController::class, 'versions'])->name('versions');
            Route::post('/{prompt}/rollback/{version}', [\App\Http\Controllers\AiPromptController::class, 'rollback'])->name('rollback');
            Route::post('/preview', [\App\Http\Controllers\AiPromptController::class, 'preview'])->name('preview');
        });

        // Ranking Methodologies
        Route::prefix('methodologies')->name('methodologies.')->group(function () {
            Route::get('/', [\App\Http\Controllers\RankingMethodologyController::class, 'index'])->name('index');
            Route::get('/{methodology}', [\App\Http\Controllers\RankingMethodologyController::class, 'show'])->name('show');
            Route::get('/{methodology}/json', [\App\Http\Controllers\RankingMethodologyController::class, 'json'])->name('json');
            Route::get('/{methodology}/text', [\App\Http\Controllers\RankingMethodologyController::class, 'text'])->name('text');
            Route::get('/{methodology}/section/{section}', [\App\Http\Controllers\RankingMethodologyController::class, 'section'])->name('section')->where('section', '.*');
            Route::get('/{methodology}/indicators', [\App\Http\Controllers\RankingMethodologyController::class, 'indicators'])->name('indicators');
        });
        Route::get('/methodologies-search', [\App\Http\Controllers\RankingMethodologyController::class, 'search'])->name('methodologies.search');

        // System Settings
        Route::get('/system', [SettingsController::class, 'systemSettings'])->name('system');
        Route::post('/system', [SettingsController::class, 'saveSystemSettings'])->name('system.save');
        Route::get('/system/preview-time', function (Illuminate\Http\Request $request) {
            $timezone = $request->input('timezone', 'UTC');
            try {
                $time = now()->timezone($timezone)->format('Y-m-d H:i:s');
                return response()->json(['time' => $time]);
            } catch (\Exception $e) {
                return response()->json(['time' => 'Invalid timezone'], 400);
            }
        })->name('system.preview-time');

        // System Updates
        Route::get('/system-updates', [SettingsController::class, 'systemUpdates'])->name('system-updates');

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
            Route::post('/check-duplicates', [SettingsController::class, 'checkDuplicates'])->name('check-duplicates');
            Route::post('/save-selected', [SettingsController::class, 'saveSelectedNames'])->name('save-selected');
            Route::post('/update-prompts', [SettingsController::class, 'updateNamePrompts'])->name('update-prompts');
            Route::post('/reset-prompts', [SettingsController::class, 'resetNamePrompts'])->name('reset-prompts');
            Route::get('/import', [SettingsController::class, 'showImportNames'])->name('import');
            Route::post('/import', [SettingsController::class, 'importNames'])->name('import.store');
            Route::get('/template', [SettingsController::class, 'exportNamesTemplate'])->name('template');
            Route::get('/count', [SettingsController::class, 'getNameCountForCountry'])->name('count');
        });

        // Spotlight Universities routes
        Route::prefix('spotlight')->name('spotlight.')->group(function () {
            Route::get('/', [SpotlightUniversityController::class, 'index'])->name('index');
            Route::get('/create', [SpotlightUniversityController::class, 'create'])->name('create');
            Route::post('/', [SpotlightUniversityController::class, 'store'])->name('store');
            Route::get('/{spotlight}', [SpotlightUniversityController::class, 'show'])->name('show');
            Route::get('/{spotlight}/edit', [SpotlightUniversityController::class, 'edit'])->name('edit');
            Route::put('/{spotlight}', [SpotlightUniversityController::class, 'update'])->name('update');
            Route::delete('/{spotlight}', [SpotlightUniversityController::class, 'destroy'])->name('destroy');
            
            // AJAX endpoints for live stats
            Route::get('/api/live-stats', [SpotlightUniversityController::class, 'liveStats'])->name('live-stats');
            Route::get('/{spotlight}/stats', [SpotlightUniversityController::class, 'spotlightStats'])->name('stats');
            Route::get('/api/universities/search', [SpotlightUniversityController::class, 'searchUniversities'])->name('universities.search');
            
            // Bulk actions
            Route::post('/bulk/status', [SpotlightUniversityController::class, 'bulkUpdateStatus'])->name('bulk.status');
        });

        // University Subject Tags routes
        Route::prefix('university-subjects')->name('university-subjects.')->group(function () {
            Route::get('/', [UniversitySubjectController::class, 'index'])->name('index');
            Route::get('/statistics', [UniversitySubjectController::class, 'statistics'])->name('statistics');
            Route::post('/batch-tag', [UniversitySubjectController::class, 'batchTag'])->name('batch-tag');
            Route::post('/bulk-parse', [UniversitySubjectController::class, 'bulkParseStrengths'])->name('bulk-parse');
            Route::get('/{university}', [UniversitySubjectController::class, 'show'])->name('show');
            Route::post('/{university}', [UniversitySubjectController::class, 'store'])->name('store');
            Route::post('/{university}/suggest', [UniversitySubjectController::class, 'suggestAi'])->name('suggest');
            Route::post('/{university}/apply-suggestions', [UniversitySubjectController::class, 'applySuggestions'])->name('apply-suggestions');
            Route::post('/{university}/parse-strengths', [UniversitySubjectController::class, 'parseStrengths'])->name('parse-strengths');
            Route::delete('/{university}/tags/{subject}', [UniversitySubjectController::class, 'removeTag'])->name('remove-tag');
        });

        // Ranking Providers routes
        Route::prefix('ranking-providers')->name('ranking-providers.')->group(function () {
            Route::get('/', [\App\Http\Controllers\RankingProviderController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\RankingProviderController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\RankingProviderController::class, 'store'])->name('store');
            Route::get('/{provider}/edit', [\App\Http\Controllers\RankingProviderController::class, 'edit'])->name('edit');
            Route::put('/{provider}', [\App\Http\Controllers\RankingProviderController::class, 'update'])->name('update');
            Route::delete('/{provider}', [\App\Http\Controllers\RankingProviderController::class, 'destroy'])->name('destroy');
        });

        // Legacy Data routes
        Route::prefix('legacy-data')->name('legacy-data.')->group(function () {
            Route::get('/', [\App\Http\Controllers\LegacyDataController::class, 'index'])->name('index');
            Route::get('/upload', [\App\Http\Controllers\LegacyDataController::class, 'upload'])->name('upload');
            Route::post('/upload', [\App\Http\Controllers\LegacyDataController::class, 'processUpload'])->name('process-upload');
            Route::post('/preview', [\App\Http\Controllers\LegacyDataController::class, 'preview'])->name('preview');
            Route::post('/import', [\App\Http\Controllers\LegacyDataController::class, 'import'])->name('import');
            Route::get('/{id}/edit', [\App\Http\Controllers\LegacyDataController::class, 'edit'])->name('edit');
            Route::put('/{id}', [\App\Http\Controllers\LegacyDataController::class, 'update'])->name('update');
            Route::delete('/{id}', [\App\Http\Controllers\LegacyDataController::class, 'destroy'])->name('destroy');
            Route::post('/bulk-destroy', [\App\Http\Controllers\LegacyDataController::class, 'bulkDestroy'])->name('bulk-destroy');
            Route::get('/template', [\App\Http\Controllers\LegacyDataController::class, 'downloadTemplate'])->name('template');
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
    Route::get('universities/instant-search', [UniversityController::class, 'instantSearch'])->name('api.universities.instant-search');
    Route::get('employers/search', [EmployerController::class, 'search'])->name('api.employers.search');
    Route::get('employer-contacts/search', [EmployerContactController::class, 'search'])->name('api.employer-contacts.search');
});

// Settings API routes (accessible to authenticated users for AI features)
Route::middleware('auth')->group(function () {
    Route::get('/settings/api/enabled-models', [SettingsController::class, 'getEnabledModels'])->name('settings.api.enabled-models');
    Route::get('/api/ai-prompts/{key}', [\App\Http\Controllers\AiPromptController::class, 'info'])->name('api.ai-prompts.info');
});
