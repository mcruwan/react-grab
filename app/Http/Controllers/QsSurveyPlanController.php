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
        $search = $request->get('search');
        $statusFilter = $request->get('status', 'all'); // all, in_survey, not_in_survey

        // Build query for plan universities
        $universitiesQuery = $plan->universities()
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

        return view('qs-surveys.plan.universities', compact(
            'qsSurvey',
            'plan',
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
