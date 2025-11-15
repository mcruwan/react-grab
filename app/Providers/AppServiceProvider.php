<?php

namespace App\Providers;

use App\Models\Academic;
use App\Models\University;
use App\Observers\AcademicObserver;
use App\Observers\UniversityObserver;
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
        // Register model observers
        Academic::observe(AcademicObserver::class);
        University::observe(UniversityObserver::class);
    }
}
