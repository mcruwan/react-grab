<?php

namespace App\Providers;

use App\Models\Academic;
use App\Models\University;
use App\Observers\AcademicObserver;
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

        // Register model observers
        Academic::observe(AcademicObserver::class);
        University::observe(UniversityObserver::class);
    }
}
