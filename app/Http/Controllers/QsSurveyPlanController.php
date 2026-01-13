<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\QsPlan;
use App\Models\QsPlanCountry;
use App\Models\QsPlanRegion;
use App\Models\QsPlanUniversity;
use App\Models\QsSurvey;
use App\Models\SubjectCategory;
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
                    
                    // If no plan_country_name, look up country name from Country model
                    if (!$uni->plan_country_name && $uni->country) {
                        $country = Country::where('code', $uni->country)->first();
                        $uni->plan_country_name = $country?->name ?? $uni->country;
                    }
                    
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
    // University Finder (Advanced Search with Bulk Add)
    // =========================================================================

    /**
     * Show the University Finder page.
     */
    public function universityFinder(Request $request, QsSurvey $qsSurvey)
    {
        $plan = $qsSurvey->plan;

        if (!$plan) {
            return redirect()->route('qs-surveys.plan.show', $qsSurvey)
                ->with('error', 'Please initialize a plan first.');
        }

        // Load plan countries for the filter dropdown
        $planCountries = $plan->countries()->with('region')->get();

        // Get country codes for filtering
        $planCountryCodes = $planCountries->pluck('country_code')->toArray();

        // Get subjects grouped by category for dropdown
        $subjectCategories = SubjectCategory::active()
            ->ordered()
            ->with(['subjects' => fn($q) => $q->active()->ordered()])
            ->get();

        // Get university types from existing universities in plan countries
        $universityTypes = University::whereIn('country', $planCountryCodes)
            ->whereNotNull('type')
            ->where('type', '!=', '')
            ->distinct()
            ->pluck('type')
            ->sort()
            ->values();

        // Get IDs already in plan (to exclude from results)
        $existingUniversityIds = $plan->universities()->pluck('university_id')->toArray();

        // Check if a specific country is pre-selected (locked filter)
        $lockedCountryId = $request->get('country_id');
        $lockedPlanCountry = null;
        if ($lockedCountryId) {
            $lockedPlanCountry = $planCountries->firstWhere('id', $lockedCountryId);
        }

        return view('qs-surveys.plan.university-finder', compact(
            'qsSurvey',
            'plan',
            'planCountries',
            'subjectCategories',
            'universityTypes',
            'existingUniversityIds',
            'lockedPlanCountry'
        ));
    }

    /**
     * Search universities for the finder (AJAX endpoint).
     */
    public function searchUniversitiesForFinder(Request $request, QsSurvey $qsSurvey)
    {
        $plan = $qsSurvey->plan;

        if (!$plan) {
            return response()->json(['error' => 'Plan not found'], 404);
        }

        $validated = $request->validate([
            'countries' => 'nullable|array',
            'countries.*' => 'exists:qs_plan_countries,id',
            'ranking_min' => 'nullable|integer|min:1',
            'ranking_max' => 'nullable|integer|min:1',
            'include_unranked' => 'nullable',
            'subjects' => 'nullable|array',
            'subjects.*' => 'exists:subjects,id',
            'data_completeness' => 'nullable|array',
            'data_completeness.*' => 'in:complete,partial,basic,minimal',
            'academics_min' => 'nullable|integer|min:0',
            'academics_max' => 'nullable|integer|min:0',
            'type' => 'nullable|string',
            'search' => 'nullable|string|max:255',
            'in_plan' => 'nullable|in:yes,no,all',
            'previous_surveys' => 'nullable|in:yes,no,all',
            'sort_by' => 'nullable|in:name,qs_ranking,academics_count,data_completeness,country',
            'sort_dir' => 'nullable|in:asc,desc',
            'per_page' => 'nullable|integer|min:10|max:100',
            'page' => 'nullable|integer|min:1',
        ]);

        // Get plan country codes to filter by
        $planCountries = $plan->countries;

        // If specific countries selected, filter to those
        if (!empty($validated['countries'])) {
            $selectedCountries = $planCountries->whereIn('id', $validated['countries']);
            $countryCodes = $selectedCountries->pluck('country_code')->toArray();
        } else {
            $countryCodes = $planCountries->pluck('country_code')->toArray();
        }

        // If no plan countries, return empty
        if (empty($countryCodes)) {
            return response()->json([
                'universities' => [],
                'pagination' => [
                    'total' => 0,
                    'per_page' => 50,
                    'current_page' => 1,
                    'last_page' => 1,
                ],
            ]);
        }

        // Get IDs already in plan
        $existingIds = $plan->universities()->pluck('university_id')->toArray();

        // Get previous survey years for universities based on academic participation
        // This gets years from surveys where academics from each university participated
        $previousSurveyYearsQuery = DB::table('qs_survey_participations')
            ->join('qs_surveys', 'qs_survey_participations.qs_survey_id', '=', 'qs_surveys.id')
            ->join('academics', function ($join) {
                $join->on('qs_survey_participations.participant_id', '=', 'academics.id')
                    ->where('qs_survey_participations.participant_type', '=', 'App\\Models\\Academic');
            })
            ->where('qs_surveys.id', '!=', $qsSurvey->id) // Exclude current survey
            ->whereNotNull('qs_surveys.year')
            ->whereNotNull('academics.university_id')
            ->select(
                'academics.university_id as university_id',
                'qs_surveys.year as year'
            )
            ->distinct()
            ->get();

        $previousSurveyYears = $previousSurveyYearsQuery
            ->groupBy('university_id')
            ->map(function ($items) {
                return $items->pluck('year')
                    ->unique()
                    ->sortDesc()
                    ->values()
                    ->map(fn($year) => (int) $year) // Ensure years are integers
                    ->toArray();
            })
            ->toArray();

        // Build query
        $query = University::query()
            ->whereIn('country', $countryCodes)
            ->withCount('academics')
            ->with('subjects');

        // Text search
        if (!empty($validated['search'])) {
            $query->search($validated['search']);
        }

        // Data completeness filter
        if (!empty($validated['data_completeness'])) {
            $query->whereIn('data_completeness', $validated['data_completeness']);
        }

        // University type filter
        if (!empty($validated['type'])) {
            $query->where('type', $validated['type']);
        }

        // Subject filter
        if (!empty($validated['subjects'])) {
            $query->whereHas('subjects', function ($q) use ($validated) {
                $q->whereIn('subjects.id', $validated['subjects']);
            });
        }

        // In Plan filter
        if (!empty($validated['in_plan'])) {
            if ($validated['in_plan'] === 'yes') {
                $query->whereIn('id', $existingIds);
            } elseif ($validated['in_plan'] === 'no') {
                $query->whereNotIn('id', $existingIds);
            }
        }

        // Previous Surveys filter
        if (!empty($validated['previous_surveys'])) {
            $previousUniversityIds = array_keys($previousSurveyYears);
            if ($validated['previous_surveys'] === 'yes') {
                $query->whereIn('id', $previousUniversityIds);
            } elseif ($validated['previous_surveys'] === 'no') {
                if (!empty($previousUniversityIds)) {
                    $query->whereNotIn('id', $previousUniversityIds);
                }
            }
        }

        // QS Ranking filter (requires subquery)
        $hasRankingFilter = !empty($validated['ranking_min']) || !empty($validated['ranking_max']);
        $includeUnranked = filter_var($validated['include_unranked'] ?? true, FILTER_VALIDATE_BOOLEAN);

        if ($hasRankingFilter || !$includeUnranked) {
            // Add a subquery to get the QS ranking
            $query->addSelect([
                'qs_ranking' => DB::table('university_rankings')
                    ->selectRaw('MIN(world_ranking)')
                    ->whereColumn('university_rankings.university_id', 'universities.id')
                    ->whereExists(function ($q) {
                        $q->select(DB::raw(1))
                            ->from('ranking_providers')
                            ->whereColumn('ranking_providers.id', 'university_rankings.ranking_provider_id')
                            ->where('ranking_providers.code', 'qs');
                    })
                    ->limit(1)
            ]);

            if (!empty($validated['ranking_min'])) {
                $query->having('qs_ranking', '>=', $validated['ranking_min']);
            }
            if (!empty($validated['ranking_max'])) {
                $query->having('qs_ranking', '<=', $validated['ranking_max']);
            }
            if (!$includeUnranked && !$hasRankingFilter) {
                $query->havingNotNull('qs_ranking');
            }
        }

        // Sorting
        $sortBy = $validated['sort_by'] ?? 'name';
        $sortDir = $validated['sort_dir'] ?? 'asc';

        if ($sortBy === 'qs_ranking') {
            // Need to add qs_ranking if not already added
            if (!$hasRankingFilter && $includeUnranked) {
                $query->addSelect([
                    'qs_ranking' => DB::table('university_rankings')
                        ->selectRaw('MIN(world_ranking)')
                        ->whereColumn('university_rankings.university_id', 'universities.id')
                        ->whereExists(function ($q) {
                            $q->select(DB::raw(1))
                                ->from('ranking_providers')
                                ->whereColumn('ranking_providers.id', 'university_rankings.ranking_provider_id')
                                ->where('ranking_providers.code', 'qs');
                        })
                        ->limit(1)
                ]);
            }
            $query->orderByRaw('qs_ranking IS NULL, qs_ranking ' . $sortDir);
        } elseif ($sortBy === 'academics_count') {
            $query->orderBy('academics_count', $sortDir);
        } else {
            $query->orderBy($sortBy, $sortDir);
        }

        // Paginate
        $perPage = $validated['per_page'] ?? 50;
        $universities = $query->paginate($perPage);

        // Build country lookup for plan_country_id
        $countryLookup = $planCountries->keyBy('country_code');

        // Transform results
        $results = $universities->getCollection()->map(function ($uni) use ($countryLookup, $existingIds, $previousSurveyYears) {
            $planCountry = $countryLookup[$uni->country] ?? null;
            $qsRanking = $uni->qs_ranking ?? $uni->getLatestRanking('qs')?->world_ranking;

            return [
                'id' => $uni->id,
                'name' => $uni->name,
                'country' => $uni->country,
                'country_name' => $planCountry?->country_name ?? $uni->country,
                'city' => $uni->city,
                'website_url' => $uni->website_url,
                'qs_ranking' => $qsRanking,
                'subjects' => $uni->subjects->pluck('name')->take(5)->toArray(),
                'academics_count' => $uni->academics_count,
                'data_completeness' => $uni->data_completeness,
                'type' => $uni->type,
                'plan_country_id' => $planCountry?->id,
                'in_plan' => in_array($uni->id, $existingIds),
                'previous_survey_years' => $previousSurveyYears[$uni->id] ?? [],
            ];
        });

        return response()->json([
            'universities' => $results,
            'pagination' => [
                'total' => $universities->total(),
                'per_page' => $universities->perPage(),
                'current_page' => $universities->currentPage(),
                'last_page' => $universities->lastPage(),
            ],
        ]);
    }

    /**
     * Bulk add universities to the plan.
     */
    public function bulkAddUniversities(Request $request, QsSurvey $qsSurvey)
    {
        $plan = $qsSurvey->plan;

        if (!$plan) {
            return response()->json(['error' => 'Plan not found'], 404);
        }

        $validated = $request->validate([
            'university_ids' => 'required|array|min:1',
            'university_ids.*' => 'exists:universities,id',
        ]);

        // Get existing IDs to prevent duplicates
        $existingIds = $plan->universities()->pluck('university_id')->toArray();

        // Filter out already added universities
        $newIds = array_diff($validated['university_ids'], $existingIds);

        if (empty($newIds)) {
            return response()->json([
                'success' => false,
                'message' => 'All selected universities are already in the plan.',
                'added_count' => 0,
            ]);
        }

        // Get universities with their countries
        $universities = University::whereIn('id', $newIds)->get();

        // Get plan countries lookup
        $planCountries = $plan->countries->keyBy('country_code');

        $addedCount = 0;
        $skippedCount = 0;

        foreach ($universities as $uni) {
            $planCountry = $planCountries[$uni->country] ?? null;

            if (!$planCountry) {
                // Country not in plan, skip
                $skippedCount++;
                continue;
            }

            QsPlanUniversity::create([
                'qs_plan_id' => $plan->id,
                'qs_plan_country_id' => $planCountry->id,
                'university_id' => $uni->id,
                'source' => 'finder',
            ]);

            $addedCount++;
        }

        return response()->json([
            'success' => true,
            'message' => "Added {$addedCount} " . Str::plural('university', $addedCount) . " to the plan.",
            'added_count' => $addedCount,
            'skipped_count' => $skippedCount,
        ]);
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

    // =========================================================================
    // Generate Academics (AI-generated voter academics for spotlights)
    // =========================================================================

    /**
     * Show the Generate Academics page.
     */
    public function generateAcademics(QsSurvey $qsSurvey)
    {
        $plan = $qsSurvey->plan;

        if (!$plan) {
            return redirect()->route('qs-surveys.plan.show', $qsSurvey)
                ->with('error', 'Please initialize a plan first.');
        }

        // Get active Academic spotlights for this survey
        $spotlights = $qsSurvey->spotlightUniversities()
            ->active()
            ->forAcademics()
            ->with('university')
            ->get();

        // Check blocking conditions
        $blockReason = null;
        if ($spotlights->isEmpty()) {
            $blockReason = 'No active academic spotlights configured for this survey. Add spotlights first.';
        } elseif ($plan->countries()->count() === 0) {
            $blockReason = 'No countries in the plan. Add countries first.';
        } elseif ($plan->universities()->count() === 0) {
            $blockReason = 'No universities in the plan. Add universities first.';
        }

        // Check if spotlights have subjects
        $spotlightSubjects = $this->getSpotlightSubjectsPool($spotlights);
        if (!$blockReason && empty($spotlightSubjects)) {
            $blockReason = 'Spotlight universities have no subjects tagged. Add subjects to spotlight universities first.';
        }

        // Get plan countries with university counts and generated academics count
        $spotlightIds = $spotlights->pluck('id')->toArray();
        $planCountries = $plan->countries()
            ->with('region')
            ->withCount('universities')
            ->get()
            ->map(function ($country) use ($spotlights, $spotlightIds) {
                // Check if this country has any spotlight universities
                $spotlightCountries = $spotlights->pluck('university.country')->unique()->toArray();
                $country->is_spotlight_country = in_array($country->country_code, $spotlightCountries);
                $country->vote_type = $country->is_spotlight_country ? 'domestic' : 'international';
                
                // Get count of generated academics for this country (from universities in this country)
                // Count all AI-generated voters, whether or not they have a spotlight_id set
                $universityIds = $country->universities()->pluck('university_id')->toArray();
                $country->generated_count = \App\Models\Academic::generatedVoters()
                    ->whereIn('university_id', $universityIds)
                    ->count();
                
                return $country;
            });

        // Get spotlight university IDs (to exclude from voter selection)
        $spotlightUniversityIds = $spotlights->pluck('university_id')->toArray();

        // Calculate stats for the header
        $stats = $this->getGeneratedAcademicsStats($qsSurvey, $spotlights);

        // Get name availability by country
        $nameAvailability = \App\Models\PersonName::getCountByCountry();
        
        // Get enabled AI models for model selector
        $rawModels = \App\Models\AppSetting::getValue('enabled_ai_models', []);
        if (is_string($rawModels)) {
            $rawModels = json_decode($rawModels, true) ?? [];
        }
        // Format models as id => name for the dropdown
        $enabledModels = [];
        foreach ($rawModels as $key => $model) {
            if (is_array($model) && isset($model['id'])) {
                $enabledModels[$model['id']] = $model['name'] ?? $model['id'];
            } elseif (is_string($model)) {
                $enabledModels[$key] = $model;
            }
        }
        // Get saved/default model (from settings, first enabled, or fallback)
        $savedModel = \App\Models\AppSetting::getValue('generate_academics_model');
        $defaultModel = $savedModel && isset($enabledModels[$savedModel]) 
            ? $savedModel 
            : (!empty($enabledModels) ? array_key_first($enabledModels) : 'google/gemini-2.0-flash-001');

        // Prepare university data for JavaScript (avoid complex closures in Blade)
        $planUniversitiesData = $plan->universities()->with('university')->get()
            ->filter(fn($pu) => $pu->university !== null) // Skip if university was deleted
            ->map(function ($pu) use ($spotlightUniversityIds) {
                return [
                    'id' => $pu->university->id,
                    'name' => $pu->university->name,
                    'city' => $pu->university->city,
                    'country' => $pu->university->country,
                    'qsRank' => $pu->university->getLatestRanking('qs')?->world_ranking,
                    'academicsCount' => $pu->university->academics()->count(),
                    'generatedCount' => $pu->university->academics()->generatedVoters()->count(),
                    'hasSubjects' => $pu->university->subjects()->count() > 0,
                    'isSpotlight' => in_array($pu->university->id, $spotlightUniversityIds),
                ];
            })->values();

        return view('qs-surveys.plan.generate-academics', compact(
            'qsSurvey',
            'plan',
            'spotlights',
            'spotlightSubjects',
            'planCountries',
            'spotlightUniversityIds',
            'blockReason',
            'stats',
            'nameAvailability',
            'planUniversitiesData',
            'enabledModels',
            'defaultModel'
        ));
    }

    /**
     * Generate an academic profile via AI (AJAX).
     */
    public function generateAcademicProfile(Request $request, QsSurvey $qsSurvey)
    {
        $plan = $qsSurvey->plan;

        if (!$plan) {
            return response()->json(['error' => 'Plan not found'], 404);
        }

        $validated = $request->validate([
            'university_id' => 'required|exists:universities,id',
            'model_id' => 'nullable|string',
        ]);

        $university = University::findOrFail($validated['university_id']);
        $modelId = $validated['model_id'] ?? null;
        
        // Save selected model for future use
        if ($modelId) {
            \App\Models\AppSetting::setValue('generate_academics_model', $modelId, [
                'type' => 'string',
                'group' => 'ai',
                'label' => 'Generate Academics Model',
            ]);
        }

        try {
            // Get spotlight subjects pool
            $spotlights = $qsSurvey->spotlightUniversities()
                ->active()
                ->forAcademics()
                ->with('university.subjects')
                ->get();

            $subjectsPool = $this->getSpotlightSubjectsPool($spotlights);

            if (empty($subjectsPool)) {
                return response()->json([
                    'error' => 'No subjects found in spotlight universities. Add subjects to spotlights first.'
                ], 400);
            }

            // Check name availability for this country
            $nameCount = \App\Models\PersonName::active()
                ->byCountry($university->country)
                ->count();

            if ($nameCount === 0) {
                return response()->json([
                    'error' => "No names in database for country {$university->country}. Add names first."
                ], 400);
            }

            // Pick random subjects from the pool (1-2 subjects)
            $subjectCount = count($subjectsPool);
            if ($subjectCount === 1) {
                $selectedSubjects = $subjectsPool;
            } elseif ($subjectCount === 2) {
                $selectedSubjects = $subjectsPool;
                shuffle($selectedSubjects);
            } else {
                $keys = array_rand($subjectsPool, min(2, $subjectCount));
                $selectedSubjects = is_array($keys) 
                    ? array_map(fn($k) => $subjectsPool[$k], $keys) 
                    : [$subjectsPool[$keys]];
            }
            // Use the AcademicGeneratorService with subjects as INPUT
            $generatorService = app(\App\Services\AcademicGeneratorService::class);
            
            $generated = $generatorService->generate(
                $university,
                null,            // subject area (deprecated, using subjects array instead)
                'qs_optimized',  // seniority level for max vote weight
                $modelId,        // use selected model or default
                true,            // use name database
                $selectedSubjects // subjects as INPUT - AI will generate consistent dept/job_title
            );
            
            // Store the model used for display
            $generated['model_used'] = $modelId ?: 'default';

            // Set subjects from spotlight (these are INPUT, not AI-generated)
            $generated['broad_subject_categories'] = $this->getBroadCategoriesForSubjects($selectedSubjects);
            $generated['specific_subject_1'] = $selectedSubjects[0] ?? null;
            $generated['specific_subject_2'] = $selectedSubjects[1] ?? null;
            
            // Force QS-optimized values
            $generated['regional_knowledge_main'] = 'all_regions';
            $generated['regional_knowledge_sub'] = 'all_regions';
            $generated['research'] = true;
            $generated['teaching'] = true;
            // Add realistic variation to education_level_focus
            $educationLevels = ['undergraduate', 'masters', 'doctoral', 'all'];
            $weights = [15, 35, 30, 20]; // Weighted distribution: masters/doctoral more common for senior academics
            if (empty($generated['education_level_focus']) || $generated['education_level_focus'] === 'all') {
                // Weighted random selection
                $rand = rand(1, array_sum($weights));
                $cumulative = 0;
                foreach ($educationLevels as $i => $level) {
                    $cumulative += $weights[$i];
                    if ($rand <= $cumulative) {
                        $generated['education_level_focus'] = $level;
                        break;
                    }
                }
            }
            
            // Auto-select sub-specializations for subjects that have them
            $generated['subject_sub_specializations'] = $this->autoSelectSubSpecializations(
                $generated['specific_subject_1'] ?? null,
                $generated['specific_subject_2'] ?? null
            );
            
            // Add realistic variation to years (±3 years from AI suggestion, staying in 12-25 range)
            $baseYears = $generated['years_in_academia'] ?? rand(15, 22);
            $variation = rand(-3, 3);
            $generated['years_in_academia'] = max(12, min(25, $baseYears + $variation));

            // Add metadata
            $generated['university_id'] = $university->id;
            $generated['university_name'] = $university->name;
            $generated['country'] = $university->country;
            
            // Pick a random spotlight to associate this voter with
            $randomSpotlight = $spotlights->random();
            $generated['spotlight_id'] = $randomSpotlight->id;
            $generated['spotlight_university_name'] = $randomSpotlight->university->name ?? 'Unknown';
            
            // Determine vote type
            $spotlightCountries = $spotlights->pluck('university.country')->unique()->toArray();
            $generated['vote_type'] = in_array($university->country, $spotlightCountries) ? 'domestic' : 'international';

            // Check for existing academics with same name at this university
            $existingCount = \App\Models\Academic::where('university_id', $university->id)
                ->where('given_name', $generated['given_name'])
                ->where('family_name', $generated['family_name'])
                ->count();

            if ($existingCount > 0) {
                $generated['duplicate_warning'] = true;
            }

            // Get count of generated academics at this university (name exhaustion warning)
            $generatedAtUni = \App\Models\Academic::generatedVoters()
                ->where('university_id', $university->id)
                ->count();
            
            if ($generatedAtUni >= 50) {
                $generated['name_exhaustion_warning'] = true;
                $generated['generated_count_at_university'] = $generatedAtUni;
            }

            return response()->json([
                'success' => true,
                'data' => $generated,
            ]);

        } catch (\Exception $e) {
            \Log::error('Academic generation failed', [
                'university_id' => $university->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'error' => 'AI generation failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a generated academic (AJAX).
     */
    public function storeGeneratedAcademic(Request $request, QsSurvey $qsSurvey)
    {
        try {
            $plan = $qsSurvey->plan;

            if (!$plan) {
                return response()->json(['error' => 'Plan not found'], 404);
            }

            $validated = $request->validate([
                'university_id' => 'required|exists:universities,id',
                'given_name' => 'required|string|max:255',
                'family_name' => 'required|string|max:255',
                'gender' => 'required|in:male,female,other,prefer_not_to_say',
                'country' => 'required|string|size:2',
                'job_classification' => 'nullable|string',
                'job_title' => 'nullable|string|max:255',
                'department' => 'nullable|string|max:255',
                'years_in_academia' => 'required|integer|min:0|max:70',
                'regional_knowledge_main' => 'nullable|string',
                'broad_subject_categories' => 'nullable',
                'specific_subject_1' => 'nullable|string',
                'specific_subject_2' => 'nullable|string',
                'spotlight_id' => 'nullable',
                'research' => 'nullable',
                'teaching' => 'nullable',
                'education_level_focus' => 'nullable|string',
                'subject_sub_specializations' => 'nullable|array',
            ]);

            // Check for duplicate
            $existing = \App\Models\Academic::where('university_id', $validated['university_id'])
                ->where('given_name', $validated['given_name'])
                ->where('family_name', $validated['family_name'])
                ->first();

            if ($existing) {
                return response()->json([
                    'error' => 'An academic with this name already exists at this university.',
                    'duplicate' => true,
                ], 422);
            }

            // Get spotlight ID if valid
            $spotlightId = null;
            if (!empty($validated['spotlight_id']) && is_numeric($validated['spotlight_id'])) {
                $spotlightId = (int) $validated['spotlight_id'];
            }

            $academic = \App\Models\Academic::create([
                'given_name' => $validated['given_name'],
                'family_name' => $validated['family_name'],
                'gender' => $validated['gender'],
                'country' => $validated['country'],
                'university_id' => $validated['university_id'],
                'generated_for_spotlight_id' => $spotlightId,
                'job_classification' => $validated['job_classification'] ?? null,
                'job_title' => $validated['job_title'] ?? null,
                'department' => $validated['department'] ?? null,
                'years_in_academia' => $validated['years_in_academia'],
                'regional_knowledge_main' => $validated['regional_knowledge_main'] ?? 'all_regions',
                'regional_knowledge_sub' => 'all_regions',
                'broad_subject_categories' => is_array($validated['broad_subject_categories'] ?? null) ? $validated['broad_subject_categories'] : [],
                'specific_subject_1' => $validated['specific_subject_1'] ?? null,
                'specific_subject_2' => $validated['specific_subject_2'] ?? null,
                'subject_sub_specializations' => $validated['subject_sub_specializations'] ?? [],
                'research' => filter_var($validated['research'] ?? true, FILTER_VALIDATE_BOOLEAN),
                'teaching' => filter_var($validated['teaching'] ?? true, FILTER_VALIDATE_BOOLEAN),
                'education_level_focus' => $validated['education_level_focus'] ?? null,
                'status' => 'active',
                'consent_status' => 'consent_given',
                'source_recruitment_method' => 'ai_generated_voter',
            ]);

            return response()->json([
                'success' => true,
                'message' => "Academic {$academic->full_name} created successfully.",
                'academic_id' => $academic->id,
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'error' => 'Validation failed: ' . implode(', ', $e->validator->errors()->all()),
            ], 422);
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() === '23000') {
                return response()->json([
                    'error' => 'An academic with this name already exists at this university.',
                    'duplicate' => true,
                ], 422);
            }
            return response()->json([
                'error' => 'Database error: ' . $e->getMessage(),
            ], 500);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Save failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get union of all subjects from spotlight universities.
     */
    protected function getSpotlightSubjectsPool($spotlights): array
    {
        $subjects = [];

        foreach ($spotlights as $spotlight) {
            if ($spotlight->university && $spotlight->university->subjects) {
                foreach ($spotlight->university->subjects as $subject) {
                    $subjects[$subject->slug] = $subject->slug;
                }
            }
        }

        return array_values($subjects);
    }

    /**
     * Get broad categories for given specific subjects.
     */
    protected function getBroadCategoriesForSubjects(array $subjectSlugs): array
    {
        $options = academic_options();
        $specificSubjectsByCategory = $options['specific_subjects_by_category'] ?? [];
        
        $broadCategories = [];
        
        foreach ($subjectSlugs as $slug) {
            foreach ($specificSubjectsByCategory as $category => $subjects) {
                if (isset($subjects[$slug])) {
                    $broadCategories[$category] = $category;
                    break;
                }
            }
        }

        return array_values($broadCategories);
    }

    /**
     * Auto-select sub-specializations for subjects that have them.
     * Returns an array keyed by subject slug with selected sub-specializations.
     */
    protected function autoSelectSubSpecializations(?string $subject1, ?string $subject2): array
    {
        $subSpecializations = config('academic_options.subject_sub_specializations', []);
        $result = [];

        foreach ([$subject1, $subject2] as $subject) {
            if (!$subject || !isset($subSpecializations[$subject])) {
                continue;
            }

            $options = $subSpecializations[$subject];
            // Remove 'none' and 'other' from random selection
            unset($options['none'], $options['other']);
            
            if (empty($options)) {
                continue;
            }

            $keys = array_keys($options);
            // Select 1-3 random sub-specializations
            $count = min(rand(1, 3), count($keys));
            $selectedKeys = array_rand(array_flip($keys), $count);
            
            // Ensure it's always an array
            if (!is_array($selectedKeys)) {
                $selectedKeys = [$selectedKeys];
            }

            $result[$subject] = $selectedKeys;
        }

        return $result;
    }

    /**
     * Get statistics for generated academics.
     */
    protected function getGeneratedAcademicsStats(QsSurvey $qsSurvey, $spotlights): array
    {
        $spotlightIds = $spotlights->pluck('id')->toArray();
        $spotlightCountries = $spotlights->pluck('university.country')->unique()->toArray();

        // Get all generated voters from universities in the plan
        // Count all AI-generated voters, whether or not they have a spotlight_id set
        $plan = $qsSurvey->plan;
        $planUniversityIds = $plan ? $plan->universities()->pluck('university_id')->toArray() : [];
        $generatedVoters = \App\Models\Academic::generatedVoters()
            ->whereIn('university_id', $planUniversityIds)
            ->get();

        $total = $generatedVoters->count();
        
        // Count domestic vs international
        $domestic = $generatedVoters->filter(function ($academic) use ($spotlightCountries) {
            return in_array($academic->country, $spotlightCountries);
        })->count();
        
        $international = $total - $domestic;

        // Count unique universities
        $universities = $generatedVoters->pluck('university_id')->unique()->count();

        // Get total target quota from plan countries
        $plan = $qsSurvey->plan;
        $totalTarget = $plan ? $plan->countries()->sum('target_quota') : 0;

        return [
            'total' => $total,
            'domestic' => $domestic,
            'international' => $international,
            'domestic_percentage' => $total > 0 ? round(($domestic / $total) * 100) : 0,
            'international_percentage' => $total > 0 ? round(($international / $total) * 100) : 0,
            'universities' => $universities,
            'spotlights' => $spotlights->count(),
            'total_target' => $totalTarget,
            'target_percentage' => $totalTarget > 0 ? min(100, round(($total / $totalTarget) * 100)) : 0,
        ];
    }
}
