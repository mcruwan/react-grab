<?php

namespace App\Http\Controllers;

use App\Models\Academic;
use App\Models\AcademicEmail;
use App\Models\University;
use App\Models\QsSurvey;
use App\Models\QsSurveyParticipation;
use App\Services\AcademicGeneratorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;

class AcademicController extends Controller
{
    /**
     * Display a listing of academics with advanced filtering.
     */
    public function index(Request $request)
    {
        $sessionPrefix = 'academics_index_';
        $filterKeys = [
            'search', 'university_id', 'country', 'status', 
            'regional_knowledge_main', 'broad_subject_categories', 
            'years_min', 'years_max', 'research', 'teaching', 
            'administration', 'consent_status', 'surveys', 'include_deleted',
            'sort', 'direction', 'per_page'
        ];

        // Reset filters if requested
        if ($request->has('clear_filters')) {
            foreach ($filterKeys as $key) {
                $request->session()->forget($sessionPrefix . $key);
            }
            $request->session()->save();
            return redirect()->route('academics.index');
        }

        // Define which keys are filters (to distinguish from pagination/sorting)
        $checkboxKeys = ['research', 'teaching', 'administration', 'include_deleted'];
        
        // Handle persistent filters in session
        // If the request has any filter keys in the query string, we update the session.
        $hasAnyFilterInQuery = false;
        foreach ($filterKeys as $key) {
            if ($request->query->has($key)) {
                $hasAnyFilterInQuery = true;
                $value = $request->query($key);
                
                if (in_array($key, $checkboxKeys)) {
                    $value = $request->boolean($key);
                }
                
                if ($value === '' || $value === null || (is_array($value) && empty($value))) {
                    $request->session()->forget($sessionPrefix . $key);
                } else {
                    $request->session()->put($sessionPrefix . $key, $value);
                }
            } elseif ($request->session()->has($sessionPrefix . $key)) {
                // Inject from session into request query so components and request() calls work
                $request->query->set($key, $request->session()->get($sessionPrefix . $key));
            }
        }
        
        // Special case for checkbox clearing: if we are submitting the filter form (detected by presence of any filter key),
        // but a checkbox is missing from the query string, it means it was unchecked.
        if ($hasAnyFilterInQuery) {
            foreach ($checkboxKeys as $key) {
                if (!$request->query->has($key)) {
                    $request->session()->forget($sessionPrefix . $key);
                    $request->query->remove($key);
                }
            }
        }
        
        $request->session()->save();

        // Retrieve values from request (which now contains session values)
        $search = $request->query('search');
        $university_id = $request->query('university_id');
        $country = $request->query('country');
        $status = $request->query('status');
        $regional_knowledge_main = $request->query('regional_knowledge_main', []);
        $broad_subject_categories = $request->query('broad_subject_categories', []);
        $years_min = $request->query('years_min');
        $years_max = $request->query('years_max');
        $research = $request->boolean('research');
        $teaching = $request->boolean('teaching');
        $administration = $request->boolean('administration');
        $consent_status = $request->query('consent_status');
        $surveys = $request->query('surveys', []);
        $include_deleted = $request->boolean('include_deleted');
        $sortField = $request->query('sort', 'created_at');
        $sortDirection = $request->query('direction', 'desc');
        $perPage = $request->query('per_page', 25);

        $query = Academic::with(['university', 'emails']);

        // Search
        if (!empty($search)) {
            $query->search($search);
        }

        // Filters
        if (!empty($university_id)) {
            $query->where('university_id', $university_id);
        }

        if (!empty($country)) {
            $query->where('country', $country);
        }

        if (!empty($status)) {
            $query->where('status', $status);
        }

        if (!empty($regional_knowledge_main)) {
            $query->whereIn('regional_knowledge_main', (array)$regional_knowledge_main);
        }

        if (!empty($broad_subject_categories)) {
            // Filter by JSON array - find academics with ANY of the selected categories
            $categories = (array)$broad_subject_categories;
            $query->where(function($q) use ($categories) {
                foreach ($categories as $category) {
                    $q->orWhereJsonContains('broad_subject_categories', $category);
                }
            });
        }

        if (!empty($years_min)) {
            $query->where('years_in_academia', '>=', $years_min);
        }

        if (!empty($years_max)) {
            $query->where('years_in_academia', '<=', $years_max);
        }

        if ($research) {
            $query->where('research', true);
        }

        if ($teaching) {
            $query->where('teaching', true);
        }

        if ($administration) {
            $query->where('administration', true);
        }

        if (!empty($consent_status)) {
            $query->where('consent_status', $consent_status);
        }

        // Filter by QS Survey participation
        if (!empty($surveys)) {
            $surveyIds = (array)$surveys;
            
            // Find academics who participated in the selected surveys
            $query->whereHas('qsSurveyParticipations', function($q) use ($surveyIds) {
                $q->whereIn('qs_survey_id', $surveyIds);
            });
        }

        // Include deleted if requested
        if ($include_deleted) {
            $query->withTrashed();
        }

        // Sorting
        $query->orderBy($sortField, $sortDirection);

        // Execute query
        $academics = $query->paginate($perPage)->withQueryString();

        // Get filter options (cached for 1 hour)
        $countries = Cache::remember('academic_countries', 3600, function() {
            return Academic::select('country')
                ->distinct()
                ->orderBy('country')
                ->pluck('country');
        });

        // Calculate statistics (cached for 5 minutes to reduce database load)
        $activeAcademicsCount = Cache::remember('academics_active_count', 300, function() {
            return Academic::where('status', 'active')->count();
        });
        
        $verifiedAcademicsCount = Cache::remember('academics_verified_count', 300, function() {
            return AcademicEmail::whereNotNull('verified_at')
                ->distinct()
                ->count('academic_id');
        });
        
        $researchAcademicsCount = Cache::remember('academics_research_count', 300, function() {
            return Academic::where('research', true)->count();
        });

        // Get QS Surveys for filter dropdown
        $qsSurveys = QsSurvey::orderBy('year', 'desc')->get();

        // Get University name if university_id is set for filter label
        $selectedUniversityName = null;
        if (!empty($university_id)) {
            $selectedUniversityName = University::where('id', $university_id)->value('name');
        }

        return view('academics.index', compact(
            'academics', 'countries', 'activeAcademicsCount', 
            'verifiedAcademicsCount', 'researchAcademicsCount', 'qsSurveys',
            'search', 'university_id', 'country', 'status', 
            'regional_knowledge_main', 'broad_subject_categories', 
            'years_min', 'years_max', 'research', 'teaching', 
            'administration', 'consent_status', 'surveys', 'include_deleted',
            'sortField', 'sortDirection', 'perPage', 'selectedUniversityName'
        ));
    }

    /**
     * Show the form for creating a new academic.
     */
    public function create()
    {
        // Check if user is Manager (view-only access)
        if (auth()->user()->isManager()) {
            return redirect()->route('academics.index')
                ->with('error', 'You do not have permission to create academics. View-only access.');
        }

        return view('academics.create');
    }

    /**
     * Store a newly created academic.
     */
    public function store(Request $request)
    {
        // Check if user is Manager (view-only access)
        if (auth()->user()->isManager()) {
            return redirect()->route('academics.index')
                ->with('error', 'You do not have permission to create academics. View-only access.');
        }

        $validated = $this->validateAcademic($request);

        // Check for duplicates
        if ($this->findPotentialDuplicates($validated)->isNotEmpty()) {
            $request->session()->flash('warning', 'Potential duplicates found. Review before saving.');
        }

        DB::beginTransaction();
        try {
            // Handle photo upload
            if ($request->hasFile('profile_photo')) {
                $validated['profile_photo'] = $this->handlePhotoUpload($request->file('profile_photo'));
            }

            // Decode subject_sub_specializations from JSON string to array
            if (isset($validated['subject_sub_specializations']) && is_string($validated['subject_sub_specializations'])) {
                $validated['subject_sub_specializations'] = json_decode($validated['subject_sub_specializations'], true) ?: [];
            }

            // Create academic
            $academic = Academic::create($validated);

            // Create emails
            if (!empty($validated['emails'])) {
                foreach ($validated['emails'] as $emailData) {
                    if (!empty($emailData['email'])) {
                        $academic->emails()->create([
                            'email' => $emailData['email'],
                            'status' => $emailData['status'] ?? 'active',
                        ]);
                    }
                }
            }

            DB::commit();

            // Cache is cleared automatically by AcademicObserver

            return redirect()->route('academics.show', $academic)
                ->with('success', 'Academic created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            
            // Delete uploaded photo if transaction fails
            if (isset($validated['profile_photo'])) {
                Storage::disk('public')->delete($validated['profile_photo']);
            }

            return back()->withInput()->withErrors(['error' => 'Failed to create academic: ' . $e->getMessage()]);
        }
    }

    /**
     * Display the specified academic.
     */
    public function show(Academic $academic)
    {
        $academic->load(['university', 'emails', 'activityLogs' => function($query) {
            $query->with('user')->latest()->take(20);
        }]);

        return view('academics.show', compact('academic'));
    }

    /**
     * Get academic details for AJAX modal view.
     */
    public function quickView(Academic $academic)
    {
        $academic->load(['university', 'emails']);

        return response()->json([
            'success' => true,
            'academic' => $academic
        ]);
    }

    /**
     * Show the form for editing the academic.
     */
    public function edit(Academic $academic)
    {
        // Check if user is Manager (view-only access)
        if (auth()->user()->isManager()) {
            return redirect()->route('academics.show', $academic)
                ->with('error', 'You do not have permission to edit academics. View-only access.');
        }

        $academic->load('emails');
        return view('academics.edit', compact('academic'));
    }

    /**
     * Show the metadata edit tab for the academic.
     */
    public function editMetadata(Academic $academic)
    {
        // Check if user is Manager (view-only access)
        if (auth()->user()->isManager()) {
            return redirect()->route('academics.show', $academic)
                ->with('error', 'You do not have permission to edit academics. View-only access.');
        }

        $academic->load(['activityLogs' => function($query) {
            $query->with('user')->latest()->take(20);
        }]);
        
        return view('academics.edit-metadata', compact('academic'));
    }

    /**
     * Show the participation section for the academic.
     */
    public function showParticipation(Academic $academic)
    {
        // Load participations with related survey and URLs
        $academic->load(['qsSurveyParticipations' => function($query) {
            $query->with(['survey', 'surveyUrls'])
                  ->orderBy('created_at', 'desc');
        }]);

        // Calculate statistics
        $participations = $academic->qsSurveyParticipations;
        $stats = [
            'total' => $participations->count(),
            'pending' => $participations->where('status', 'pending')->count(),
            'in_progress' => $participations->where('status', 'in_progress')->count(),
            'completed' => $participations->where('status', 'completed')->count(),
        ];

        return view('academics.participation', compact('academic', 'stats'));
    }

    /**
     * Update the specified academic.
     */
    public function update(Request $request, Academic $academic)
    {
        // Debug logging
        \Illuminate\Support\Facades\Log::info('Academic Update Started', [
            'academic_id' => $academic->id,
            'request_data' => $request->except(['_token', '_method', 'profile_photo']),
            'has_file' => $request->hasFile('profile_photo'),
        ]);

        // Check if user is Manager (view-only access)
        if (auth()->user()->isManager()) {
            return redirect()->route('academics.show', $academic)
                ->with('error', 'You do not have permission to edit academics. View-only access.');
        }

        $validated = $this->validateAcademic($request, $academic->id);

        DB::beginTransaction();
        try {
            // Handle photo upload
            if ($request->hasFile('profile_photo')) {
                // Delete old photo
                if ($academic->profile_photo) {
                    Storage::disk('public')->delete($academic->profile_photo);
                }
                $validated['profile_photo'] = $this->handlePhotoUpload($request->file('profile_photo'));
            }

            // Decode subject_sub_specializations from JSON string to array
            if (isset($validated['subject_sub_specializations']) && is_string($validated['subject_sub_specializations'])) {
                $validated['subject_sub_specializations'] = json_decode($validated['subject_sub_specializations'], true) ?: [];
            }

            // Update academic
            $academic->update($validated);

            \Illuminate\Support\Facades\Log::info('Academic Updated Successfully', [
                'academic_id' => $academic->id,
                'changed_fields' => $academic->getChanges(),
            ]);

            // Sync emails
            if (isset($validated['emails'])) {
                $this->syncEmails($academic, $validated['emails']);
            }

            DB::commit();

            // Cache is cleared automatically by AcademicObserver

            return redirect()->route('academics.show', $academic)
                ->with('success', 'Academic updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            \Illuminate\Support\Facades\Log::error('Academic Update Failed', [
                'academic_id' => $academic->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return back()->withInput()->withErrors(['error' => 'Failed to update academic: ' . $e->getMessage()]);
        }
    }

    /**
     * Soft delete the academic.
     */
    public function destroy(Academic $academic)
    {
        // Check if user is Super Admin (only Super Admin can delete)
        if (!auth()->user()->isSuperAdmin()) {
            return redirect()->route('academics.index')
                ->with('error', 'You do not have permission to delete academics. Super Admin access required.');
        }

        $academic->delete();

        // Cache is cleared automatically by AcademicObserver

        return redirect()->route('academics.index')
            ->with('success', 'Academic deleted successfully.');
    }

    /**
     * Restore a soft-deleted academic.
     */
    public function restore($id)
    {
        $academic = Academic::withTrashed()->findOrFail($id);
        $academic->restore();

        return redirect()->route('academics.show', $academic)
            ->with('success', 'Academic restored successfully.');
    }

    /**
     * Verify an email address.
     */
    public function verifyEmail(Academic $academic, AcademicEmail $email)
    {
        if ($email->academic_id !== $academic->id) {
            abort(403, 'Unauthorized');
        }

        $email->update(['verified_at' => now()]);

        return back()->with('success', 'Email verified successfully.');
    }

    /**
     * Find potential duplicates.
     */
    public function findDuplicates(Request $request)
    {
        $duplicates = Academic::select('given_name', 'family_name', 'university_id', DB::raw('COUNT(*) as count'))
            ->groupBy('given_name', 'family_name', 'university_id')
            ->having('count', '>', 1)
            ->with('university')
            ->get();

        return view('academics.duplicates', compact('duplicates'));
    }

    /**
     * Validate academic data.
     */
    protected function validateAcademic(Request $request, $academicId = null)
    {
        // Get available options from database for validation
        $countries = array_keys(academic_options('countries'));
        $expertiseRegions = array_keys(academic_options('expertise_regions'));
        $mainRegions = array_keys(academic_options('regional_knowledge_main'));
        $broadCategories = array_keys(academic_options('broad_subject_categories'));
        $specificSubjects = array_keys(academic_options('specific_subjects'));
        $jobClassifications = array_keys(academic_options('job_classifications'));

        // Get US states and Chinese provinces for validation
        $usStates = array_keys(academic_options('us_states', []));
        $chineseProvinces = array_keys(academic_options('chinese_provinces', []));
        $stateProvinceOptions = array_merge($usStates, $chineseProvinces);

        $rules = [
            'given_name' => 'required|string|max:255',
            'family_name' => 'required|string|max:255',
            'title' => 'nullable|in:mr,ms,mrs,dr,prof',
            'gender' => 'nullable|in:male,female,other,prefer_not_to_say',
            'country' => 'required|in:' . implode(',', $countries),
            'expertise_region' => 'required|in:' . implode(',', $expertiseRegions),
            'state_province' => 'nullable|in:' . implode(',', $stateProvinceOptions), // Conditional for USA/China
            'phone_number' => 'nullable|string|max:255',
            'preferred_language' => 'nullable|string|max:255',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'department' => 'nullable|string|max:255',
            'job_title' => 'nullable|string|max:255',
            'job_classification' => 'required|in:' . implode(',', $jobClassifications),
            'academic_rank' => 'nullable|in:assistant_professor,associate_professor,full_professor,lecturer,senior_lecturer,researcher,postdoc,other',
            'location' => 'nullable|string|max:255',
            'university_id' => 'nullable|exists:universities,id',
            'years_in_academia' => 'nullable|integer|min:0|max:70',
            'regional_knowledge_main' => 'required|in:' . implode(',', $mainRegions),
            'regional_knowledge_sub' => 'nullable|string|max:255',
            'broad_subject_categories' => 'required|array|min:1|max:2', // Max 2 categories per QS Survey
            'broad_subject_categories.*' => 'in:' . implode(',', $broadCategories),
            'specific_subject_1' => 'nullable|in:' . implode(',', $specificSubjects),
            'specific_subject_2' => 'nullable|in:' . implode(',', $specificSubjects),
            'subject_sub_specializations' => 'nullable|json', // JSON string of sub-specializations
            'specialized_in' => 'nullable|string',
            'research' => 'boolean',
            'teaching' => 'boolean',
            'administration' => 'boolean',
            'other' => 'boolean',
            'orcid_id' => 'nullable|string|max:255' . ($academicId ? "|unique:academics,orcid_id,{$academicId}" : '|unique:academics,orcid_id'),
            'website_url' => 'nullable|url|max:255',
            'linkedin_url' => 'nullable|url|max:255',
            'publications_count' => 'nullable|integer|min:0',
            'h_index' => 'nullable|integer|min:0',
            'status' => 'required|in:active,inactive,do_not_contact',
            'source_recruitment_method' => 'nullable|string|max:255',
            'consent_status' => 'required|in:consent_given,withdrawn,pending',
            'last_contacted_date' => 'nullable|date',
            'influenced_decision' => 'nullable|string',
            'social_engagement' => 'nullable|in:strongly_agree,agree,neutral,disagree,strongly_disagree',
            'notes' => 'nullable|string',
            'emails' => 'nullable|array',
            'emails.*.email' => 'required_with:emails|email|distinct',
            'emails.*.status' => 'nullable|in:active,inactive',
        ];

        return $request->validate($rules);
    }

    /**
     * Handle photo upload and resize.
     */
    protected function handlePhotoUpload($file)
    {
        $filename = uniqid('academic_') . '.' . $file->getClientOriginalExtension();
        $path = 'academic_photos/' . $filename;

        // Resize and save image
        $image = Image::read($file);
        $image->scale(width: 400);
        Storage::disk('public')->put($path, (string) $image->encode());

        return $path;
    }

    /**
     * Sync emails for an academic.
     */
    protected function syncEmails(Academic $academic, array $emails)
    {
        $existingEmails = $academic->emails->keyBy('id');
        $submittedEmailIds = collect($emails)->pluck('id')->filter();

        // Delete emails not in submitted data
        $existingEmails->except($submittedEmailIds->toArray())->each->delete();

        // Update or create emails
        foreach ($emails as $emailData) {
            if (empty($emailData['email'])) continue;

            if (isset($emailData['id']) && $existingEmails->has($emailData['id'])) {
                // Update existing
                $existingEmails[$emailData['id']]->update([
                    'email' => $emailData['email'],
                    'status' => $emailData['status'] ?? 'active',
                ]);
            } else {
                // Create new
                $academic->emails()->create([
                    'email' => $emailData['email'],
                    'status' => $emailData['status'] ?? 'active',
                ]);
            }
        }
    }

    /**
     * Find potential duplicates for validation.
     */
    protected function findPotentialDuplicates(array $validated)
    {
        $query = Academic::where('given_name', $validated['given_name'])
            ->where('family_name', $validated['family_name']);

        if (!empty($validated['university_id'])) {
            $query->where('university_id', $validated['university_id']);
        }

        return $query->limit(5)->get();
    }

    /**
     * Generate an academic profile using AI.
     */
    public function generateWithAi(Request $request)
    {
        // Check if user is Manager (view-only access)
        if (auth()->user()->isManager()) {
            return response()->json([
                'success' => false,
                'error' => 'You do not have permission to generate academics. View-only access.',
            ], 403);
        }

        $validated = $request->validate([
            'university_id' => 'required|exists:universities,id',
            'subject_area' => 'nullable|string|in:arts_humanities,engineering_technology,life_sciences_medicine,natural_sciences,social_sciences_management',
            'seniority' => 'nullable|string|in:junior,mid,senior,qs_optimized',
            'model' => 'nullable|string|max:100',
            'use_name_database' => 'nullable|boolean',
        ]);

        $university = University::findOrFail($validated['university_id']);
        $service = new AcademicGeneratorService();

        try {
            $generatedData = $service->generate(
                $university,
                $validated['subject_area'] ?? null,
                $validated['seniority'] ?? null,
                $validated['model'] ?? null,
                $request->boolean('use_name_database', false)
            );
            
            // Get the prompt and model used for debugging/display
            $promptUsed = $service->getLastPrompt();
            $modelUsed = $service->getLastModelId();
            
            // Convert country name to code if needed
            $countryCode = $this->normalizeCountryCode($generatedData['country']);
            
            // Create the academic record in database
            $academic = Academic::create([
                'given_name' => $generatedData['given_name'],
                'family_name' => $generatedData['family_name'],
                'title' => $generatedData['title'],
                'gender' => $generatedData['gender'],
                'country' => $countryCode,
                'university_id' => $university->id,
                'job_classification' => $generatedData['job_classification'],
                'academic_rank' => $generatedData['academic_rank'] ?? null,
                'job_title' => $generatedData['job_title'],
                'department' => $generatedData['department'],
                'years_in_academia' => $generatedData['years_in_academia'],
                'regional_knowledge_main' => $generatedData['regional_knowledge_main'],
                'regional_knowledge_sub' => $generatedData['regional_knowledge_sub'] ?? null,
                'broad_subject_categories' => $generatedData['broad_subject_categories'],
                'specific_subject_1' => $generatedData['specific_subject_1'],
                'specific_subject_2' => $generatedData['specific_subject_2'] ?? null,
                'subject_sub_specializations' => $generatedData['subject_sub_specializations'] ?? [],
                'specialized_in' => $generatedData['specialized_in'] ?? null,
                'research' => $generatedData['research'] ?? true,
                'teaching' => $generatedData['teaching'] ?? true,
                'administration' => $generatedData['administration'] ?? false,
                'publications_count' => $generatedData['publications_count'] ?? null,
                'h_index' => $generatedData['h_index'] ?? null,
                'preferred_language' => $generatedData['preferred_language'] ?? 'English',
                'expertise_region' => $countryCode, // Same as country
                'status' => 'draft', // Mark as draft until user confirms
                'consent_status' => 'pending',
                'source_recruitment_method' => 'ai_generated',
            ]);

            // Store the prompt in session for display on edit page
            session()->put('ai_generation_prompt_' . $academic->id, [
                'prompt' => $promptUsed,
                'model' => $modelUsed,
                'university' => $university->name,
                'generated_at' => now()->toDateTimeString(),
            ]);

            return response()->json([
                'success' => true,
                'academic_id' => $academic->id,
                'redirect_url' => route('academics.edit', $academic) . '?ai_generated=1',
                'message' => 'Profile generated successfully. Redirecting to edit page...',
            ]);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('AI Generation Error', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Normalize country value to 2-letter code.
     * Handles cases where AI returns full country name instead of code.
     */
    protected function normalizeCountryCode(string $country): string
    {
        // If already a 2-letter code, return as-is
        if (strlen($country) === 2) {
            return strtoupper($country);
        }
        
        // Build reverse lookup: country name -> code
        $countries = academic_options('countries', []);
        $nameToCodes = array_flip($countries);
        
        // Try exact match first
        if (isset($nameToCodes[$country])) {
            return $nameToCodes[$country];
        }
        
        // Try case-insensitive match
        foreach ($countries as $code => $name) {
            if (strcasecmp($name, $country) === 0) {
                return $code;
            }
            // Also check if the input contains the country name
            if (stripos($country, $name) !== false || stripos($name, $country) !== false) {
                return $code;
            }
        }
        
        // Default fallback - return first 2 chars uppercase (best effort)
        return strtoupper(substr($country, 0, 2));
    }

    /**
     * Delete an AI-generated draft academic profile.
     */
    public function discardAiGenerated(Academic $academic)
    {
        // Check if user is Manager (view-only access)
        if (auth()->user()->isManager()) {
            return redirect()->back()->with('error', 'You do not have permission to delete academics.');
        }

        // Only allow discarding draft/AI-generated profiles
        if ($academic->status !== 'draft' && $academic->source_recruitment_method !== 'ai_generated') {
            return redirect()->back()->with('error', 'This profile cannot be discarded.');
        }

        $academic->forceDelete(); // Permanently delete, don't soft delete

        return redirect()->route('academics.index')->with('success', 'AI-generated profile discarded.');
    }

    /**
     * Analyze academic profile completeness for AI completion feature.
     */
    public function analyzeProfile(Academic $academic)
    {
        try {
            // Load university relationship if not already loaded
            if (!$academic->relationLoaded('university')) {
                $academic->load('university');
            }
            
            $service = app(AcademicGeneratorService::class);
            $analysis = $service->analyzeProfileCompleteness($academic);
            
            return response()->json($analysis);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error analyzing profile', [
                'academic_id' => $academic->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            return response()->json([
                'error' => 'Failed to analyze profile: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Complete academic profile using AI for selected fields.
     */
    public function completeWithAi(Request $request, Academic $academic)
    {
        $request->validate([
            'fields' => 'required|array',
            'fields.*' => 'string',
            'model' => 'nullable|string',
            'save' => 'nullable|boolean',
            'accepted_fields' => 'nullable|array',
        ]);

        try {
            // Load university relationship if not already loaded
            if (!$academic->relationLoaded('university')) {
                $academic->load('university');
            }
            
            $service = app(AcademicGeneratorService::class);
            
            // If this is just generation (not saving)
            if (!$request->input('save', false)) {
                $generated = $service->completeProfile(
                    $academic,
                    $request->fields,
                    $request->model
                );
                
                return response()->json([
                    'success' => true,
                    'data' => $generated,
                ]);
            }
            
            // If saving to database
            $acceptedFields = $request->input('accepted_fields', []);
            
            if (empty($acceptedFields)) {
                return response()->json([
                    'success' => false,
                    'error' => 'No fields selected to save',
                ], 400);
            }
            
            \Illuminate\Support\Facades\Log::info('AI Profile Completion - Starting save', [
                'academic_id' => $academic->id,
                'fields_to_save' => array_keys($acceptedFields),
                'data' => $acceptedFields,
            ]);
            
            try {
                // List of known fillable fields for validation
                $fillableFields = [
                    'given_name', 'family_name', 'title', 'gender', 'country', 'expertise_region',
                    'state_province', 'phone_number', 'preferred_language', 'profile_photo',
                    'department', 'job_title', 'job_classification', 'academic_rank', 'location',
                    'university_id', 'years_in_academia', 'regional_knowledge_main', 'regional_knowledge_sub',
                    'broad_subject_categories', 'specific_subject_1', 'specific_subject_2',
                    'subject_sub_specializations', 'specialized_in', 'research', 'teaching',
                    'administration', 'other', 'orcid_id', 'website_url', 'linkedin_url',
                    'publications_count', 'h_index', 'influenced_decision', 'social_engagement',
                    'status', 'consent_status', 'source_recruitment_method', 'notes'
                ];
                
                // Get valid option values for validation
                $options = academic_options();
                
                // Update the academic record with accepted fields
                foreach ($acceptedFields as $field => $value) {
                    // Skip invalid fields
                    if (!in_array($field, $fillableFields)) {
                        \Illuminate\Support\Facades\Log::warning('Skipping unfillable field', [
                            'field' => $field,
                            'academic_id' => $academic->id,
                        ]);
                        continue;
                    }
                    
                    // Validate option fields against allowed values
                    if ($field === 'regional_knowledge_main' && !empty($value)) {
                        $validRegions = array_keys($options['regional_knowledge_main'] ?? []);
                        if (!in_array($value, $validRegions)) {
                            \Illuminate\Support\Facades\Log::warning('Invalid regional_knowledge_main value, defaulting to all_regions', [
                                'field' => $field,
                                'invalid_value' => $value,
                                'valid_options' => $validRegions,
                                'academic_id' => $academic->id,
                            ]);
                            $value = 'all_regions'; // Default to all_regions if invalid
                        }
                    }
                    
                    if ($field === 'academic_rank' && !empty($value)) {
                        $validRanks = array_keys($options['academic_ranks'] ?? []);
                        if (!in_array($value, $validRanks)) {
                            \Illuminate\Support\Facades\Log::warning('Invalid academic_rank value, skipping', [
                                'field' => $field,
                                'invalid_value' => $value,
                                'valid_options' => $validRanks,
                                'academic_id' => $academic->id,
                            ]);
                            continue; // Skip invalid academic rank
                        }
                    }
                    
                    // Validate other option fields
                    $optionFieldMap = [
                        'title' => 'titles',
                        'gender' => 'genders',
                        'job_classification' => 'job_classifications',
                        'social_engagement' => 'social_engagement',
                    ];
                    
                    foreach ($optionFieldMap as $fieldName => $optionKey) {
                        if ($field === $fieldName && !empty($value)) {
                            $validValues = array_keys($options[$optionKey] ?? []);
                            if (!in_array($value, $validValues)) {
                                \Illuminate\Support\Facades\Log::warning("Invalid {$fieldName} value, skipping", [
                                    'field' => $field,
                                    'invalid_value' => $value,
                                    'valid_options' => $validValues,
                                    'academic_id' => $academic->id,
                                ]);
                                continue 2; // Skip to next field
                            }
                        }
                    }
                    
                    // Special handling for state_province - only valid for US and CN
                    if ($field === 'state_province' && !empty($value)) {
                        $expertiseRegion = $acceptedFields['expertise_region'] ?? $academic->expertise_region;
                        if (!in_array($expertiseRegion, ['US', 'CN'])) {
                            \Illuminate\Support\Facades\Log::warning('state_province only valid for US/CN, skipping', [
                                'expertise_region' => $expertiseRegion,
                                'value' => $value,
                                'academic_id' => $academic->id,
                            ]);
                            continue; // Skip if not US or CN
                        }
                    }
                    
                    // Validate country code format (must be 2-letter uppercase)
                    if (in_array($field, ['country', 'expertise_region']) && !empty($value)) {
                        $countryCodes = array_keys($options['countries'] ?? []);
                        $countryNames = $options['countries'] ?? [];
                        
                        // Always convert to uppercase first
                        $originalValue = $value;
                        $value = strtoupper(trim($value));
                        
                        // If it's already a valid code, use it
                        if (in_array($value, $countryCodes)) {
                            \Illuminate\Support\Facades\Log::info('Validated country code', [
                                'field' => $field,
                                'value' => $value,
                                'is_valid' => true,
                            ]);
                        }
                        // If it's not a valid code, try to find the code by country name
                        else {
                            $foundCode = null;
                            foreach ($countryNames as $code => $name) {
                                if (strcasecmp($originalValue, $name) === 0) {
                                    $foundCode = $code;
                                    break;
                                }
                            }
                            
                            if ($foundCode) {
                                $value = $foundCode;
                                \Illuminate\Support\Facades\Log::info('Converted country name to code', [
                                    'field' => $field,
                                    'original_value' => $originalValue,
                                    'converted_to' => $value,
                                ]);
                            } else {
                                \Illuminate\Support\Facades\Log::error('Invalid country code/name, skipping field', [
                                    'field' => $field,
                                    'value' => $originalValue,
                                    'expected_format' => 'Uppercase 2-letter ISO code (e.g., PK, US, GB) or country name',
                                    'valid_codes_sample' => array_slice($countryCodes, 0, 10),
                                    'academic_id' => $academic->id,
                                ]);
                                continue; // Skip invalid country values
                            }
                        }
                    }
                    
                    // Handle JSON fields - ensure proper format
                    if (in_array($field, ['broad_subject_categories', 'subject_sub_specializations'])) {
                        // If it's already an array, keep it. If it's a JSON string, decode it
                        if (is_string($value)) {
                            $decoded = json_decode($value, true);
                            $value = $decoded !== null ? $decoded : $value;
                        }
                        $academic->$field = $value;
                    }
                    // Handle boolean fields
                    elseif (in_array($field, ['research', 'teaching', 'administration', 'other'])) {
                        $academic->$field = filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? false;
                    }
                    // Handle numeric fields
                    elseif (in_array($field, ['years_in_academia', 'publications_count', 'h_index'])) {
                        $academic->$field = is_numeric($value) ? (int) $value : null;
                    }
                    // Handle regular fields
                    else {
                        $academic->$field = $value;
                    }
                    
                    // Log what we're about to save for this field
                    \Illuminate\Support\Facades\Log::debug('Setting field value', [
                        'field' => $field,
                        'value' => $value,
                        'type' => gettype($value),
                    ]);
                }
                
                $academic->save();
                
                \Illuminate\Support\Facades\Log::info('AI Profile Completion Saved Successfully', [
                    'academic_id' => $academic->id,
                    'fields_updated' => array_keys($acceptedFields),
                    'country_saved' => $academic->country,
                    'expertise_region_saved' => $academic->expertise_region,
                ]);
                
                return response()->json([
                    'success' => true,
                    'message' => 'Profile updated successfully',
                    'fields_updated' => count($acceptedFields),
                ]);
            } catch (\Exception $saveException) {
                \Illuminate\Support\Facades\Log::error('Error saving accepted fields', [
                    'academic_id' => $academic->id,
                    'error' => $saveException->getMessage(),
                    'trace' => $saveException->getTraceAsString(),
                    'fields' => array_keys($acceptedFields),
                ]);
                
                return response()->json([
                    'success' => false,
                    'error' => 'Failed to save fields: ' . $saveException->getMessage(),
                ], 500);
            }
            
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('AI Profile Completion Error', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'academic_id' => $academic->id,
            ]);
            
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display email management page with history and participations.
     */
    public function showEmails(Academic $academic)
    {
        // Eager load emails with their survey participations
        $academic->load(['emails' => function($query) {
            $query->orderBy('created_at', 'desc')->withCount('surveyParticipations');
        }]);
        
        // Manually load surveyParticipations for each email to avoid N+1 queries
        foreach ($academic->emails as $email) {
            $email->load('surveyParticipations');
        }
        
        // Load survey participations with survey and email data
        $academic->load(['qsSurveyParticipations' => function($query) {
            $query->with(['survey', 'academicEmail'])->orderBy('created_at', 'desc');
        }]);

        // Calculate statistics
        $stats = [
            'total_emails' => $academic->emails->count(),
            'active_emails' => $academic->emails->where('status', 'active')->count(),
            'verified_emails' => $academic->emails->whereNotNull('verified_at')->count(),
            'total_participations' => $academic->qsSurveyParticipations->count(),
        ];

        // Determine primary email ID
        $primaryEmailId = null;
        $verifiedEmail = $academic->emails->where('status', 'active')->whereNotNull('verified_at')->first();
        if ($verifiedEmail) {
            $primaryEmailId = $verifiedEmail->id;
        } else {
            $activeEmail = $academic->emails->where('status', 'active')->first();
            if ($activeEmail) {
                $primaryEmailId = $activeEmail->id;
            }
        }

        return view('academics.emails', compact('academic', 'stats', 'primaryEmailId'));
    }

    /**
     * Store a new email address.
     */
    public function storeEmail(Request $request, Academic $academic)
    {
        // Check if user is Manager (view-only access)
        if (auth()->user()->isManager()) {
            return back()->with('error', 'You do not have permission to add emails. View-only access.');
        }

        $validated = $request->validate([
            'email' => 'required|email|unique:academic_emails,email',
            'status' => 'nullable|in:active,inactive',
        ]);

        $email = $academic->emails()->create([
            'email' => $validated['email'],
            'status' => $validated['status'] ?? 'active',
        ]);

        return back()->with('success', 'Email address added successfully.');
    }

    /**
     * Update an existing email address.
     */
    public function updateEmail(Request $request, Academic $academic, AcademicEmail $email)
    {
        // Check if user is Manager (view-only access)
        if (auth()->user()->isManager()) {
            return back()->with('error', 'You do not have permission to edit emails. View-only access.');
        }

        // Ensure email belongs to academic
        if ($email->academic_id !== $academic->id) {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'email' => 'required|email|unique:academic_emails,email,' . $email->id,
            'status' => 'required|in:active,inactive',
        ]);

        $email->update($validated);

        return back()->with('success', 'Email address updated successfully.');
    }

    /**
     * Delete/deactivate an email address.
     */
    public function deleteEmail(Academic $academic, AcademicEmail $email)
    {
        // Check if user is Manager (view-only access)
        if (auth()->user()->isManager()) {
            return back()->with('error', 'You do not have permission to delete emails. View-only access.');
        }

        // Ensure email belongs to academic
        if ($email->academic_id !== $academic->id) {
            abort(403, 'Unauthorized');
        }

        // Don't allow deleting if it's the only email
        if ($academic->emails()->count() <= 1) {
            return back()->with('error', 'Cannot delete the only email address. Add another email first.');
        }

        // Check if email has participations
        if ($email->surveyParticipations()->exists()) {
            // Just deactivate instead of deleting
            $email->update(['status' => 'inactive']);
            return back()->with('warning', 'Email has been deactivated (not deleted) because it has associated survey participations.');
        }

        $email->delete();

        return back()->with('success', 'Email address deleted successfully.');
    }

    /**
     * Set an email as primary (active).
     */
    public function setPrimaryEmail(Academic $academic, AcademicEmail $email)
    {
        // Check if user is Manager (view-only access)
        if (auth()->user()->isManager()) {
            return back()->with('error', 'You do not have permission to modify emails. View-only access.');
        }

        // Ensure email belongs to academic
        if ($email->academic_id !== $academic->id) {
            abort(403, 'Unauthorized');
        }

        // Update the email to active and verified
        $email->update([
            'status' => 'active',
            'verified_at' => $email->verified_at ?? now(),
        ]);

        return back()->with('success', 'Email set as primary successfully.');
    }
}
