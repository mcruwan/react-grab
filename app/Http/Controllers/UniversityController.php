<?php

namespace App\Http\Controllers;

use App\Models\University;
use App\Models\AppSetting;
use App\Models\QsSurvey;
use App\Models\QsPlanCountry;
use App\Models\QsPlanUniversity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class UniversityController extends Controller
{
    /**
     * Display a listing of universities with filtering.
     */
    public function index(Request $request)
    {
        $sessionPrefix = 'universities_index_';
        $filterKeys = [
            'search', 'region', 'country', 'type', 'status', 
            'data_completeness', 'ranking_provider', 'surveys', 
            'ranking_min', 'ranking_max', 'include_deleted',
            'subject_category', 'subjects',
            'sort', 'direction', 'per_page'
        ];

        // Reset filters if requested
        if ($request->has('clear_filters')) {
            foreach ($filterKeys as $key) {
                session()->forget($sessionPrefix . $key);
            }
            session()->save();
            return redirect()->route('universities.index');
        }

        // Handle persistent filters in session
        // If the request has any filter keys in the query string, we update the session.
        foreach ($filterKeys as $key) {
            if ($request->query->has($key)) {
                $value = $request->query($key);
                if ($key === 'include_deleted') {
                    $value = $request->boolean($key);
                }
                
                if ($value === '' || $value === null || (is_array($value) && empty($value))) {
                    session()->forget($sessionPrefix . $key);
                } else {
                    session([$sessionPrefix . $key => $value]);
                }
            } elseif (session()->has($sessionPrefix . $key)) {
                // If query doesn't have it but session does, inject it into the request
                // so components like x-active-filters and request() calls work.
                $request->query->set($key, session($sessionPrefix . $key));
            }
        }
        session()->save();

        // Get values from request (which now contains session values if they were missing)
        $search = $request->query('search');
        $region = $request->query('region');
        $country = $request->query('country');
        $type = $request->query('type');
        $status = $request->query('status');
        $data_completeness = $request->query('data_completeness', []);
        $ranking_provider = $request->query('ranking_provider');
        $surveys = $request->query('surveys', []);
        $ranking_min = $request->query('ranking_min');
        $ranking_max = $request->query('ranking_max');
        $include_deleted = $request->boolean('include_deleted');
        $subject_category = $request->query('subject_category');
        $subjects = $request->query('subjects', []);
        $sortField = $request->query('sort', 'name');
        $sortDirection = $request->query('direction', 'asc');
        $perPage = $request->query('per_page', 25);

        $query = University::withCount('academics')
            ->with(['rankings.provider']);

        // Apply filters
        if (!empty($search)) {
            $query->search($search);
        }

        if (!empty($region)) {
            $regionCountries = get_countries_by_region($region);
            $query->whereIn('country', $regionCountries);
        }

        if (!empty($country)) {
            $query->where('country', $country);
        }

        if (!empty($type)) {
            $query->where('type', $type);
        }

        if (!empty($status)) {
            $query->where('status', $status);
        }

        // Filter by data completeness (multi-select)
        if (!empty($data_completeness)) {
            $completenessLevels = (array)$data_completeness;
            $query->byDataCompleteness($completenessLevels);
        }

        // Filter by ranking provider
        if (!empty($ranking_provider)) {
            if ($ranking_provider === 'no_qs') {
                // Filter universities without QS rankings
                $query->whereDoesntHave('rankings', function($q) {
                    $q->whereHas('provider', function($providerQuery) {
                        $providerQuery->where('code', 'qs');
                    });
                });
            } else {
                $query->whereHas('rankings.provider', function($q) use ($ranking_provider) {
                    $q->where('code', $ranking_provider);
                });
            }
        }

        // Filter by QS Survey participation (multi-select)
        if (!empty($surveys)) {
            $surveyIds = (array)$surveys;
            
            // Remove duplicates and ensure integers
            $surveyIds = array_unique(array_map('intval', array_filter($surveyIds)));
            
            if (!empty($surveyIds)) {
                // Find universities that have academics who participated in the selected surveys
                $query->whereIn('id', function($subquery) use ($surveyIds) {
                    $subquery->select('university_id')
                        ->from('academics')
                        ->join('qs_survey_participations', function($join) {
                            $join->on('academics.id', '=', 'qs_survey_participations.participant_id')
                                 ->where('qs_survey_participations.participant_type', '=', \App\Models\Academic::class);
                        })
                        ->whereIn('qs_survey_participations.qs_survey_id', $surveyIds)
                        ->whereNotNull('academics.university_id')
                        ->distinct();
                });
            }
        }

        // Filter by subject category
        // Uses pivot table first, falls back to LIKE query on subject_strengths
        if (!empty($subject_category)) {
            $categorySubjectIds = \App\Models\Subject::where('subject_category_id', $subject_category)
                ->where('is_active', true)
                ->pluck('id');
            
            $categorySubjectNames = \App\Models\Subject::where('subject_category_id', $subject_category)
                ->where('is_active', true)
                ->pluck('name');

            if ($categorySubjectIds->isNotEmpty()) {
                $query->where(function($q) use ($categorySubjectIds, $categorySubjectNames) {
                    // Check pivot table first
                    $q->whereHas('subjects', function($subQ) use ($categorySubjectIds) {
                        $subQ->whereIn('subjects.id', $categorySubjectIds);
                    });
                    // Fall back to LIKE query on subject_strengths for untagged universities
                    foreach ($categorySubjectNames as $subjectName) {
                        $q->orWhere('subject_strengths', 'like', "%{$subjectName}%");
                    }
                });
            }
        }

        // Filter by specific subjects
        // Uses pivot table first, falls back to LIKE query on subject_strengths
        if (!empty($subjects)) {
            $selectedSubjects = (array)$subjects;
            $subjectSlugs = \App\Models\Subject::whereIn('id', $selectedSubjects)->pluck('slug');
            $subjectNames = \App\Models\Subject::whereIn('id', $selectedSubjects)->pluck('name');

            if ($subjectSlugs->isNotEmpty()) {
                $query->where(function($q) use ($selectedSubjects, $subjectSlugs, $subjectNames) {
                    // Check pivot table first
                    $q->whereHas('subjects', function($subQ) use ($selectedSubjects) {
                        $subQ->whereIn('subjects.id', $selectedSubjects);
                    });
                    // Fall back to LIKE query on subject_strengths for untagged universities
                    foreach ($subjectNames as $subjectName) {
                        $q->orWhere('subject_strengths', 'like', "%{$subjectName}%");
                    }
                });
            }
        }

        // Include deleted if requested
        if ($include_deleted) {
            $query->withTrashed();
        }

        // Sorting
        $query->orderBy($sortField, $sortDirection);

        // Execute query
        $universities = $query->paginate($perPage)->withQueryString();

        // Get filter options
        $countries = Cache::remember('university_countries', 3600, function() {
            return University::select('country')->distinct()->orderBy('country')->pluck('country');
        });
        
        // Get ranking providers that have universities
        $rankingProviders = Cache::remember('ranking_providers_with_universities', 3600, function() {
            return \App\Models\RankingProvider::whereHas('rankings')->orderBy('name')->get();
        });

        // Calculate statistics
        $activeUniversitiesCount = Cache::remember('universities_active_count', 300, function() {
            return University::where('status', 'active')->count();
        });
        
        $qsRankedUniversitiesCount = Cache::remember('universities_qs_ranked_count', 300, function() {
            return \App\Models\UniversityRanking::whereHas('provider', function($q) {
                $q->where('code', 'qs');
            })->distinct('university_id')->count('university_id');
        });
        
        $universitiesWithAcademicsCount = Cache::remember('universities_with_academics_count', 300, function() {
            return University::has('academics')->count();
        });

        // Get QS regions
        $regions = get_qs_regions();

        // Get all QS surveys
        $qsSurveys = QsSurvey::orderBy('year', 'desc')->orderBy('name')->get();

        // Get subject categories and subjects for filters
        $subjectCategories = \App\Models\SubjectCategory::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $allSubjects = \App\Models\Subject::where('is_active', true)
            ->with('category')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get()
            ->groupBy('subject_category_id');

        return view('universities.index', compact(
            'universities', 'countries', 'regions', 'rankingProviders', 
            'qsSurveys', 'activeUniversitiesCount', 'qsRankedUniversitiesCount', 
            'universitiesWithAcademicsCount',
            'search', 'region', 'country', 'type', 'status', 
            'data_completeness', 'ranking_provider', 'surveys', 
            'ranking_min', 'ranking_max', 'include_deleted',
            'subject_category', 'subjects', 'subjectCategories', 'allSubjects',
            'sortField', 'sortDirection', 'perPage'
        ));
    }

    /**
     * Show the form for creating a new university.
     */
    public function create(Request $request)
    {
        // Check if user is Manager (view-only access)
        if (auth()->user()->isManager()) {
            return redirect()->route('universities.index')
                ->with('error', 'You do not have permission to create universities. View-only access.');
        }

        // Check for preselect context (coming from plan universities page)
        $preselectContext = null;
        if ($request->filled('qs_survey_id') && $request->filled('plan_country_id')) {
            $qsSurvey = QsSurvey::find($request->qs_survey_id);
            $planCountry = QsPlanCountry::find($request->plan_country_id);
            
            if ($qsSurvey && $planCountry && $planCountry->plan && $planCountry->plan->qs_survey_id === $qsSurvey->id) {
                $preselectContext = [
                    'qs_survey_id' => $qsSurvey->id,
                    'plan_country_id' => $planCountry->id,
                    'country_code' => $planCountry->country_code,
                    'country_name' => $planCountry->country_name,
                    'survey_name' => $qsSurvey->name,
                ];
            }
        }

        return view('universities.create', compact('preselectContext'));
    }

    /**
     * Store a newly created university.
     */
    public function store(Request $request)
    {
        // Check if user is Manager (view-only access)
        if (auth()->user()->isManager()) {
            return redirect()->route('universities.index')
                ->with('error', 'You do not have permission to create universities. View-only access.');
        }

        $validated = $request->validate($this->validationRules());

        // Set default data source if not provided
        if (empty($validated['data_source'])) {
            $validated['data_source'] = 'manual-entry';
        }

        // Check for duplicates
        $duplicate = University::where('name', $validated['name'])
            ->where('country', $validated['country'])
            ->first();

        if ($duplicate) {
            return back()->withInput()->withErrors([
                'name' => 'A university with this name already exists in ' . $validated['country']
            ]);
        }

        $university = University::create($validated);

        // Clear cache
        Cache::forget('university_countries');

        // Handle preselect context - auto-add to plan if coming from plan universities page
        if ($request->filled('qs_survey_id') && $request->filled('plan_country_id')) {
            $qsSurvey = QsSurvey::find($request->qs_survey_id);
            $planCountry = QsPlanCountry::find($request->plan_country_id);
            
            if ($qsSurvey && $planCountry && $planCountry->plan && $planCountry->plan->qs_survey_id === $qsSurvey->id) {
                // Add university to plan with preselected flag
                QsPlanUniversity::create([
                    'qs_plan_id' => $planCountry->plan->id,
                    'qs_plan_country_id' => $planCountry->id,
                    'university_id' => $university->id,
                    'is_preselected' => true,
                    'source' => QsPlanUniversity::SOURCE_PRESELECTED,
                ]);

                // Redirect back to plan universities page
                return redirect()->route('qs-surveys.plan.universities', [
                    'qsSurvey' => $qsSurvey,
                    'country_id' => $planCountry->id,
                ])->with('success', 'University created and added to plan as preselected.');
            }
        }

        return redirect()->route('universities.show', $university)
            ->with('success', 'University created successfully.');
    }

    /**
     * Display the specified university.
     */
    public function show(University $university)
    {
        $university->load([
            'academics' => function($query) {
                $query->with('emails')->latest()->take(10);
            }, 
            'activityLogs' => function($query) {
                $query->with('user')->latest()->take(20);
            },
            'subjects' => function($query) {
                $query->orderBy('name');
            }
        ]);

        return view('universities.show', compact('university'));
    }

    /**
     * Get university details for AJAX modal view.
     */
    public function quickView(University $university)
    {
        $university->loadCount('academics');

        return response()->json([
            'success' => true,
            'university' => $university
        ]);
    }

    /**
     * Show the form for editing the university.
     */
    public function edit(University $university)
    {
        // Check if user is Manager (view-only access)
        if (auth()->user()->isManager()) {
            return redirect()->route('universities.show', $university)
                ->with('error', 'You do not have permission to edit universities. View-only access.');
        }

        return view('universities.edit', compact('university'));
    }

    /**
     * Show the rankings edit tab for the university.
     */
    public function editRankings(University $university)
    {
        // Check if user is Manager (view-only access)
        if (auth()->user()->isManager()) {
            return redirect()->route('universities.show', $university)
                ->with('error', 'You do not have permission to edit universities. View-only access.');
        }

        return view('universities.edit-rankings', compact('university'));
    }

    /**
     * Show the metadata edit tab for the university.
     */
    public function editMetadata(University $university)
    {
        // Check if user is Manager (view-only access)
        if (auth()->user()->isManager()) {
            return redirect()->route('universities.show', $university)
                ->with('error', 'You do not have permission to edit universities. View-only access.');
        }

        return view('universities.edit-metadata', compact('university'));
    }

    /**
     * Update the specified university.
     */
    public function update(Request $request, University $university)
    {
        // Check if user is Manager (view-only access)
        if (auth()->user()->isManager()) {
            return redirect()->route('universities.show', $university)
                ->with('error', 'You do not have permission to edit universities. View-only access.');
        }

        $validated = $request->validate($this->validationRules($university->id));

        $university->update($validated);

        // Handle subject tags if provided
        if ($request->has('subject_ids')) {
            $subjectIds = $request->input('subject_ids', []);
            $syncData = [];
            foreach ($subjectIds as $subjectId) {
                $syncData[$subjectId] = [
                    'strength' => 'strong',
                    'source' => 'manual',
                    'confidence' => 1.0,
                ];
            }
            $university->subjects()->sync($syncData);
        }

        // Clear cache
        Cache::forget('university_countries');

        return redirect()->route('universities.show', $university)
            ->with('success', 'University updated successfully.');
    }

    /**
     * Soft delete the university.
     */
    public function destroy(University $university)
    {
        // Check if user is Super Admin
        if (!auth()->user()->isSuperAdmin()) {
            return redirect()->route('universities.index')
                ->with('error', 'You do not have permission to delete universities. Super Admin access required.');
        }

        // Check if university has academics
        if ($university->academics()->count() > 0) {
            return back()->withErrors([
                'delete' => 'Cannot delete university with associated academics. Please reassign or remove academics first.'
            ]);
        }

        $university->delete();

        return redirect()->route('universities.index')
            ->with('success', 'University deleted successfully.');
    }

    /**
     * Restore a soft-deleted university.
     */
    public function restore($id)
    {
        $university = University::withTrashed()->findOrFail($id);
        $university->restore();

        return redirect()->route('universities.show', $university)
            ->with('success', 'University restored successfully.');
    }

    /**
     * API endpoint for university search (for dropdown).
     */
    public function search(Request $request)
    {
        try {
            $search = $request->get('q', '');
            
            if (empty($search)) {
                return response()->json([]);
            }
            
            $universities = University::select(['id', 'name', 'city', 'country', 'type'])
                ->where(function($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('city', 'like', "%{$search}%")
                        ->orWhere('country', 'like', "%{$search}%");
                })
                ->orderBy('name', 'asc')
                ->limit(20)
                ->get()
                ->map(function($university) {
                    return [
                        'id' => (int) $university->id,
                        'name' => (string) ($university->name ?? ''),
                        'city' => (string) ($university->city ?? ''),
                        'country' => (string) ($university->country ?? ''),
                        'type' => (string) ($university->type ?? ''),
                    ];
                });

            return response()->json($universities->values());
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('University search error', [
                'search' => $request->get('q', ''),
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ]);
            
            // Return empty array instead of error to not break the page
            return response()->json([]);
        }
    }

    /**
     * API endpoint for instant search in the main universities list.
     */
    public function instantSearch(Request $request)
    {
        $sessionPrefix = 'universities_index_';
        $filterKeys = [
            'search', 'region', 'country', 'type', 'status', 
            'data_completeness', 'ranking_provider', 'surveys', 
            'ranking_min', 'ranking_max', 'include_deleted',
            'subject_category', 'subjects',
            'sort', 'direction', 'per_page'
        ];

        // Update session from query parameters (if present)
        foreach ($filterKeys as $key) {
            if ($request->query->has($key)) {
                $value = $request->query($key);
                if ($key === 'include_deleted') {
                    $value = $request->boolean($key);
                }
                if ($value === '' || $value === null || (is_array($value) && empty($value))) {
                    session()->forget($sessionPrefix . $key);
                } else {
                    session([$sessionPrefix . $key => $value]);
                }
            }
        }
        session()->save();

        $search = $request->get('search', '');
        $perPage = $request->get('per_page', 25);
        
        $query = University::withCount('academics')
            ->with(['rankings.provider']);

        // Apply search using the model's search scope
        if (!empty($search)) {
            $query->search($search);
        }

        // Apply other filters if present
        if ($request->filled('region')) {
            $regionCountries = get_countries_by_region($request->region);
            $query->whereIn('country', $regionCountries);
        }

        if ($request->filled('country')) {
            $query->where('country', $request->country);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by data completeness (multi-select)
        if ($request->filled('data_completeness')) {
            $completenessLevels = is_array($request->data_completeness) 
                ? $request->data_completeness 
                : [$request->data_completeness];
            $query->byDataCompleteness($completenessLevels);
        }

        // Filter by ranking provider
        if ($request->filled('ranking_provider')) {
            if ($request->ranking_provider === 'no_qs') {
                // Filter universities without QS rankings
                $query->whereDoesntHave('rankings', function($q) {
                    $q->whereHas('provider', function($providerQuery) {
                        $providerQuery->where('code', 'qs');
                    });
                });
            } else {
                $query->whereHas('rankings.provider', function($q) use ($request) {
                    $q->where('code', $request->ranking_provider);
                });
            }
        }

        // Filter by QS Survey participation (multi-select)
        if ($request->filled('surveys')) {
            $surveyIds = is_array($request->surveys) 
                ? $request->surveys 
                : [$request->surveys];
            
            // Remove duplicates and ensure integers
            $surveyIds = array_unique(array_map('intval', array_filter($surveyIds)));
            
            if (!empty($surveyIds)) {
                // Find universities that have academics who participated in the selected surveys
                // Use whereIn with a subquery for better performance and accuracy
                $query->whereIn('id', function($subquery) use ($surveyIds) {
                    $subquery->select('university_id')
                        ->from('academics')
                        ->join('qs_survey_participations', function($join) {
                            $join->on('academics.id', '=', 'qs_survey_participations.participant_id')
                                 ->where('qs_survey_participations.participant_type', '=', \App\Models\Academic::class);
                        })
                        ->whereIn('qs_survey_participations.qs_survey_id', $surveyIds)
                        ->whereNotNull('academics.university_id')
                        ->distinct();
                });
            }
        }

        // Filter by subject category
        // Uses pivot table first, falls back to LIKE query on subject_strengths
        if ($request->filled('subject_category')) {
            $categorySubjectIds = \App\Models\Subject::where('subject_category_id', $request->subject_category)
                ->where('is_active', true)
                ->pluck('id');
            
            $categorySubjectNames = \App\Models\Subject::where('subject_category_id', $request->subject_category)
                ->where('is_active', true)
                ->pluck('name');

            if ($categorySubjectIds->isNotEmpty()) {
                $query->where(function($q) use ($categorySubjectIds, $categorySubjectNames) {
                    $q->whereHas('subjects', function($subQ) use ($categorySubjectIds) {
                        $subQ->whereIn('subjects.id', $categorySubjectIds);
                    });
                    foreach ($categorySubjectNames as $subjectName) {
                        $q->orWhere('subject_strengths', 'like', "%{$subjectName}%");
                    }
                });
            }
        }

        // Filter by specific subjects
        // Uses pivot table first, falls back to LIKE query on subject_strengths
        if ($request->filled('subjects')) {
            $selectedSubjects = is_array($request->subjects)
                ? $request->subjects
                : [$request->subjects];
            $subjectNames = \App\Models\Subject::whereIn('id', $selectedSubjects)->pluck('name');

            if (!empty($selectedSubjects)) {
                $query->where(function($q) use ($selectedSubjects, $subjectNames) {
                    $q->whereHas('subjects', function($subQ) use ($selectedSubjects) {
                        $subQ->whereIn('subjects.id', $selectedSubjects);
                    });
                    foreach ($subjectNames as $subjectName) {
                        $q->orWhere('subject_strengths', 'like', "%{$subjectName}%");
                    }
                });
            }
        }

        // Sorting
        $sortField = $request->get('sort', 'name');
        $sortDirection = $request->get('direction', 'asc');
        $query->orderBy($sortField, $sortDirection);

        // Paginate results
        $universities = $query->paginate($perPage);

        // Transform universities for JSON response
        $data = $universities->map(function($university) {
            $rankingProviders = $university->rankings->pluck('provider.code')->unique();
            
            return [
                'id' => $university->id,
                'name' => $university->name,
                'city' => $university->city,
                'country' => $university->country ? (academic_options('countries')[$university->country] ?? $university->country) : null,
                'type' => $university->type,
                'status' => $university->status,
                'data_completeness' => $university->data_completeness,
                'established_year' => $university->established_year,
                'logo_url' => $university->logo_url,
                'academics_count' => $university->academics_count,
                'ranking_providers' => [
                    'qs' => $rankingProviders->contains('qs'),
                    'the' => $rankingProviders->contains('the'),
                    'arwu' => $rankingProviders->contains('arwu'),
                ],
            ];
        });

        return response()->json([
            'data' => $data,
            'current_page' => $universities->currentPage(),
            'last_page' => $universities->lastPage(),
            'per_page' => $universities->perPage(),
            'total' => $universities->total(),
            'from' => $universities->firstItem(),
            'to' => $universities->lastItem(),
        ]);
    }

    /**
     * AI-powered lookup for university information.
     * Uses OpenRouter API to search online for verified university data.
     */
    public function aiLookup(Request $request)
    {
        $validated = $request->validate([
            'university_name' => 'required|string|min:3|max:255',
            'country' => 'nullable|string|max:255',
            'model_id' => 'required|string',
        ]);

        // Get API key
        $apiKey = AppSetting::getOpenRouterApiKey();
        if (empty($apiKey)) {
            return response()->json([
                'success' => false,
                'message' => 'OpenRouter API key is not configured. Please configure it in Settings > API Settings.',
            ], 400);
        }

        // Build the search query
        $universityName = $validated['university_name'];
        $country = $validated['country'] ?? '';
        $countryContext = $country ? " in {$country}" : '';

        // Get prompt from AI Prompt Service
        $aiPromptService = app(\App\Services\AiPromptService::class);
        
        try {
            $promptMessages = $aiPromptService->render('university_lookup', [
                'university_name' => $universityName,
                'country_context' => $countryContext,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load AI prompt: ' . $e->getMessage(),
            ], 500);
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'HTTP-Referer' => config('app.url'),
                'X-Title' => 'SS Data - University Lookup',
                'Content-Type' => 'application/json',
            ])->timeout(45)->post('https://openrouter.ai/api/v1/chat/completions', [
                'model' => $validated['model_id'],
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => $promptMessages['system'],
                    ],
                    [
                        'role' => 'user',
                        'content' => $promptMessages['user'],
                    ],
                ],
                'max_tokens' => 2000,
                'temperature' => 0.1, // Low temperature for factual accuracy
            ]);

            if (!$response->successful()) {
                $error = $response->json();
                return response()->json([
                    'success' => false,
                    'message' => $error['error']['message'] ?? 'Failed to get response from AI model.',
                ], 400);
            }

            $data = $response->json();
            $content = $data['choices'][0]['message']['content'] ?? '';

            // Parse the JSON response
            $universityData = $this->parseAiResponse($content);

            if ($universityData === null) {
                return response()->json([
                    'success' => false,
                    'message' => 'Could not parse AI response. The model may not have found information about this university.',
                ], 400);
            }

            // Extract usage/cost information from OpenRouter response
            $usage = $data['usage'] ?? null;
            $usageInfo = null;
            if ($usage) {
                $usageInfo = [
                    'prompt_tokens' => $usage['prompt_tokens'] ?? 0,
                    'completion_tokens' => $usage['completion_tokens'] ?? 0,
                    'total_tokens' => $usage['total_tokens'] ?? (($usage['prompt_tokens'] ?? 0) + ($usage['completion_tokens'] ?? 0)),
                    'cost' => $data['usage']['total_cost'] ?? null,
                ];
                
                // If total_cost not provided, try native_tokens_prompt_cost + native_tokens_completion_cost
                if ($usageInfo['cost'] === null && isset($usage['native_tokens_prompt_cost'], $usage['native_tokens_completion_cost'])) {
                    $usageInfo['cost'] = $usage['native_tokens_prompt_cost'] + $usage['native_tokens_completion_cost'];
                }
            }

            return response()->json([
                'success' => true,
                'data' => $universityData,
                'usage' => $usageInfo,
                'message' => 'University information retrieved successfully.',
            ]);

        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Connection timeout. The search is taking too long. Please try again.',
            ], 504);
        } catch (\Exception $e) {
            \Log::error('AI University Lookup Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while searching: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * AI-powered lookup specifically for QS Rankings data.
     * Uses a focused prompt to search for QS World University Rankings information.
     */
    public function aiLookupQs(Request $request)
    {
        $validated = $request->validate([
            'university_name' => 'required|string|min:3|max:255',
            'country' => 'nullable|string|max:255',
            'model_id' => 'required|string',
        ]);

        // Get API key
        $apiKey = AppSetting::getOpenRouterApiKey();
        if (empty($apiKey)) {
            return response()->json([
                'success' => false,
                'message' => 'OpenRouter API key is not configured. Please configure it in Settings > API Settings.',
            ], 400);
        }

        // Build the search query
        $universityName = $validated['university_name'];
        $country = $validated['country'] ?? '';
        $countryContext = $country ? " in {$country}" : '';
        $currentYear = date('Y');

        // Construct a focused prompt for QS Rankings
        $prompt = <<<PROMPT
Search the official QS World University Rankings website at https://www.topuniversities.com/universities for ranking data about "{$universityName}"{$countryContext}.

INSTRUCTIONS:
1. Search topuniversities.com for this university's QS World University Rankings profile
2. Find the university's ranking position and indicator scores
3. QS Rankings include these indicators: Academic Reputation, Employer Reputation, Faculty Student Ratio, Citations per Faculty, International Faculty Ratio, International Student Ratio, International Research Network, Employment Outcomes, and Sustainability
4. Each indicator score is on a scale of 0-100
5. The overall QS World Ranking is a position number (e.g., 1, 50, 150, 500)
6. For Asian universities, also look for QS Asia Rankings

Return the data as a JSON object. Use the {$currentYear} or latest available rankings.

JSON format required:
{
    "qs_world_ranking": <number or null>,
    "qs_asia_ranking": <number or null>,
    "qs_overall_score": <number 0-100 or null>,
    "academic_reputation_score": <number 0-100 or null>,
    "employer_reputation_score": <number 0-100 or null>,
    "faculty_student_ratio_score": <number 0-100 or null>,
    "citations_per_faculty_score": <number 0-100 or null>,
    "international_faculty_ratio_score": <number 0-100 or null>,
    "international_student_ratio_score": <number 0-100 or null>,
    "international_research_network_score": <number 0-100 or null>,
    "employment_outcomes_score": <number 0-100 or null>,
    "sustainability_score": <number 0-100 or null>
}

Return ONLY valid JSON, no explanation or markdown.
PROMPT;

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'HTTP-Referer' => config('app.url'),
                'X-Title' => 'SS Data - QS Rankings Lookup',
                'Content-Type' => 'application/json',
            ])->timeout(60)->post('https://openrouter.ai/api/v1/chat/completions', [
                'model' => $validated['model_id'],
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are a research assistant that searches the internet for QS World University Rankings data from topuniversities.com. Search online and return ranking data in JSON format. If the university is ranked, return the data. Only return null values if the university is genuinely not ranked by QS.',
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt,
                    ],
                ],
                'max_tokens' => 1500,
                'temperature' => 0.2,
            ]);

            if (!$response->successful()) {
                $error = $response->json();
                return response()->json([
                    'success' => false,
                    'message' => $error['error']['message'] ?? 'Failed to get response from AI model.',
                ], 400);
            }

            $data = $response->json();
            $content = $data['choices'][0]['message']['content'] ?? '';

            // Parse the JSON response
            $qsData = $this->parseQsResponse($content);

            if ($qsData === null) {
                \Log::warning('QS Rankings lookup - No data parsed from response: ' . $content);
                return response()->json([
                    'success' => false,
                    'message' => 'Could not parse QS Rankings data. The AI response may not contain valid ranking information. Please try again or try a different AI model.',
                    'raw_response' => substr($content, 0, 500), // Include partial response for debugging
                ], 400);
            }

            // Extract usage/cost information from OpenRouter response
            $usage = $data['usage'] ?? null;
            $usageInfo = null;
            if ($usage) {
                $usageInfo = [
                    'prompt_tokens' => $usage['prompt_tokens'] ?? 0,
                    'completion_tokens' => $usage['completion_tokens'] ?? 0,
                    'total_tokens' => $usage['total_tokens'] ?? (($usage['prompt_tokens'] ?? 0) + ($usage['completion_tokens'] ?? 0)),
                    'cost' => $data['usage']['total_cost'] ?? null,
                ];
                
                // If total_cost not provided, try native_tokens_prompt_cost + native_tokens_completion_cost
                if ($usageInfo['cost'] === null && isset($usage['native_tokens_prompt_cost'], $usage['native_tokens_completion_cost'])) {
                    $usageInfo['cost'] = $usage['native_tokens_prompt_cost'] + $usage['native_tokens_completion_cost'];
                }
            }

            return response()->json([
                'success' => true,
                'data' => $qsData,
                'usage' => $usageInfo,
                'message' => 'QS Rankings data retrieved successfully.',
            ]);

        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Connection timeout. The search is taking too long. Please try again.',
            ], 504);
        } catch (\Exception $e) {
            \Log::error('AI QS Rankings Lookup Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while searching: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Parse the AI response for QS Rankings data.
     */
    protected function parseQsResponse(string $content): ?array
    {
        $content = trim($content);
        
        // Remove markdown code blocks if present
        if (preg_match('/```(?:json)?\s*([\s\S]*?)\s*```/', $content, $matches)) {
            $content = $matches[1];
        }
        
        // Try to find JSON object in the content
        if (preg_match('/\{[\s\S]*\}/', $content, $matches)) {
            $content = $matches[0];
        }

        $data = json_decode($content, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            \Log::warning('Failed to parse QS Rankings AI response as JSON: ' . $content);
            
            // Try to extract numbers from the response text as fallback
            $fallbackData = $this->extractQsDataFromText($content);
            if (!empty($fallbackData)) {
                return $fallbackData;
            }
            
            return null;
        }

        // QS-specific fields with aliases (AI might use different naming)
        $fieldAliases = [
            'qs_world_ranking' => ['qs_world_ranking', 'world_ranking', 'qs_ranking', 'ranking', 'world_rank', 'qs_world_rank'],
            'qs_asia_ranking' => ['qs_asia_ranking', 'asia_ranking', 'asia_rank', 'qs_asia_rank'],
            'qs_overall_score' => ['qs_overall_score', 'overall_score', 'total_score', 'qs_score'],
            'academic_reputation_score' => ['academic_reputation_score', 'academic_reputation', 'ar_score'],
            'employer_reputation_score' => ['employer_reputation_score', 'employer_reputation', 'er_score'],
            'faculty_student_ratio_score' => ['faculty_student_ratio_score', 'faculty_student_ratio', 'fsr_score', 'faculty_student'],
            'citations_per_faculty_score' => ['citations_per_faculty_score', 'citations_per_faculty', 'cpf_score', 'citations'],
            'international_faculty_ratio_score' => ['international_faculty_ratio_score', 'international_faculty_ratio', 'ifr_score', 'international_faculty'],
            'international_student_ratio_score' => ['international_student_ratio_score', 'international_student_ratio', 'isr_score', 'international_students'],
            'international_research_network_score' => ['international_research_network_score', 'international_research_network', 'irn_score'],
            'employment_outcomes_score' => ['employment_outcomes_score', 'employment_outcomes', 'eo_score'],
            'sustainability_score' => ['sustainability_score', 'sustainability', 'sus_score'],
        ];

        $sanitized = [];
        foreach ($fieldAliases as $targetField => $aliases) {
            $value = null;
            
            // Try each alias
            foreach ($aliases as $alias) {
                if (isset($data[$alias]) && $data[$alias] !== null && $data[$alias] !== 'null' && $data[$alias] !== '') {
                    $value = $data[$alias];
                    break;
                }
            }
            
            if ($value !== null) {
                // Extract numeric value if it's a string like "50.5" or "Rank: 150"
                if (is_string($value)) {
                    preg_match('/[\d.]+/', $value, $numMatches);
                    if (!empty($numMatches)) {
                        $value = $numMatches[0];
                    }
                }
                
                if (is_numeric($value)) {
                    if (in_array($targetField, ['qs_world_ranking', 'qs_asia_ranking'])) {
                        $sanitized[$targetField] = (int) $value;
                    } else {
                        $floatVal = (float) $value;
                        if ($floatVal >= 0 && $floatVal <= 100) {
                            $sanitized[$targetField] = $floatVal;
                        }
                    }
                }
            }
        }

        return !empty($sanitized) ? $sanitized : null;
    }

    /**
     * Fallback method to extract QS data from unstructured text.
     */
    protected function extractQsDataFromText(string $text): array
    {
        $data = [];
        
        // Try to find world ranking
        if (preg_match('/(?:world|qs)\s*rank(?:ing)?[:\s#=]*(\d+)/i', $text, $matches)) {
            $data['qs_world_ranking'] = (int) $matches[1];
        }
        
        // Try to find overall score
        if (preg_match('/overall\s*score[:\s=]*(\d+(?:\.\d+)?)/i', $text, $matches)) {
            $data['qs_overall_score'] = (float) $matches[1];
        }
        
        return $data;
    }

    /**
     * Parse the AI response to extract JSON data.
     */
    protected function parseAiResponse(string $content): ?array
    {
        // Try to extract JSON from the response
        $content = trim($content);
        
        // Remove markdown code blocks if present
        if (preg_match('/```(?:json)?\s*([\s\S]*?)\s*```/', $content, $matches)) {
            $content = $matches[1];
        }
        
        // Try to find JSON object in the content
        if (preg_match('/\{[\s\S]*\}/', $content, $matches)) {
            $content = $matches[0];
        }

        $data = json_decode($content, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            \Log::warning('Failed to parse AI response as JSON: ' . $content);
            return null;
        }

        // Validate and sanitize the data
        $allowedFields = [
            'city', 'country', 'established_year', 'website_url', 'type',
            'qs_world_ranking', 'qs_asia_ranking', 'qs_overall_score',
            'academic_reputation_score', 'employer_reputation_score',
            'faculty_student_ratio_score', 'citations_per_faculty_score',
            'international_faculty_ratio_score', 'international_student_ratio_score',
            'international_research_network_score', 'employment_outcomes_score',
            'sustainability_score', 'total_students', 'total_faculty',
            'international_students_count', 'international_faculty_count',
            'research_output', 'subject_strengths', 'affiliations',
            'accreditations', 'description', 'logo_url',
        ];

        $sanitized = [];
        foreach ($allowedFields as $field) {
            if (isset($data[$field]) && $data[$field] !== null && $data[$field] !== 'null' && $data[$field] !== '') {
                $value = $data[$field];
                
                // Type validation for numeric fields
                if (in_array($field, ['established_year', 'qs_world_ranking', 'qs_asia_ranking', 
                    'total_students', 'total_faculty', 'international_students_count', 'international_faculty_count'])) {
                    if (is_numeric($value)) {
                        $sanitized[$field] = (int) $value;
                    }
                } elseif (in_array($field, ['qs_overall_score', 'academic_reputation_score', 'employer_reputation_score',
                    'faculty_student_ratio_score', 'citations_per_faculty_score', 'international_faculty_ratio_score',
                    'international_student_ratio_score', 'international_research_network_score', 
                    'employment_outcomes_score', 'sustainability_score'])) {
                    if (is_numeric($value)) {
                        $sanitized[$field] = (float) $value;
                    }
                } elseif ($field === 'type') {
                    // Normalize type values
                    $typeMap = [
                        'public' => 'public',
                        'private' => 'private',
                        'private_non_profit' => 'private_non_profit',
                        'private non-profit' => 'private_non_profit',
                        'private nonprofit' => 'private_non_profit',
                    ];
                    $normalizedType = strtolower(trim($value));
                    if (isset($typeMap[$normalizedType])) {
                        $sanitized[$field] = $typeMap[$normalizedType];
                    }
                } elseif ($field === 'research_output') {
                    // Normalize research output values
                    $outputMap = [
                        'very_high' => 'very_high',
                        'very high' => 'very_high',
                        'veryhigh' => 'very_high',
                        'high' => 'high',
                        'medium' => 'medium',
                        'moderate' => 'medium',
                        'low' => 'low',
                    ];
                    $normalizedOutput = strtolower(trim($value));
                    // Remove extra spaces, underscores, and hyphens for more flexible matching
                    $normalizedOutput = preg_replace('/[\s_-]+/', ' ', $normalizedOutput);
                    $normalizedOutput = trim($normalizedOutput);
                    
                    if (isset($outputMap[$normalizedOutput])) {
                        $sanitized[$field] = $outputMap[$normalizedOutput];
                    } elseif (strpos($normalizedOutput, 'very high') !== false || strpos($normalizedOutput, 'very-high') !== false) {
                        $sanitized[$field] = 'very_high';
                    } elseif (strpos($normalizedOutput, 'high') !== false && strpos($normalizedOutput, 'very') === false) {
                        $sanitized[$field] = 'high';
                    } elseif (strpos($normalizedOutput, 'medium') !== false || strpos($normalizedOutput, 'moderate') !== false) {
                        $sanitized[$field] = 'medium';
                    } elseif (strpos($normalizedOutput, 'low') !== false) {
                        $sanitized[$field] = 'low';
                    } else {
                        // If we couldn't normalize, log it but still pass it to frontend for debugging
                        \Log::warning("Could not normalize research_output value: {$value}");
                        $sanitized[$field] = $value; // Pass through original value for frontend to handle
                    }
                } elseif ($field === 'country') {
                    // Normalize country values - convert country names to country codes
                    $countryValue = trim($value);
                    $countries = config('academic_options.countries');
                    
                    // First, check if it's already a valid country code
                    $upperCountryValue = strtoupper($countryValue);
                    if (isset($countries[$upperCountryValue])) {
                        $sanitized[$field] = $upperCountryValue;
                    } else {
                        // Try to find by country name (case-insensitive search)
                        $normalizedCountryName = strtolower($countryValue);
                        $found = false;
                        
                        // Exact match
                        foreach ($countries as $code => $name) {
                            if (strtolower($name) === $normalizedCountryName) {
                                $sanitized[$field] = $code;
                                $found = true;
                                break;
                            }
                        }
                        
                        // If still not found, try with spaces removed for cases like "Vietnam" vs "Viet Nam"
                        if (!$found) {
                            $normalizedNoSpaces = str_replace(' ', '', $normalizedCountryName);
                            foreach ($countries as $code => $name) {
                                $nameNoSpaces = str_replace(' ', '', strtolower($name));
                                if ($normalizedNoSpaces === $nameNoSpaces) {
                                    $sanitized[$field] = $code;
                                    $found = true;
                                    break;
                                }
                            }
                        }
                        
                        // If still not found, try partial match for common variations
                        if (!$found) {
                            foreach ($countries as $code => $name) {
                                $normalizedName = strtolower($name);
                                // Check if the AI response contains the country name or vice versa
                                if (strpos($normalizedName, $normalizedCountryName) !== false || 
                                    strpos($normalizedCountryName, $normalizedName) !== false) {
                                    $sanitized[$field] = $code;
                                    $found = true;
                                    break;
                                }
                            }
                        }
                        
                        // If still not found but we have a value, log it for debugging
                        if (!$found) {
                            \Log::warning("Could not map country name to code: {$countryValue}");
                        }
                    }
                } else {
                    $sanitized[$field] = is_string($value) ? trim($value) : $value;
                }
            }
        }

        return !empty($sanitized) ? $sanitized : null;
    }

    /**
     * Export filtered universities to CSV.
     */
    public function export(Request $request)
    {
        set_time_limit(300); // 5 minutes
        ini_set('memory_limit', '512M');

        // Build the same query as index
        $query = University::with(['rankings.provider']);

        // Apply the same filters as index
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        if ($request->filled('region')) {
            $regionCountries = get_countries_by_region($request->region);
            $query->whereIn('country', $regionCountries);
        }

        if ($request->filled('country')) {
            $query->where('country', $request->country);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by ranking provider
        if ($request->filled('ranking_provider')) {
            if ($request->ranking_provider === 'no_qs') {
                // Filter universities without QS rankings
                $query->whereDoesntHave('rankings', function($q) {
                    $q->whereHas('provider', function($providerQuery) {
                        $providerQuery->where('code', 'qs');
                    });
                });
            } else {
                $query->whereHas('rankings.provider', function($q) use ($request) {
                    $q->where('code', $request->ranking_provider);
                });
            }
        }

        // Filter by subject category
        // Uses pivot table first, falls back to LIKE query on subject_strengths
        if ($request->filled('subject_category')) {
            $categorySubjectIds = \App\Models\Subject::where('subject_category_id', $request->subject_category)
                ->where('is_active', true)
                ->pluck('id');
            
            $categorySubjectNames = \App\Models\Subject::where('subject_category_id', $request->subject_category)
                ->where('is_active', true)
                ->pluck('name');

            if ($categorySubjectIds->isNotEmpty()) {
                $query->where(function($q) use ($categorySubjectIds, $categorySubjectNames) {
                    $q->whereHas('subjects', function($subQ) use ($categorySubjectIds) {
                        $subQ->whereIn('subjects.id', $categorySubjectIds);
                    });
                    foreach ($categorySubjectNames as $subjectName) {
                        $q->orWhere('subject_strengths', 'like', "%{$subjectName}%");
                    }
                });
            }
        }

        // Filter by specific subjects
        // Uses pivot table first, falls back to LIKE query on subject_strengths
        if ($request->filled('subjects')) {
            $selectedSubjects = is_array($request->subjects)
                ? $request->subjects
                : [$request->subjects];
            $subjectNames = \App\Models\Subject::whereIn('id', $selectedSubjects)->pluck('name');

            if (!empty($selectedSubjects)) {
                $query->where(function($q) use ($selectedSubjects, $subjectNames) {
                    $q->whereHas('subjects', function($subQ) use ($selectedSubjects) {
                        $subQ->whereIn('subjects.id', $selectedSubjects);
                    });
                    foreach ($subjectNames as $subjectName) {
                        $q->orWhere('subject_strengths', 'like', "%{$subjectName}%");
                    }
                });
            }
        }

        // Include deleted if requested
        if ($request->boolean('include_deleted')) {
            $query->withTrashed();
        }

        // Sorting
        $sortField = $request->get('sort', 'name');
        $sortDirection = $request->get('direction', 'asc');
        $query->orderBy($sortField, $sortDirection);

        // Get all universities
        $universities = $query->get();

        $filename = 'universities_export_' . date('Y-m-d_His') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($universities) {
            $file = fopen('php://output', 'w');
            
            // Build header row (same as import template)
            $headers = [
                // Basic Info
                'name', 'country', 'city', 'established_year', 'website_url', 'type', 'status',
                // Statistics
                'total_students', 'total_faculty', 'international_students_count', 'international_faculty_count',
                // Additional
                'research_output', 'subject_strengths', 'affiliations', 'accreditations', 'description', 'notes',
                // Metadata
                'data_source', 'logo_url',
                // QS Rankings - Basic
                'qs_year', 'qs_world_ranking', 'qs_regional_ranking', 'qs_previous_rank', 'qs_overall_score',
                // QS Rankings - Metadata
                'qs_region', 'qs_size', 'qs_focus',
                // QS Rankings - Scores
                'qs_academic_reputation', 'qs_employer_reputation', 'qs_faculty_student_ratio',
                'qs_citations_per_faculty', 'qs_international_faculty_ratio', 'qs_international_student_ratio',
                'qs_international_research_network', 'qs_employment_outcomes', 'qs_sustainability',
                'qs_isd_score',
                // QS Rankings - Individual Metric Ranks
                'qs_academic_reputation_rank', 'qs_employer_reputation_rank', 'qs_faculty_student_ratio_rank',
                'qs_citations_per_faculty_rank', 'qs_international_faculty_ratio_rank', 'qs_international_student_ratio_rank',
                'qs_international_research_network_rank', 'qs_employment_outcomes_rank', 'qs_sustainability_rank',
                'qs_isd_rank',
                // THE Rankings
                'the_year', 'the_world_ranking', 'the_regional_ranking', 'the_overall_score',
                'the_teaching', 'the_research', 'the_citations', 'the_industry_income', 'the_international_outlook',
                // ARWU Rankings
                'arwu_year', 'arwu_world_ranking', 'arwu_regional_ranking', 'arwu_overall_score',
                'arwu_alumni', 'arwu_award', 'arwu_hici', 'arwu_ns', 'arwu_pub', 'arwu_pcp',
            ];
            
            fputcsv($file, $headers);
            
            // Export each university
            foreach ($universities as $university) {
                // Get latest ranking for each provider
                $qsRanking = $university->rankings->filter(function($ranking) {
                    return $ranking->provider->code === 'qs';
                })->sortByDesc('year')->first();
                
                $theRanking = $university->rankings->filter(function($ranking) {
                    return $ranking->provider->code === 'the';
                })->sortByDesc('year')->first();
                
                $arwuRanking = $university->rankings->filter(function($ranking) {
                    return $ranking->provider->code === 'arwu';
                })->sortByDesc('year')->first();
                
                // Get QS metrics
                $qsMetrics = $qsRanking ? ($qsRanking->metrics_data ?? []) : [];
                $theMetrics = $theRanking ? ($theRanking->metrics_data ?? []) : [];
                $arwuMetrics = $arwuRanking ? ($arwuRanking->metrics_data ?? []) : [];
                
                $row = [
                    // Basic Info
                    $university->name,
                    $university->country,
                    $university->city,
                    $university->established_year,
                    $university->website_url,
                    $university->type,
                    $university->status,
                    // Statistics
                    $university->total_students,
                    $university->total_faculty,
                    $university->international_students_count,
                    $university->international_faculty_count,
                    // Additional
                    $university->research_output,
                    $university->subject_strengths,
                    $university->affiliations,
                    $university->accreditations,
                    $university->description,
                    $university->notes,
                    // Metadata
                    $university->data_source,
                    $university->logo_url,
                    // QS Rankings - Basic
                    $qsRanking?->year ?? '',
                    $qsRanking?->world_ranking ?? '',
                    $qsRanking?->regional_ranking ?? '',
                    $qsMetrics['previous_rank'] ?? '',
                    $qsRanking?->overall_score ?? '',
                    // QS Rankings - Metadata
                    $qsMetrics['region'] ?? '',
                    $qsMetrics['size'] ?? '',
                    $qsMetrics['focus'] ?? '',
                    // QS Rankings - Scores
                    $qsMetrics['academic_reputation'] ?? '',
                    $qsMetrics['employer_reputation'] ?? '',
                    $qsMetrics['faculty_student_ratio'] ?? '',
                    $qsMetrics['citations_per_faculty'] ?? '',
                    $qsMetrics['international_faculty_ratio'] ?? '',
                    $qsMetrics['international_student_ratio'] ?? '',
                    $qsMetrics['international_research_network'] ?? '',
                    $qsMetrics['employment_outcomes'] ?? '',
                    $qsMetrics['sustainability'] ?? '',
                    $qsMetrics['isd_score'] ?? '',
                    // QS Rankings - Individual Metric Ranks
                    $qsMetrics['academic_reputation_rank'] ?? '',
                    $qsMetrics['employer_reputation_rank'] ?? '',
                    $qsMetrics['faculty_student_ratio_rank'] ?? '',
                    $qsMetrics['citations_per_faculty_rank'] ?? '',
                    $qsMetrics['international_faculty_ratio_rank'] ?? '',
                    $qsMetrics['international_student_ratio_rank'] ?? '',
                    $qsMetrics['international_research_network_rank'] ?? '',
                    $qsMetrics['employment_outcomes_rank'] ?? '',
                    $qsMetrics['sustainability_rank'] ?? '',
                    $qsMetrics['isd_rank'] ?? '',
                    // THE Rankings
                    $theRanking?->year ?? '',
                    $theRanking?->world_ranking ?? '',
                    $theRanking?->regional_ranking ?? '',
                    $theRanking?->overall_score ?? '',
                    $theMetrics['teaching'] ?? '',
                    $theMetrics['research'] ?? '',
                    $theMetrics['citations'] ?? '',
                    $theMetrics['industry_income'] ?? '',
                    $theMetrics['international_outlook'] ?? '',
                    // ARWU Rankings
                    $arwuRanking?->year ?? '',
                    $arwuRanking?->world_ranking ?? '',
                    $arwuRanking?->regional_ranking ?? '',
                    $arwuRanking?->overall_score ?? '',
                    $arwuMetrics['alumni'] ?? '',
                    $arwuMetrics['award'] ?? '',
                    $arwuMetrics['hici'] ?? '',
                    $arwuMetrics['ns'] ?? '',
                    $arwuMetrics['pub'] ?? '',
                    $arwuMetrics['pcp'] ?? '',
                ];
                
                fputcsv($file, $row);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Display the duplicates finder page.
     */
    public function duplicates()
    {
        // Check permission - Managers cannot access
        if (auth()->user()->isManager()) {
            return redirect()->route('universities.index')
                ->with('error', 'You do not have permission to manage duplicates.');
        }

        return view('universities.duplicates');
    }

    /**
     * Find potential duplicate universities via AJAX.
     */
    public function findDuplicates(Request $request)
    {
        try {
            // Set execution time limit from environment or default to 600 seconds (10 minutes)
            $maxExecutionTime = env('PHP_MAX_EXECUTION_TIME', 600);
            set_time_limit((int)$maxExecutionTime);
            
            $threshold = $request->get('threshold', 80); // Similarity threshold percentage
            
            $universities = University::withCount('academics')
                ->with(['rankings.provider'])
                ->orderBy('name')
                ->get();
            
            $duplicateGroups = [];
            $exactDuplicateGroups = [];
            $processed = []; // Track which universities have been grouped
            
            foreach ($universities as $i => $uni1) {
                if (in_array($uni1->id, $processed)) continue;
                
                $group = [$uni1];
                $normalizedName1 = $this->normalizeName($uni1->name);
                $isExactMatch = false;
                
                foreach ($universities as $j => $uni2) {
                    if ($i >= $j || in_array($uni2->id, $processed)) continue;
                    
                    $normalizedName2 = $this->normalizeName($uni2->name);
                    
                    // Check for 100% exact match first
                    if ($normalizedName1 === $normalizedName2) {
                        $group[] = $uni2;
                        $processed[] = $uni2->id;
                        $isExactMatch = true;
                    } else {
                        // Calculate similarity for non-exact matches
                        similar_text($normalizedName1, $normalizedName2, $percent);
                        
                        if ($percent >= $threshold) {
                            $group[] = $uni2;
                            $processed[] = $uni2->id;
                        }
                    }
                }
                
                if (count($group) > 1) {
                    if ($isExactMatch) {
                        $exactDuplicateGroups[] = $group;
                    } else {
                        $duplicateGroups[] = $group;
                    }
                    $processed[] = $uni1->id;
                }
            }
            
            // Format for JSON response
            $countries = academic_options('countries') ?? [];
            
            $formatGroup = function($group) use ($countries) {
                return collect($group)->map(function($uni) use ($countries) {
                    $countryCode = $uni->country;
                    $countryName = $countryCode ? ($countries[$countryCode] ?? $countryCode) : null;
                    
                    return [
                        'id' => $uni->id,
                        'name' => $uni->name,
                        'country' => $countryName,
                        'country_code' => $countryCode,
                        'city' => $uni->city,
                        'status' => $uni->status,
                        'academics_count' => $uni->academics_count,
                        'created_at' => $uni->created_at ? $uni->created_at->format('Y-m-d H:i:s') : null,
                        'rankings' => $uni->rankings->map(function($r) {
                            return [
                                'id' => $r->id,
                                'provider' => $r->provider ? $r->provider->code : 'unknown',
                                'provider_name' => $r->provider ? $r->provider->name : 'Unknown',
                                'year' => $r->year,
                                'world_ranking' => $r->world_ranking,
                                'overall_score' => $r->overall_score,
                            ];
                        }),
                    ];
                });
            };
            
            $formattedExactGroups = [];
            foreach ($exactDuplicateGroups as $group) {
                $formattedExactGroups[] = $formatGroup($group);
            }
            
            $formattedGroups = [];
            foreach ($duplicateGroups as $group) {
                $formattedGroups[] = $formatGroup($group);
            }
            
            return response()->json([
                'success' => true,
                'exact_groups' => $formattedExactGroups,
                'groups' => $formattedGroups,
                'total_exact_groups' => count($formattedExactGroups),
                'total_groups' => count($formattedGroups),
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Find duplicates failed: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to find duplicates: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Normalize university name for comparison.
     */
    protected function normalizeName(string $name): string
    {
        $name = strtolower($name);
        // Remove common words that vary between entries
        $removeWords = ['university', 'of', 'the', 'college', 'institute', 'institution', 'school'];
        foreach ($removeWords as $word) {
            $name = preg_replace('/\b' . $word . '\b/', '', $name);
        }
        // Remove extra whitespace and special characters
        $name = preg_replace('/[^a-z0-9]/', '', $name);
        return trim($name);
    }

    /**
     * Merge duplicate universities into primary.
     */
    public function merge(Request $request)
    {
        // Only Super Admin can merge
        if (!auth()->user()->isSuperAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Only Super Admin can merge universities.'
            ], 403);
        }
        
        $validated = $request->validate([
            'primary_id' => 'required|exists:universities,id',
            'duplicate_ids' => 'required|array|min:1',
            'duplicate_ids.*' => 'exists:universities,id',
            'ranking_conflicts' => 'nullable|array', // User's choices for conflicts
        ]);
        
        $primaryId = $validated['primary_id'];
        $duplicateIds = $validated['duplicate_ids'];
        $rankingConflicts = $validated['ranking_conflicts'] ?? [];
        
        // Ensure primary is not in duplicates
        if (in_array($primaryId, $duplicateIds)) {
            return response()->json([
                'success' => false,
                'message' => 'Primary university cannot be in duplicates list.'
            ], 400);
        }
        
        $primary = University::findOrFail($primaryId);
        $duplicates = University::whereIn('id', $duplicateIds)->get();
        
        $mergedAcademics = 0;
        $mergedRankings = 0;
        $skippedRankings = 0;
        
        DB::beginTransaction();
        try {
            foreach ($duplicates as $duplicate) {
                // 1. Transfer all academics
                $academicsCount = $duplicate->academics()->count();
                $duplicate->academics()->update(['university_id' => $primaryId]);
                $mergedAcademics += $academicsCount;
                
                // 2. Handle rankings
                foreach ($duplicate->rankings as $dupRanking) {
                    // Check if primary has same provider+year
                    $existingRanking = $primary->rankings()
                        ->where('ranking_provider_id', $dupRanking->ranking_provider_id)
                        ->where('year', $dupRanking->year)
                        ->first();
                    
                    if (!$existingRanking) {
                        // No conflict - transfer ranking
                        $dupRanking->update(['university_id' => $primaryId]);
                        $mergedRankings++;
                    } else {
                        // Conflict exists - check user's choice
                        $conflictKey = "{$duplicate->id}_{$dupRanking->id}";
                        $choice = $rankingConflicts[$conflictKey] ?? 'skip';
                        
                        if ($choice === 'use_duplicate') {
                            // Replace primary's ranking with duplicate's
                            $existingRanking->delete();
                            $dupRanking->update(['university_id' => $primaryId]);
                            $mergedRankings++;
                        } else {
                            // Skip (keep primary's ranking)
                            $dupRanking->delete();
                            $skippedRankings++;
                        }
                    }
                }
                
                // 3. Soft delete the duplicate
                $duplicate->delete();
            }
            
            DB::commit();
            
            // Clear relevant caches
            Cache::forget('university_countries');
            Cache::forget('universities_active_count');
            Cache::forget('universities_with_academics_count');
            
            return response()->json([
                'success' => true,
                'message' => 'Universities merged successfully.',
                'stats' => [
                    'academics_transferred' => $mergedAcademics,
                    'rankings_transferred' => $mergedRankings,
                    'rankings_skipped' => $skippedRankings,
                    'duplicates_removed' => count($duplicates),
                ]
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('University merge failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Merge failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the bulk AI lookup page.
     */
    public function bulkAiLookupPage(Request $request)
    {
        // Check if user is Manager (view-only access)
        if (auth()->user()->isManager()) {
            return redirect()->route('universities.index')
                ->with('error', 'You do not have permission to perform bulk AI lookup. View-only access.');
        }

        // Get filter parameters
        $search = $request->query('search');
        $country = $request->query('country');
        $completenessLevels = $request->query('data_completeness', ['minimal', 'basic']);

        // Build query
        $query = University::query()
            ->where('status', 'active')
            ->orderBy('name');

        // Apply filters
        if (!empty($search)) {
            $query->search($search);
        }

        if (!empty($country)) {
            $query->where('country', $country);
        }

        if (!empty($completenessLevels)) {
            $query->byDataCompleteness($completenessLevels);
        }

        $universities = $query->get(['id', 'name', 'country', 'city', 'data_completeness', 'website_url']);

        // Get countries for filter dropdown
        $countries = University::distinct()
            ->whereNotNull('country')
            ->orderBy('country')
            ->pluck('country');

        // Get AI models from settings
        $aiModels = AppSetting::getEnabledModels();

        return view('universities.bulk-ai-lookup', [
            'universities' => $universities,
            'countries' => $countries,
            'aiModels' => $aiModels,
            'filters' => [
                'search' => $search,
                'country' => $country,
                'data_completeness' => $completenessLevels,
            ],
        ]);
    }

    /**
     * Process bulk AI lookup for multiple universities.
     */
    public function bulkAiLookup(Request $request)
    {
        // Check if user is Manager (view-only access)
        if (auth()->user()->isManager()) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to perform bulk AI lookup.',
            ], 403);
        }

        $validated = $request->validate([
            'university_ids' => 'required|array|min:1|max:100',
            'university_ids.*' => 'required|integer|exists:universities,id',
            'model_id' => 'required|string',
        ]);

        // Get API key
        $apiKey = AppSetting::getOpenRouterApiKey();
        if (empty($apiKey)) {
            return response()->json([
                'success' => false,
                'message' => 'OpenRouter API key is not configured. Please configure it in Settings > API Settings.',
            ], 400);
        }

        $results = [];
        $aiPromptService = app(\App\Services\AiPromptService::class);

        foreach ($validated['university_ids'] as $index => $universityId) {
            $university = University::find($universityId);
            
            if (!$university) {
                $results[] = [
                    'university_id' => $universityId,
                    'success' => false,
                    'message' => 'University not found',
                    'data' => null,
                ];
                continue;
            }

            try {
                // Build the search context
                $countryContext = $university->country ? " in {$university->country}" : '';

                $promptMessages = $aiPromptService->render('university_lookup', [
                    'university_name' => $university->name,
                    'country_context' => $countryContext,
                ]);

                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $apiKey,
                    'HTTP-Referer' => config('app.url'),
                    'X-Title' => 'SS Data - Bulk University Lookup',
                    'Content-Type' => 'application/json',
                ])->timeout(60)->post('https://openrouter.ai/api/v1/chat/completions', [
                    'model' => $validated['model_id'],
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => $promptMessages['system'],
                        ],
                        [
                            'role' => 'user',
                            'content' => $promptMessages['user'],
                        ],
                    ],
                    'max_tokens' => 2000,
                    'temperature' => 0.1,
                ]);

                if (!$response->successful()) {
                    $error = $response->json();
                    $results[] = [
                        'university_id' => $universityId,
                        'university_name' => $university->name,
                        'success' => false,
                        'message' => $error['error']['message'] ?? 'API request failed',
                        'data' => null,
                    ];
                    continue;
                }

                $data = $response->json();
                $content = $data['choices'][0]['message']['content'] ?? '';
                $universityData = $this->parseAiResponse($content);

                if ($universityData === null) {
                    $results[] = [
                        'university_id' => $universityId,
                        'university_name' => $university->name,
                        'success' => false,
                        'message' => 'Could not parse AI response',
                        'data' => null,
                    ];
                    continue;
                }

                // Extract usage info
                $usage = $data['usage'] ?? null;
                $usageInfo = null;
                if ($usage) {
                    $usageInfo = [
                        'prompt_tokens' => $usage['prompt_tokens'] ?? 0,
                        'completion_tokens' => $usage['completion_tokens'] ?? 0,
                        'total_tokens' => $usage['total_tokens'] ?? 0,
                    ];
                }

                $results[] = [
                    'university_id' => $universityId,
                    'university_name' => $university->name,
                    'success' => true,
                    'message' => 'Data retrieved successfully',
                    'data' => $universityData,
                    'usage' => $usageInfo,
                ];

            } catch (\Illuminate\Http\Client\ConnectionException $e) {
                $results[] = [
                    'university_id' => $universityId,
                    'university_name' => $university->name,
                    'success' => false,
                    'message' => 'Connection timeout',
                    'data' => null,
                ];
            } catch (\Exception $e) {
                \Log::error('Bulk AI Lookup Error for university ' . $universityId . ': ' . $e->getMessage());
                $results[] = [
                    'university_id' => $universityId,
                    'university_name' => $university->name,
                    'success' => false,
                    'message' => 'Error: ' . $e->getMessage(),
                    'data' => null,
                ];
            }

            // Add delay between requests to avoid rate limits (except for last item)
            if ($index < count($validated['university_ids']) - 1) {
                usleep(1500000); // 1.5 seconds
            }
        }

        return response()->json([
            'success' => true,
            'results' => $results,
            'summary' => [
                'total' => count($results),
                'successful' => count(array_filter($results, fn($r) => $r['success'])),
                'failed' => count(array_filter($results, fn($r) => !$r['success'])),
            ],
        ]);
    }

    /**
     * Save approved bulk AI lookup results.
     */
    public function bulkSaveResults(Request $request)
    {
        // Check if user is Manager (view-only access)
        if (auth()->user()->isManager()) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to save bulk AI lookup results.',
            ], 403);
        }

        $validated = $request->validate([
            'results' => 'required|array|min:1',
            'results.*.university_id' => 'required|integer|exists:universities,id',
            'results.*.data' => 'required|array',
        ]);

        $saved = 0;
        $errors = [];

        DB::beginTransaction();
        try {
            foreach ($validated['results'] as $result) {
                $university = University::find($result['university_id']);
                if (!$university) {
                    $errors[] = "University ID {$result['university_id']} not found";
                    continue;
                }

                $data = $result['data'];
                
                // Only update fields that are currently empty/null (don't overwrite existing data)
                $fieldsToUpdate = [];
                foreach ($data as $field => $value) {
                    if ($value !== null && $value !== '') {
                        $currentValue = $university->$field ?? null;
                        if ($currentValue === null || $currentValue === '') {
                            $fieldsToUpdate[$field] = $value;
                        }
                    }
                }

                if (!empty($fieldsToUpdate)) {
                    // Set data source to ai-generated
                    $fieldsToUpdate['data_source'] = 'ai-generated';
                    
                    $university->update($fieldsToUpdate);
                    
                    // Recalculate data completeness
                    $university->updateDataCompleteness();
                    
                    $saved++;
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Successfully saved data for {$saved} universities.",
                'saved' => $saved,
                'errors' => $errors,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Bulk Save Results Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to save results: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the bulk subject tagging page.
     */
    public function bulkSubjectTaggingPage(Request $request)
    {
        // Check if user is Manager (view-only access)
        if (auth()->user()->isManager()) {
            return redirect()->route('universities.index')
                ->with('error', 'You do not have permission to perform bulk subject tagging. View-only access.');
        }

        // Get filter parameters
        $search = $request->query('search');
        $country = $request->query('country');
        $completenessLevels = $request->query('data_completeness', []);
        $taggedStatus = $request->query('tagged_status', 'untagged'); // all, tagged, untagged

        // Build query
        $query = University::query()
            ->withCount('subjects')
            ->where('status', 'active')
            ->orderBy('name');

        // Apply filters
        if (!empty($search)) {
            $query->search($search);
        }

        if (!empty($country)) {
            $query->where('country', $country);
        }

        if (!empty($completenessLevels)) {
            $query->byDataCompleteness($completenessLevels);
        }

        // Filter by tagged status
        if ($taggedStatus === 'tagged') {
            $query->has('subjects');
        } elseif ($taggedStatus === 'untagged') {
            $query->doesntHave('subjects');
        }

        $universities = $query->get(['id', 'name', 'country', 'city', 'data_completeness', 'subject_strengths']);

        // Get countries for filter dropdown
        $countries = University::distinct()
            ->whereNotNull('country')
            ->orderBy('country')
            ->pluck('country');

        // Get AI models from settings
        $aiModels = AppSetting::getEnabledModels();

        return view('universities.bulk-subject-tagging', [
            'universities' => $universities,
            'countries' => $countries,
            'aiModels' => $aiModels,
            'filters' => [
                'search' => $search,
                'country' => $country,
                'data_completeness' => $completenessLevels,
                'tagged_status' => $taggedStatus,
            ],
        ]);
    }

    /**
     * Process bulk subject tagging for a single university via AJAX.
     */
    public function bulkSubjectTagging(Request $request)
    {
        // Check if user is Manager (view-only access)
        if (auth()->user()->isManager()) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to perform bulk subject tagging.',
            ], 403);
        }

        $validated = $request->validate([
            'university_id' => 'required|integer|exists:universities,id',
            'model_id' => 'required|string',
        ]);

        // Get API key
        $apiKey = AppSetting::getOpenRouterApiKey();
        if (empty($apiKey)) {
            return response()->json([
                'success' => false,
                'message' => 'OpenRouter API key is not configured. Please configure it in Settings > API Settings.',
            ], 400);
        }

        // Check if model is valid
        $enabledModelIds = AppSetting::getEnabledModelIds();
        if (!in_array($validated['model_id'], $enabledModelIds)) {
            return response()->json([
                'success' => false,
                'message' => 'Selected AI model is not enabled.',
            ], 400);
        }

        $university = University::with('subjects')->find($validated['university_id']);
        
        if (!$university) {
            return response()->json([
                'success' => false,
                'message' => 'University not found',
            ], 404);
        }

        try {
            // Use the UniversitySubjectTaggerService
            $taggerService = app(\App\Services\UniversitySubjectTaggerService::class);
            $suggestions = $taggerService->suggestSubjects($university, $validated['model_id']);

            if (empty($suggestions)) {
                return response()->json([
                    'success' => true,
                    'university_id' => $university->id,
                    'university_name' => $university->name,
                    'suggestions' => [],
                    'current_subjects_count' => $university->subjects->count(),
                    'message' => 'No subjects suggested by AI',
                ]);
            }

            return response()->json([
                'success' => true,
                'university_id' => $university->id,
                'university_name' => $university->name,
                'suggestions' => $suggestions,
                'current_subjects_count' => $university->subjects->count(),
                'message' => count($suggestions) . ' subjects suggested',
            ]);

        } catch (\Exception $e) {
            \Log::error('Bulk Subject Tagging Error for university ' . $university->id . ': ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'university_id' => $university->id,
                'university_name' => $university->name,
                'message' => 'Error: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Save approved bulk subject tagging results.
     */
    public function bulkSubjectTaggingSave(Request $request)
    {
        // Check if user is Manager (view-only access)
        if (auth()->user()->isManager()) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to save bulk subject tagging results.',
            ], 403);
        }

        $validated = $request->validate([
            'results' => 'required|array|min:1',
            'results.*.university_id' => 'required|integer|exists:universities,id',
            'results.*.subjects' => 'required|array|min:1',
            'results.*.subjects.*.subject_id' => 'required|integer|exists:subjects,id',
            'results.*.subjects.*.strength' => 'required|in:strong,moderate,weak',
            'results.*.subjects.*.confidence' => 'required|numeric|min:0|max:1',
        ]);

        $saved = 0;
        $totalSubjects = 0;
        $errors = [];

        DB::beginTransaction();
        try {
            foreach ($validated['results'] as $result) {
                $university = University::find($result['university_id']);
                if (!$university) {
                    $errors[] = "University ID {$result['university_id']} not found";
                    continue;
                }

                // Use syncWithoutDetaching to ADD subjects without removing existing ones
                $syncData = [];
                foreach ($result['subjects'] as $subjectData) {
                    $syncData[$subjectData['subject_id']] = [
                        'strength' => $subjectData['strength'],
                        'source' => 'ai_suggested',
                        'confidence' => $subjectData['confidence'],
                        'updated_at' => now(),
                    ];
                    $totalSubjects++;
                }

                $university->subjects()->syncWithoutDetaching($syncData);
                $saved++;
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Successfully tagged {$saved} universities with {$totalSubjects} subjects.",
                'universities_saved' => $saved,
                'subjects_added' => $totalSubjects,
                'errors' => $errors,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Bulk Subject Tagging Save Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to save results: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Validation rules for university.
     */
    protected function validationRules($id = null)
    {
        return [
            'name' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'city' => 'nullable|string|max:255',
            'established_year' => 'nullable|integer|min:1000|max:' . (date('Y') + 10),
            'website_url' => 'nullable|url|max:255',
            'type' => 'nullable|in:public,private,private_non_profit',
            'status' => 'required|in:active,inactive',
            'data_source' => 'nullable|string|max:255',
            'qs_world_ranking' => 'nullable|integer|min:1',
            'qs_asia_ranking' => 'nullable|integer|min:1',
            'qs_overall_score' => 'nullable|numeric|min:0|max:100',
            'academic_reputation_score' => 'nullable|numeric|min:0|max:100',
            'employer_reputation_score' => 'nullable|numeric|min:0|max:100',
            'faculty_student_ratio_score' => 'nullable|numeric|min:0|max:100',
            'citations_per_faculty_score' => 'nullable|numeric|min:0|max:100',
            'international_faculty_ratio_score' => 'nullable|numeric|min:0|max:100',
            'international_student_ratio_score' => 'nullable|numeric|min:0|max:100',
            'international_research_network_score' => 'nullable|numeric|min:0|max:100',
            'employment_outcomes_score' => 'nullable|numeric|min:0|max:100',
            'sustainability_score' => 'nullable|numeric|min:0|max:100',
            'total_students' => 'nullable|integer|min:0',
            'total_faculty' => 'nullable|integer|min:0',
            'international_students_count' => 'nullable|integer|min:0',
            'international_faculty_count' => 'nullable|integer|min:0',
            'research_output' => 'nullable|in:very_high,high,medium,low',
            'subject_strengths' => 'nullable|string',
            'affiliations' => 'nullable|string',
            'accreditations' => 'nullable|string',
            'logo_url' => 'nullable|url|max:255',
            'description' => 'nullable|string',
            'notes' => 'nullable|string',
        ];
    }
}
