<?php

namespace App\Services;

use App\Models\Academic;
use App\Models\QsSurvey;
use App\Models\SpotlightExposureLog;
use App\Models\SpotlightUniversity;
use App\Models\University;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class SpotlightService
{
    /**
     * Get eligible spotlight universities for an academic that haven't been seen yet.
     *
     * @return Collection<int, SpotlightUniversity>
     */
    public function getEligibleSpotlightsForAcademic(QsSurvey $survey, Academic $academic): Collection
    {
        return SpotlightUniversity::with('university')
            ->where('qs_survey_id', $survey->id)
            ->forAcademics()
            ->eligible()
            // Exclude academic's own university
            ->where('university_id', '!=', $academic->university_id)
            // Exclude spotlights already seen by this academic
            ->whereDoesntHave('exposureLogs', function ($query) use ($academic) {
                $query->where('participant_type', Academic::class)
                    ->where('participant_id', $academic->id);
            })
            ->get();
    }

    /**
     * Get spotlight universities classified as domestic/international for an academic.
     * Does NOT log exposures - call logSpotlightExposuresForAcademic() separately when appropriate.
     *
     * @return array{domestic: Collection, international: Collection, spotlight_ids: array, spotlights: Collection}
     */
    public function getSpotlightUniversitiesForAcademic(QsSurvey $survey, Academic $academic): array
    {
        $eligible = $this->getEligibleSpotlightsForAcademic($survey, $academic);
        
        $domestic = collect();
        $international = collect();
        $spotlightIds = [];
        $spotlightModels = collect();

        foreach ($eligible as $spotlight) {
            $university = $spotlight->university;
            $shownAs = $this->isDomesticForAcademic($university, $academic) ? 'domestic' : 'international';
            
            // Store spotlight info for later logging
            $spotlight->shown_as = $shownAs; // Temporarily store for logging later
            $spotlightModels->push($spotlight);

            // Add to appropriate collection
            if ($shownAs === 'domestic') {
                $domestic->push($university);
            } else {
                $international->push($university);
            }
            
            $spotlightIds[] = $university->id;
        }

        return [
            'domestic' => $domestic,
            'international' => $international,
            'spotlight_ids' => $spotlightIds,
            'spotlights' => $spotlightModels,
        ];
    }

    /**
     * Log exposures for spotlight universities when academic progresses to next page.
     * Call this from the form submission handler, not on page load.
     */
    public function logSpotlightExposuresForAcademic(Collection $spotlights, Academic $academic): void
    {
        foreach ($spotlights as $spotlight) {
            $shownAs = $spotlight->shown_as ?? 'international';
            
            // Only log if not already logged
            $alreadyLogged = SpotlightExposureLog::where('spotlight_university_id', $spotlight->id)
                ->where('participant_type', Academic::class)
                ->where('participant_id', $academic->id)
                ->exists();
            
            if ($alreadyLogged) {
                continue;
            }
            
            DB::transaction(function () use ($spotlight, $academic, $shownAs) {
                // Create exposure log
                SpotlightExposureLog::create([
                    'spotlight_university_id' => $spotlight->id,
                    'participant_type' => Academic::class,
                    'participant_id' => $academic->id,
                    'shown_as' => $shownAs,
                ]);
                
                // Increment exposure count (this also auto-completes if quota reached)
                $spotlight->incrementExposure();
            });
        }
    }

    /**
     * Determine if a university should be shown as domestic for the given academic.
     * Uses the same logic as the existing QsSurveyController.
     */
    public function isDomesticForAcademic(University $university, Academic $academic): bool
    {
        $countryCode = $academic->country;
        $countryName = academic_options('countries')[$countryCode] ?? $countryCode;
        
        return $university->country === $countryCode || $university->country === $countryName;
    }

    /**
     * Log an exposure for a spotlight university.
     */
    public function logExposure(SpotlightUniversity $spotlight, Model $participant, string $shownAs): void
    {
        DB::transaction(function () use ($spotlight, $participant, $shownAs) {
            SpotlightExposureLog::create([
                'spotlight_university_id' => $spotlight->id,
                'participant_type' => get_class($participant),
                'participant_id' => $participant->id,
                'shown_as' => $shownAs,
            ]);
            
            $spotlight->incrementExposure();
        });
    }

    /**
     * Get dashboard statistics for spotlights.
     */
    public function getDashboardStats(?int $surveyId = null): array
    {
        $query = SpotlightUniversity::query();
        
        if ($surveyId) {
            $query->where('qs_survey_id', $surveyId);
        }

        $totalActive = (clone $query)->active()->count();
        $totalCompleted = (clone $query)->completed()->count();
        $totalPaused = (clone $query)->paused()->count();
        $total = $totalActive + $totalCompleted + $totalPaused;

        // Today's exposures
        $exposuresToday = SpotlightExposureLog::today()->count();

        // Average progress across active spotlights
        $avgProgress = 0;
        if ($totalActive > 0) {
            $activeSpotlights = (clone $query)->active()->get();
            $avgProgress = $activeSpotlights->avg('completion_percentage') ?? 0;
        }

        // Completion rate
        $completionRate = $total > 0 ? round(($totalCompleted / $total) * 100, 1) : 0;

        return [
            'total_active' => $totalActive,
            'total_completed' => $totalCompleted,
            'total_paused' => $totalPaused,
            'total' => $total,
            'exposures_today' => $exposuresToday,
            'average_progress' => round($avgProgress, 1),
            'completion_rate' => $completionRate,
        ];
    }

    /**
     * Get spotlight universities filtered by subject for an academic.
     * Returns spotlights where the university is tagged with the given subject.
     *
     * @param QsSurvey $survey
     * @param Academic $academic
     * @param string $subjectSlug The subject slug to filter by
     * @return array{domestic: Collection, international: Collection, spotlight_ids: array, spotlights: Collection}
     */
    public function getSpotlightsBySubject(QsSurvey $survey, Academic $academic, string $subjectSlug): array
    {
        $eligible = SpotlightUniversity::with(['university.subjects'])
            ->where('qs_survey_id', $survey->id)
            ->forAcademics()
            ->eligible()
            ->where('university_id', '!=', $academic->university_id)
            ->whereDoesntHave('exposureLogs', function ($query) use ($academic) {
                $query->where('participant_type', Academic::class)
                    ->where('participant_id', $academic->id);
            })
            ->whereHas('university', function ($query) use ($subjectSlug) {
                $query->bySubject($subjectSlug);
            })
            ->get();
        
        $domestic = collect();
        $international = collect();
        $spotlightIds = [];
        $spotlightModels = collect();

        foreach ($eligible as $spotlight) {
            $university = $spotlight->university;
            $shownAs = $this->isDomesticForAcademic($university, $academic) ? 'domestic' : 'international';
            
            $spotlight->shown_as = $shownAs;
            $spotlightModels->push($spotlight);

            if ($shownAs === 'domestic') {
                $domestic->push($university);
            } else {
                $international->push($university);
            }
            
            $spotlightIds[] = $university->id;
        }

        return [
            'domestic' => $domestic,
            'international' => $international,
            'spotlight_ids' => $spotlightIds,
            'spotlights' => $spotlightModels,
        ];
    }

    /**
     * Get eligible spotlight universities for an employer contact that haven't been seen yet.
     *
     * @return Collection<int, SpotlightUniversity>
     */
    public function getEligibleSpotlightsForEmployer(QsSurvey $survey, \App\Models\EmployerContact $contact): Collection
    {
        return SpotlightUniversity::with('university')
            ->where('qs_survey_id', $survey->id)
            ->forEmployers()
            ->eligible()
            // Exclude spotlights already seen by this employer contact
            ->whereDoesntHave('exposureLogs', function ($query) use ($contact) {
                $query->where('participant_type', \App\Models\EmployerContact::class)
                    ->where('participant_id', $contact->id);
            })
            ->get();
    }

    /**
     * Get spotlight universities classified as domestic/international for an employer contact.
     * Does NOT log exposures - call logSpotlightExposuresForEmployer() separately when appropriate.
     *
     * @return array{domestic: Collection, international: Collection, spotlight_ids: array, spotlights: Collection}
     */
    public function getSpotlightUniversitiesForEmployer(QsSurvey $survey, \App\Models\EmployerContact $contact): array
    {
        $eligible = $this->getEligibleSpotlightsForEmployer($survey, $contact);
        
        $domestic = collect();
        $international = collect();
        $spotlightIds = [];
        $spotlightModels = collect();

        foreach ($eligible as $spotlight) {
            $university = $spotlight->university;
            $shownAs = $this->isDomesticForEmployer($university, $contact) ? 'domestic' : 'international';
            
            // Store spotlight info for later logging
            $spotlight->shown_as = $shownAs;
            $spotlightModels->push($spotlight);

            // Add to appropriate collection
            if ($shownAs === 'domestic') {
                $domestic->push($university);
            } else {
                $international->push($university);
            }
            
            $spotlightIds[] = $university->id;
        }

        return [
            'domestic' => $domestic,
            'international' => $international,
            'spotlight_ids' => $spotlightIds,
            'spotlights' => $spotlightModels,
        ];
    }

    /**
     * Determine if a university should be shown as domestic for the given employer contact.
     */
    public function isDomesticForEmployer(University $university, \App\Models\EmployerContact $contact): bool
    {
        $countryCode = $contact->country;
        $countries = \App\Models\Country::getOptions();
        $countryName = $countries[$countryCode] ?? $countryCode;
        
        return $university->country === $countryCode || $university->country === $countryName;
    }

    /**
     * Log exposures for spotlight universities when employer contact progresses to next page.
     */
    public function logSpotlightExposuresForEmployer(Collection $spotlights, \App\Models\EmployerContact $contact): void
    {
        foreach ($spotlights as $spotlight) {
            $shownAs = $spotlight->shown_as ?? 'international';
            
            // Only log if not already logged
            $alreadyLogged = SpotlightExposureLog::where('spotlight_university_id', $spotlight->id)
                ->where('participant_type', \App\Models\EmployerContact::class)
                ->where('participant_id', $contact->id)
                ->exists();
            
            if ($alreadyLogged) {
                continue;
            }
            
            DB::transaction(function () use ($spotlight, $contact, $shownAs) {
                // Create exposure log
                SpotlightExposureLog::create([
                    'spotlight_university_id' => $spotlight->id,
                    'participant_type' => \App\Models\EmployerContact::class,
                    'participant_id' => $contact->id,
                    'shown_as' => $shownAs,
                ]);
                
                // Increment exposure count
                $spotlight->incrementExposure();
            });
        }
    }

    /**
     * Get exposure statistics for a specific spotlight.
     */
    public function getSpotlightStats(SpotlightUniversity $spotlight): array
    {
        $logs = $spotlight->exposureLogs();
        
        // Get daily breakdown for the last 7 days
        $dailyStats = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $count = $logs->clone()->whereDate('created_at', $date)->count();
            $dailyStats[$date] = $count;
        }

        return [
            'total_exposures' => $spotlight->current_exposures,
            'target_exposures' => $spotlight->target_exposures,
            'remaining' => $spotlight->remaining_exposures,
            'completion_percentage' => $spotlight->completion_percentage,
            'daily_rate' => $spotlight->daily_rate,
            'estimated_completion' => $spotlight->estimated_completion?->format('M d, Y'),
            'domestic_count' => $spotlight->domestic_exposures,
            'international_count' => $spotlight->international_exposures,
            'exposures_today' => $spotlight->exposures_today,
            'daily_breakdown' => $dailyStats,
        ];
    }
}


