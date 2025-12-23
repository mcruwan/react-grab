<?php

namespace App\Http\Controllers;

use App\Models\Academic;
use App\Models\Country;
use App\Models\QsPlan;
use App\Models\QsPlanCountry;
use App\Models\QsPlanRegion;
use App\Models\QsPlanUniversity;
use App\Models\QsSurvey;
use App\Models\University;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class QsPlanController extends Controller
{
    /**
     * Display a listing of plans.
     */
    public function index(Request $request)
    {
        $plans = QsPlan::query()
            ->with('survey')
            ->withCount(['regions', 'countries', 'universities'])
            ->get()
            ->groupBy(fn($plan) => $plan->survey->year ?? 'Unknown');

        // Sort by year descending
        $plans = $plans->sortKeysDesc();

        return view('qs-plans.index', compact('plans'));
    }

    /**
     * Show the form for creating a new plan.
     */
    public function create(Request $request)
    {
        // Get surveys that don't have plans yet
        $availableSurveys = QsSurvey::query()
            ->whereDoesntHave('plan')
            ->orderByDesc('year')
            ->orderBy('type')
            ->get();

        // Get existing plans for copy feature
        $existingPlans = QsPlan::with('survey')
            ->get()
            ->sortByDesc(fn($p) => $p->survey->year ?? 0);

        return view('qs-plans.create', compact('availableSurveys', 'existingPlans'));
    }

    /**
     * Store a newly created plan.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'qs_survey_id' => [
                'required',
                'exists:qs_surveys,id',
                Rule::unique('qs_plans', 'qs_survey_id'), // Ensure one plan per survey
            ],
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'notes' => 'nullable|string',
            'copy_from_id' => 'nullable|exists:qs_plans,id',
        ]);

        $survey = QsSurvey::findOrFail($validated['qs_survey_id']);

        if ($request->filled('copy_from_id')) {
            $sourcePlan = QsPlan::findOrFail($validated['copy_from_id']);
            $plan = $sourcePlan->copyToSurvey($survey, $validated['name']);

            if ($request->filled('description')) {
                $plan->description = $validated['description'];
            }
            if ($request->filled('notes')) {
                $plan->notes .= "\n\n" . $validated['notes'];
            }
            $plan->save();
        } else {
            $plan = QsPlan::create([
                'qs_survey_id' => $validated['qs_survey_id'],
                'name' => $validated['name'],
                'status' => 'draft',
                'description' => $validated['description'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);
        }

        return redirect()->route('qs-plans.show', $plan)
            ->with('success', 'Plan created successfully.');
    }

    /**
     * Display the specified plan (overview).
     */
    public function show(QsPlan $qsPlan)
    {
        $qsPlan->load(['survey', 'regions.countries.universities.university', 'copiedFrom.survey']);

        $progressByRegion = $qsPlan->getProgressByRegion();
        $totalProgress = $qsPlan->calculateProgress();
        $universitiesInSurveys = $qsPlan->getUniversitiesInSurveys();

        return view('qs-plans.show', compact('qsPlan', 'progressByRegion', 'totalProgress', 'universitiesInSurveys'));
    }

    /**
     * Show the form for editing the plan.
     */
    public function edit(QsPlan $qsPlan)
    {
        $qsPlan->load('survey');
        return view('qs-plans.edit', compact('qsPlan'));
    }

    /**
     * Update the specified plan.
     */
    public function update(Request $request, QsPlan $qsPlan)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required|in:draft,active,completed',
            'description' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $qsPlan->update($validated);

        return redirect()->route('qs-plans.show', $qsPlan)
            ->with('success', 'Plan updated successfully.');
    }

    /**
     * Remove the specified plan.
     */
    public function destroy(QsPlan $qsPlan)
    {
        $qsPlan->delete();

        return redirect()->route('qs-plans.index')
            ->with('success', 'Plan deleted successfully.');
    }

    // =========================================================================
    // Countries Management
    // =========================================================================

    /**
     * Show countries management page.
     */
    public function countries(QsPlan $qsPlan)
    {
        $qsPlan->load(['survey', 'regions.countries']);

        // Get all available countries from the database
        $allCountries = Country::where('is_active', true)
            ->orderBy('name')
            ->get();

        // Get countries already in the plan
        $planCountryCodes = $qsPlan->countries()->pluck('country_code')->toArray();

        // Get region configuration
        $regionsConfig = config('qs_regions.regions', []);
        $countryMapping = config('qs_regions.country_mapping', []);

        return view('qs-plans.countries.index', compact(
            'qsPlan',
            'allCountries',
            'planCountryCodes',
            'regionsConfig',
            'countryMapping'
        ));
    }

    /**
     * Add a country to the plan.
     */
    public function addCountry(Request $request, QsPlan $qsPlan)
    {
        $validated = $request->validate([
            'country_code' => [
                'required',
                'string',
                'max:10',
                Rule::unique('qs_plan_countries')->where(function ($query) use ($qsPlan) {
                    return $query->where('qs_plan_id', $qsPlan->id);
                }),
            ],
            'target_quota' => 'nullable|integer|min:0',
            'notes' => 'nullable|string',
        ]);

        // Get region for this country
        $countryMapping = config('qs_regions.country_mapping', []);
        $regionSlug = $countryMapping[$validated['country_code']] ?? 'other';

        // Find or create the region
        $region = $qsPlan->regions()->firstOrCreate(
            ['region_slug' => $regionSlug],
            ['target_quota' => 0]
        );

        // Create the country
        QsPlanCountry::create([
            'qs_plan_id' => $qsPlan->id,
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
    public function updateCountry(Request $request, QsPlan $qsPlan, QsPlanCountry $country)
    {
        if ($country->qs_plan_id !== $qsPlan->id) {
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
    public function removeCountry(QsPlan $qsPlan, QsPlanCountry $country)
    {
        if ($country->qs_plan_id !== $qsPlan->id) {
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
    public function updateRegion(Request $request, QsPlan $qsPlan, QsPlanRegion $region)
    {
        if ($region->qs_plan_id !== $qsPlan->id) {
            abort(404);
        }

        $validated = $request->validate([
            'target_quota' => 'required|integer|min:0',
            'notes' => 'nullable|string',
        ]);

        $region->update($validated);

        return back()->with('success', 'Region quota updated.');
    }

    // =========================================================================
    // Universities Management
    // =========================================================================

    /**
     * Show universities management page.
     */
    public function universities(Request $request, QsPlan $qsPlan)
    {
        $qsPlan->load(['survey', 'countries', 'universities.university']);

        // Get university IDs already in the plan
        $planUniversityIds = $qsPlan->universities()->pluck('university_id')->toArray();

        // Get university IDs in the survey
        $universitiesInSurveys = $qsPlan->getUniversitiesInSurveys();

        // Get countries in the plan
        $planCountries = $qsPlan->countries()->with('region')->get();

        // Filter by country if specified
        $selectedCountryId = $request->get('country_id');
        $search = $request->get('search');
        $statusFilter = $request->get('status', 'all'); // all, in_survey, not_in_survey

        // Build query for plan universities
        $universitiesQuery = $qsPlan->universities()
            ->with(['university.rankings.provider', 'planCountry.region']);

        if ($selectedCountryId) {
            $universitiesQuery->where('qs_plan_country_id', $selectedCountryId);
        }

        if ($search) {
            $universitiesQuery->whereHas('university', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        $planUniversities = $universitiesQuery->get();

        // Apply status filter
        if ($statusFilter === 'in_survey') {
            $planUniversities = $planUniversities->filter(fn($u) => in_array($u->university_id, $universitiesInSurveys));
        } elseif ($statusFilter === 'not_in_survey') {
            $planUniversities = $planUniversities->filter(fn($u) => !in_array($u->university_id, $universitiesInSurveys));
        }

        return view('qs-plans.universities.index', compact(
            'qsPlan',
            'planCountries',
            'planUniversities',
            'planUniversityIds',
            'universitiesInSurveys',
            'selectedCountryId',
            'search',
            'statusFilter'
        ));
    }

    /**
     * Search universities to add to plan.
     */
    public function searchUniversities(Request $request, QsPlan $qsPlan)
    {
        $validated = $request->validate([
            'country_id' => 'required|exists:qs_plan_countries,id',
            'search' => 'nullable|string|max:255',
        ]);

        $planCountry = QsPlanCountry::findOrFail($validated['country_id']);

        if ($planCountry->qs_plan_id !== $qsPlan->id) {
            abort(404);
        }

        // Get already added university IDs
        $existingIds = $qsPlan->universities()->pluck('university_id')->toArray();

        // Search universities in this country
        $query = University::where('country', $planCountry->country_code)
            ->whereNotIn('id', $existingIds)
            ->withCount('academics');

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
                    'data_completeness' => $university->data_completeness,
                ];
            });

        return response()->json($universities);
    }

    /**
     * Add a university to the plan.
     */
    public function addUniversity(Request $request, QsPlan $qsPlan)
    {
        $validated = $request->validate([
            'country_id' => 'required|exists:qs_plan_countries,id',
            'university_id' => [
                'required',
                'exists:universities,id',
                Rule::unique('qs_plan_universities')->where(function ($query) use ($qsPlan) {
                    return $query->where('qs_plan_id', $qsPlan->id);
                }),
            ],
            'notes' => 'nullable|string',
        ]);

        $planCountry = QsPlanCountry::findOrFail($validated['country_id']);

        if ($planCountry->qs_plan_id !== $qsPlan->id) {
            abort(404);
        }

        QsPlanUniversity::create([
            'qs_plan_id' => $qsPlan->id,
            'qs_plan_country_id' => $planCountry->id,
            'university_id' => $validated['university_id'],
            'notes' => $validated['notes'] ?? null,
        ]);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'University added to plan.']);
        }

        return back()->with('success', 'University added to plan.');
    }

    /**
     * Update a university's notes.
     */
    public function updateUniversity(Request $request, QsPlan $qsPlan, QsPlanUniversity $university)
    {
        if ($university->qs_plan_id !== $qsPlan->id) {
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
    public function removeUniversity(QsPlan $qsPlan, QsPlanUniversity $university)
    {
        if ($university->qs_plan_id !== $qsPlan->id) {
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
    public function progress(QsPlan $qsPlan)
    {
        $qsPlan->load(['survey', 'regions.countries.universities']);

        $progressByRegion = $qsPlan->getProgressByRegion();
        $totalProgress = $qsPlan->calculateProgress();
        $totalTarget = $qsPlan->total_target_quota;

        // Get progress by country
        $progressByCountry = [];
        foreach ($qsPlan->countries as $country) {
            $progress = $country->calculateProgress();
            $progressByCountry[$country->id] = [
                'country' => $country,
                'target' => $country->target_quota,
                'progress' => $progress,
                'percentage' => $country->target_quota > 0 ? round(($progress / $country->target_quota) * 100, 1) : 0,
                'university_count' => $country->universities()->count(),
            ];
        }

        return view('qs-plans.progress', compact(
            'qsPlan',
            'progressByRegion',
            'progressByCountry',
            'totalProgress',
            'totalTarget'
        ));
    }

    /**
     * Update plan notes via AJAX.
     */
    public function updateNotes(Request $request, QsPlan $qsPlan)
    {
        $validated = $request->validate([
            'notes' => 'nullable|string',
        ]);

        $qsPlan->update(['notes' => $validated['notes']]);

        return response()->json(['success' => true]);
    }
}
