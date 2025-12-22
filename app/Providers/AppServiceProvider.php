<?php

namespace App\Providers;

use App\Models\Academic;
use App\Models\Employer;
use App\Models\EmployerContact;
use App\Models\University;
use App\Observers\AcademicObserver;
use App\Observers\EmployerObserver;
use App\Observers\EmployerContactObserver;
use App\Observers\UniversityObserver;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Force HTTPS in production (when behind a reverse proxy)
        if (config('app.env') === 'production' || request()->secure() || request()->header('X-Forwarded-Proto') === 'https') {
            URL::forceScheme('https');
        }

        // Set application timezone from database settings
        $this->setApplicationTimezone();

        // Initialize Sentry if enabled
        $this->initializeSentry();

        // Register model observers
        Academic::observe(AcademicObserver::class);
        Employer::observe(EmployerObserver::class);
        EmployerContact::observe(EmployerContactObserver::class);
        University::observe(UniversityObserver::class);
    }

    /**
     * Set application timezone from database settings.
     */
    protected function setApplicationTimezone(): void
    {
        try {
            $timezone = \App\Models\AppSetting::getValue('app_timezone', 'UTC');
            
            if (!empty($timezone)) {
                date_default_timezone_set($timezone);
                config(['app.timezone' => $timezone]);
            }
        } catch (\Exception $e) {
            // Silently fail if database is not available (e.g., during migrations)
        }
    }

    /**
     * Initialize Sentry error reporting if enabled.
     */
    protected function initializeSentry(): void
    {
        try {
            $sentryEnabled = \App\Models\AppSetting::getValue('sentry_enabled', false);
            
            if ($sentryEnabled) {
                $sentryDsn = \App\Models\AppSetting::getValue('sentry_dsn');
                $sentryEnvironment = \App\Models\AppSetting::getValue('sentry_environment', config('app.env'));
                $tracesSampleRate = (float) \App\Models\AppSetting::getValue('sentry_traces_sample_rate', 0.0);
                
                // Update config at runtime if DSN is configured
                if (!empty($sentryDsn)) {
                    config([
                        'sentry.dsn' => $sentryDsn,
                        'sentry.environment' => $sentryEnvironment,
                        'sentry.traces_sample_rate' => $tracesSampleRate,
                        'sentry.enable_logs' => true,
                    ]);
                }
            }
        } catch (\Exception $e) {
            // Silently fail if database is not available (e.g., during migrations)
            // Errors will be logged normally to the file
        }
    }
}
