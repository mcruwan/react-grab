<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\QsPlan;
use App\Models\QsPlanCountry;
use App\Models\QsPlanRegion;
use App\Models\QsPlanUniversity;
use App\Models\QsSurvey;
use App\Models\University;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class QsSurveyPlanController extends Controller
{
    /**
     * Display the plan for a survey, or show initialize view if no plan exists.
     */
    public function show(QsSurvey $qsSurvey)
    {
        $plan = $qsSurvey->plan;

        if (!$plan) {
            // Get existing plans for copy feature
            $existingPlans = QsPlan::with('survey')
                ->get()
                ->sortByDesc(fn($p) => $p->survey->year ?? 0);

            return view('qs-surveys.plan.initialize', compact('qsSurvey', 'existingPlans'));
        }

        $plan->load(['regions.countries.universities.university', 'copiedFrom.survey']);

        $progressByRegion = $plan->getProgressByRegion();
        $totalProgress = $plan->calculateProgress();
        $universitiesInSurveys = $plan->getUniversitiesInSurveys();

        return view('qs-surveys.plan.show', compact('qsSurvey', 'plan', 'progressByRegion', 'totalProgress', 'universitiesInSurveys'));
    }

    /**
     * Initialize/create a plan for the survey.
     */
    public function initialize(Request $request, QsSurvey $qsSurvey)
    {
        // Check if plan already exists
        if ($qsSurvey->plan) {
            return redirect()->route('qs-surveys.plan.show', $qsSurvey)
                ->with('warning', 'This survey already has a plan.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'notes' => 'nullable|string',
            'copy_from_id' => 'nullable|exists:qs_plans,id',
        ]);

        if ($request->filled('copy_from_id')) {
            $sourcePlan = QsPlan::findOrFail($validated['copy_from_id']);
            $plan = $sourcePlan->copyToSurvey($qsSurvey, $validated['name']);

            if ($request->filled('description')) {
                $plan->description = $validated['description'];
            }
            if ($request->filled('notes')) {
                $plan->notes .= "\n\n" . $validated['notes'];
            }
            $plan->save();
        } else {
            $plan = QsPlan::create([
                'qs_survey_id' => $qsSurvey->id,
                'name' => $validated['name'],
                'status' => 'draft',
                'description' => $validated['description'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);
        }

        return redirect()->route('qs-surveys.plan.show', $qsSurvey)
            ->with('success', 'Plan initialized successfully.');
    }

    /**
     * Show the form for editing the plan.
     */
    public function edit(QsSurvey $qsSurvey)
    {
        $plan = $qsSurvey->plan;

        if (!$plan) {
            return redirect()->route('qs-surveys.plan.show', $qsSurvey);
        }

        return view('qs-surveys.plan.edit', compact('qsSurvey', 'plan'));
    }

    /**
     * Update the specified plan.
     */
    public function update(Request $request, QsSurvey $qsSurvey)
    {
        $plan = $qsSurvey->plan;

        if (!$plan) {
            return redirect()->route('qs-surveys.plan.show', $qsSurvey);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required|in:draft,active,completed',
            'description' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $plan->update($validated);

        return redirect()->route('qs-surveys.plan.show', $qsSurvey)
            ->with('success', 'Plan updated successfully.');
    }

    /**
     * Remove the plan from the survey.
     */
    public function destroy(QsSurvey $qsSurvey)
    {
        $plan = $qsSurvey->plan;

        if ($plan) {
            $plan->delete();
        }

        return redirect()->route('qs-surveys.plan.show', $qsSurvey)
            ->with('success', 'Plan deleted successfully.');
    }

    // =========================================================================
    // Countries Management
    // =========================================================================

    /**
     * Show countries management page.
     */
    public function countries(QsSurvey $qsSurvey)
    {
        $plan = $qsSurvey->plan;

        if (!$plan) {
            return redirect()->route('qs-surveys.plan.show', $qsSurvey);
        }

        $plan->load(['regions.countries']);

        // Get all available countries from the database
        $allCountries = Country::where('is_active', true)
            ->orderBy('name')
            ->get();

        // Get countries already in the plan
        $planCountryCodes = $plan->countries()->pluck('country_code')->toArray();

        // Get region configuration
        $regionsConfig = config('qs_regions.regions', []);
        $countryMapping = config('qs_regions.country_mapping', []);

        return view('qs-surveys.plan.countries', compact(
            'qsSurvey',
            'plan',
            'allCountries',
            'planCountryCodes',
            'regionsConfig',
            'countryMapping'
        ));
    }

    /**
     * Add a country to the plan.
     */
    public function addCountry(Request $request, QsSurvey $qsSurvey)
    {
        $plan = $qsSurvey->plan;

        if (!$plan) {
            return redirect()->route('qs-surveys.plan.show', $qsSurvey);
        }

        $validated = $request->validate([
            'country_code' => [
                'required',
                'string',
                'max:10',
                Rule::unique('qs_plan_countries')->where(function ($query) use ($plan) {
                    return $query->where('qs_plan_id', $plan->id);
                }),
            ],
            'target_quota' => 'nullable|integer|min:0',
            'notes' => 'nullable|string',
        ]);

        // Get region for this country
        $countryMapping = config('qs_regions.country_mapping', []);
        $regionSlug = $countryMapping[$validated['country_code']] ?? 'other';

        // Find or create the region
        $region = $plan->regions()->firstOrCreate(
            ['region_slug' => $regionSlug],
            ['target_quota' => 0]
        );

        // Create the country
        QsPlanCountry::create([
            'qs_plan_id' => $plan->id,
            'qs_plan_region_id' => $region->id,
            'country_code' => $validated['country_code'],
            'target_quota' => $validated['target_quota'] ?? 0,
            'notes' => $validated['notes'] ?? null,
        ]);

        return back()->with('success', 'Country added to plan.');
    }

    /**
     * Update a country's quota and notes.
     */
    public function updateCountry(Request $request, QsSurvey $qsSurvey, QsPlanCountry $country)
    {
        $plan = $qsSurvey->plan;

        if (!$plan || $country->qs_plan_id !== $plan->id) {
            abort(404);
        }

        $validated = $request->validate([
            'target_quota' => 'required|integer|min:0',
            'notes' => 'nullable|string',
        ]);

        $country->update($validated);

        return back()->with('success', 'Country updated.');
    }

    /**
     * Remove a country from the plan.
     */
    public function removeCountry(QsSurvey $qsSurvey, QsPlanCountry $country)
    {
        $plan = $qsSurvey->plan;

        if (!$plan || $country->qs_plan_id !== $plan->id) {
            abort(404);
        }

        $regionId = $country->qs_plan_region_id;
        $country->delete();

        // Remove region if it has no more countries
        $region = QsPlanRegion::find($regionId);
        if ($region && $region->countries()->count() === 0) {
            $region->delete();
        }

        return back()->with('success', 'Country removed from plan.');
    }

    /**
     * Update region quota.
     */
    public function updateRegion(Request $request, QsSurvey $qsSurvey, QsPlanRegion $region)
    {
        $plan = $qsSurvey->plan;

        if (!$plan || $region->qs_plan_id !== $plan->id) {
            abort(404);
        }

        $validated = $request->validate([
            'target_quota' => 'required|integer|min:0',
            'notes' => 'nullable|string',
        ]);

        $region->update($validated);

        return back()->with('success', 'Region quota updated.');
    }

    /**
     * Accept suggested quotas for all countries in a region (AJAX).
     * Only updates countries where the suggested quota differs from current quota.
     */
    public function acceptRegionSuggestions(Request $request, QsSurvey $qsSurvey, QsPlanRegion $region)
    {
        $plan = $qsSurvey->plan;

        // Validate region belongs to this survey's plan
        if (!$plan || $region->qs_plan_id !== $plan->id) {
            abort(404);
        }

        // Check if already balanced
        if ($region->isBalanced()) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Quotas are already balanced.',
                    'data' => $region->getQuotaDistributionData(),
                ]);
            }
            return back()->with('info', 'Quotas are already balanced.');
        }

        // Get suggested quotas
        $suggestions = $region->suggested_quotas;

        if (empty($suggestions)) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No suggestions available for this region.',
                ]);
            }
            return back()->with('warning', 'No suggestions available for this region.');
        }

        // Update only countries with differences
        $updatedCount = 0;
        foreach ($suggestions as $countryId => $data) {
            if ($data['diff'] !== 0) {
                $country = QsPlanCountry::find($countryId);
                if ($country) {
                    $country->update(['target_quota' => $data['suggested']]);
                    $updatedCount++;
                }
            }
        }

        // Refresh region data
        $region->refresh();
        $region->load('countries');

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Updated {$updatedCount} " . Str::plural('country', $updatedCount) . " to match suggested quotas.",
                'data' => $region->getQuotaDistributionData(),
            ]);
        }

        if ($updatedCount === 0) {
            return back()->with('info', 'All country quotas already match the suggestions.');
        }

        return back()->with('success', "Updated {$updatedCount} " . Str::plural('country', $updatedCount) . " to match suggested quotas.");
    }

    /**
     * Update country quota via AJAX for instant feedback.
     */
    public function updateCountryQuotaAjax(Request $request, QsSurvey $qsSurvey, QsPlanCountry $country)
    {
        $plan = $qsSurvey->plan;

        if (!$plan || $country->qs_plan_id !== $plan->id) {
            return response()->json(['success' => false, 'message' => 'Invalid country.'], 404);
        }

        $validated = $request->validate([
            'target_quota' => 'required|integer|min:0',
        ]);

        // When quota is changed manually, reset the accepted status
        // so suggestions appear again for this country
        $country->update([
            'target_quota' => $validated['target_quota'],
            'is_accepted' => false,
        ]);

        // Get updated region data
        $region = $country->region;
        $region->refresh();
        $region->load('countries');

        return response()->json([
            'success' => true,
            'message' => 'Quota updated.',
            'data' => $region->getQuotaDistributionData(),
        ]);
    }

    /**
     * Get region quota data for Alpine.js (AJAX).
     */
    public function getRegionQuotaData(Request $request, QsSurvey $qsSurvey, QsPlanRegion $region)
    {
        $plan = $qsSurvey->plan;

        if (!$plan || $region->qs_plan_id !== $plan->id) {
            return response()->json(['success' => false, 'message' => 'Invalid region.'], 404);
        }

        $region->load('countries');

        return response()->json([
            'success' => true,
            'data' => $region->getQuotaDistributionData(),
        ]);
    }

    /**
     * Accept/lock a country's quota (mark as accepted so suggestions won't appear).
     * This doesn't change the quota - it marks the country as "settled".
     */
    public function acceptCountrySuggestion(Request $request, QsSurvey $qsSurvey, QsPlanCountry $country)
    {
        $plan = $qsSurvey->plan;

        // Validate country belongs to this survey's plan
        if (!$plan || $country->qs_plan_id !== $plan->id) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Invalid country.'], 404);
            }
            abort(404);
        }

        // Mark as accepted (lock the quota)
        $country->update(['is_accepted' => true]);

        // Refresh region data
        $region = $country->region;
        $region->refresh();
        $region->load('countries');

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Country quota accepted.',
                'data' => $region->getQuotaDistributionData(),
            ]);
        }

        return back()->with('success', 'Country quota accepted.');
    }

    /**
     * Reset/unaccept a country's quota (allow suggestions to appear again).
     */
    public function resetCountryAcceptance(Request $request, QsSurvey $qsSurvey, QsPlanCountry $country)
    {
        $plan = $qsSurvey->plan;

        // Validate country belongs to this survey's plan
        if (!$plan || $country->qs_plan_id !== $plan->id) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Invalid country.'], 404);
            }
            abort(404);
        }

        // Mark as not accepted (unlock)
        $country->update(['is_accepted' => false]);

        // Refresh region data
        $region = $country->region;
        $region->refresh();
        $region->load('countries');

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Country quota unlocked.',
                'data' => $region->getQuotaDistributionData(),
            ]);
        }

        return back()->with('success', 'Country quota unlocked.');
    }

    // =========================================================================
    // Universities Management
    // =========================================================================

    /**
     * Show universities management page.
     */
    public function universities(Request $request, QsSurvey $qsSurvey)
    {
        $plan = $qsSurvey->plan;

        if (!$plan) {
            return redirect()->route('qs-surveys.plan.show', $qsSurvey);
        }

        $plan->load(['countries', 'universities.university']);

        // Get university IDs already in the plan
        $planUniversityIds = $plan->universities()->pluck('university_id')->toArray();

        // Get university IDs in the survey
        $universitiesInSurveys = $plan->getUniversitiesInSurveys();

        // Get countries in the plan
        $planCountries = $plan->countries()->with('region')->get();

        // Filter by country if specified
        $selectedCountryId = $request->get('country_id');
        $selectedPlanCountry = null;
        $search = $request->get('search');
        $statusFilter = $request->get('status', 'all'); // all, in_survey, not_in_survey
        $sourceFilter = $request->get('source', 'all'); // all, previous_year, preselected, search_added

        // Build query for plan universities
        $universitiesQuery = $plan->universities()
            ->with(['university.rankings.provider', 'planCountry.region']);

        if ($selectedCountryId) {
            // Find the plan country record by ID
            $selectedPlanCountry = $planCountries->firstWhere('id', $selectedCountryId);
            
            if ($selectedPlanCountry) {
                $universitiesQuery->where('qs_plan_country_id', $selectedPlanCountry->id);
            }
        }

        if ($search) {
            $universitiesQuery->whereHas('university', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        // Apply source filter at query level
        if ($sourceFilter !== 'all' && !empty($sourceFilter)) {
            $universitiesQuery->where('source', $sourceFilter);
        }

        $planUniversities = $universitiesQuery->get();

        // Apply status filter
        if ($statusFilter === 'in_survey') {
            $planUniversities = $planUniversities->filter(fn($u) => in_array($u->university_id, $universitiesInSurveys));
        } elseif ($statusFilter === 'not_in_survey') {
            $planUniversities = $planUniversities->filter(fn($u) => !in_array($u->university_id, $universitiesInSurveys));
        }

        // Get universities with actual survey responses (already in survey)
        $universitiesWithResponses = collect();
        if ($qsSurvey->type === 'academic' && !empty($universitiesInSurveys)) {
            $query = University::whereIn('id', $universitiesInSurveys)
                ->withCount([
                    'academics as total_responses' => function ($query) use ($qsSurvey) {
                        $query->whereHas('participations', function ($q) use ($qsSurvey) {
                            $q->where('qs_survey_id', $qsSurvey->id);
                        });
                    },
                    'academics as completed_responses' => function ($query) use ($qsSurvey) {
                        $query->whereHas('participations', function ($q) use ($qsSurvey) {
                            $q->where('qs_survey_id', $qsSurvey->id)
                              ->where('status', 'completed');
                        });
                    },
                    'academics as in_progress_responses' => function ($query) use ($qsSurvey) {
                        $query->whereHas('participations', function ($q) use ($qsSurvey) {
                            $q->where('qs_survey_id', $qsSurvey->id)
                              ->where('status', 'in_progress');
                        });
                    },
                ])
                ->with(['rankings.provider']);

            // Apply country filter if selected
            if ($selectedPlanCountry) {
                $query->where('country', $selectedPlanCountry->country_code);
            }

            $universitiesWithResponses = $query->get()
                ->map(function ($uni) use ($plan) {
                    // Check if university is in the plan
                    $planUni = $plan->universities()->where('university_id', $uni->id)->first();
                    $uni->is_in_plan = $planUni !== null;
                    $uni->plan_country_name = $planUni?->planCountry?->country_name;
                    return $uni;
                })
                ->sortByDesc('total_responses')
                ->values();
        }

        return view('qs-surveys.plan.universities', compact(
            'qsSurvey',
            'plan',
            'planCountries',
            'planUniversities',
            'planUniversityIds',
            'universitiesInSurveys',
            'universitiesWithResponses',
            'selectedCountryId',
            'selectedPlanCountry',
            'search',
            'statusFilter',
            'sourceFilter'
        ));
    }

    /**
     * Search universities to add to plan.
     */
    public function searchUniversities(Request $request, QsSurvey $qsSurvey)
    {
        $plan = $qsSurvey->plan;

        if (!$plan) {
            return response()->json(['error' => 'No plan found'], 404);
        }

        $validated = $request->validate([
            'country_id' => 'required|exists:qs_plan_countries,id',
            'search' => 'nullable|string|max:255',
        ]);

        $planCountry = QsPlanCountry::findOrFail($validated['country_id']);

        if ($planCountry->qs_plan_id !== $plan->id) {
            abort(404);
        }

        // Get already added university IDs
        $existingIds = $plan->universities()->pluck('university_id')->toArray();

        // Search universities in this country
        $query = University::where('country', $planCountry->country_code)
            ->whereNotIn('id', $existingIds)
            ->withCount([
                'academics',
                'academics as previous_academics_count' => function ($query) use ($qsSurvey) {
                    $query->whereHas('participations', function($q) use ($qsSurvey) {
                        $q->whereHas('survey', function($subQ) use ($qsSurvey) {
                            $subQ->where('year', '<', $qsSurvey->year);
                        });
                    });
                }
            ]);

        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$validated['search']}%");
        }

        $universities = $query->orderBy('name')
            ->limit(50)
            ->get()
            ->map(function ($university) {
                $qsRanking = $university->getLatestRanking('qs');
                return [
                    'id' => $university->id,
                    'name' => $university->name,
                    'city' => $university->city,
                    'qs_ranking' => $qsRanking?->world_ranking,
                    'academics_count' => $university->academics_count,
                    'previous_academics_count' => $university->previous_academics_count,
                    'data_completeness' => $university->data_completeness,
                ];
            });

        return response()->json($universities);
    }

    /**
     * Add a university to the plan.
     */
    public function addUniversity(Request $request, QsSurvey $qsSurvey)
    {
        $plan = $qsSurvey->plan;

        if (!$plan) {
            return redirect()->route('qs-surveys.plan.show', $qsSurvey);
        }

        $validated = $request->validate([
            'country_id' => 'required|exists:qs_plan_countries,id',
            'university_id' => [
                'required',
                'exists:universities,id',
                Rule::unique('qs_plan_universities')->where(function ($query) use ($plan) {
                    return $query->where('qs_plan_id', $plan->id);
                }),
            ],
            'notes' => 'nullable|string',
        ]);

        $planCountry = QsPlanCountry::findOrFail($validated['country_id']);

        if ($planCountry->qs_plan_id !== $plan->id) {
            abort(404);
        }

        QsPlanUniversity::create([
            'qs_plan_id' => $plan->id,
            'qs_plan_country_id' => $planCountry->id,
            'university_id' => $validated['university_id'],
            'notes' => $validated['notes'] ?? null,
            'source' => QsPlanUniversity::SOURCE_SEARCH_ADDED,
            'is_preselected' => false,
        ]);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'University added to plan.']);
        }

        return back()->with('success', 'University added to plan.');
    }

    /**
     * Update a university's notes.
     */
    public function updateUniversity(Request $request, QsSurvey $qsSurvey, QsPlanUniversity $university)
    {
        $plan = $qsSurvey->plan;

        if (!$plan || $university->qs_plan_id !== $plan->id) {
            abort(404);
        }

        $validated = $request->validate([
            'notes' => 'nullable|string',
        ]);

        $university->update($validated);

        return back()->with('success', 'University notes updated.');
    }

    /**
     * Remove a university from the plan.
     */
    public function removeUniversity(QsSurvey $qsSurvey, QsPlanUniversity $university)
    {
        $plan = $qsSurvey->plan;

        if (!$plan || $university->qs_plan_id !== $plan->id) {
            abort(404);
        }

        $university->delete();

        return back()->with('success', 'University removed from plan.');
    }

    // =========================================================================
    // Progress Dashboard
    // =========================================================================

    /**
     * Show progress dashboard.
     */
    public function progress(QsSurvey $qsSurvey)
    {
        $plan = $qsSurvey->plan;

        if (!$plan) {
            return redirect()->route('qs-surveys.plan.show', $qsSurvey);
        }

        $plan->load(['regions.countries.universities']);

        $progressByRegion = $plan->getProgressByRegion();
        $totalProgress = $plan->calculateProgress();
        $totalTarget = $plan->total_target_quota;

        // Get progress by country
        $progressByCountry = [];
        foreach ($plan->countries as $country) {
            $progress = $country->calculateProgress();
            $progressByCountry[$country->id] = [
                'country' => $country,
                'target' => $country->target_quota,
                'progress' => $progress,
                'percentage' => $country->target_quota > 0 ? round(($progress / $country->target_quota) * 100, 1) : 0,
                'university_count' => $country->universities()->count(),
            ];
        }

        return view('qs-surveys.plan.progress', compact(
            'qsSurvey',
            'plan',
            'progressByRegion',
            'progressByCountry',
            'totalProgress',
            'totalTarget'
        ));
    }

    /**
     * Update plan notes via AJAX.
     */
    public function updateNotes(Request $request, QsSurvey $qsSurvey)
    {
        $plan = $qsSurvey->plan;

        if (!$plan) {
            return response()->json(['error' => 'No plan found'], 404);
        }

        $validated = $request->validate([
            'notes' => 'nullable|string',
        ]);

        $plan->update(['notes' => $validated['notes']]);

        return response()->json(['success' => true]);
    }
}
