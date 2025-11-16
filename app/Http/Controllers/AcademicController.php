<?php

namespace App\Http\Controllers;

use App\Models\Academic;
use App\Models\AcademicEmail;
use App\Models\University;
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
        $query = Academic::with(['university', 'emails']);

        // Search
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Filters
        if ($request->filled('university_id')) {
            $query->where('university_id', $request->university_id);
        }

        if ($request->filled('country')) {
            $query->where('country', $request->country);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('regional_knowledge_main')) {
            $query->whereIn('regional_knowledge_main', (array)$request->regional_knowledge_main);
        }

        if ($request->filled('broad_subject_categories')) {
            // Filter by JSON array - find academics with ANY of the selected categories
            $categories = (array)$request->broad_subject_categories;
            $query->where(function($q) use ($categories) {
                foreach ($categories as $category) {
                    $q->orWhereJsonContains('broad_subject_categories', $category);
                }
            });
        }

        if ($request->filled('years_min')) {
            $query->where('years_in_academia', '>=', $request->years_min);
        }

        if ($request->filled('years_max')) {
            $query->where('years_in_academia', '<=', $request->years_max);
        }

        if ($request->boolean('research')) {
            $query->where('research', true);
        }

        if ($request->boolean('teaching')) {
            $query->where('teaching', true);
        }

        if ($request->boolean('administration')) {
            $query->where('administration', true);
        }

        if ($request->filled('consent_status')) {
            $query->where('consent_status', $request->consent_status);
        }

        // Include deleted if requested
        if ($request->boolean('include_deleted')) {
            $query->withTrashed();
        }

        // Sorting
        $sortField = $request->get('sort', 'created_at');
        $sortDirection = $request->get('direction', 'desc');
        $query->orderBy($sortField, $sortDirection);

        // Per page selection (native Laravel pagination)
        // Validate per_page to prevent memory exhaustion attacks
        $validated = $request->validate([
            'per_page' => 'nullable|integer|min:1|max:200'
        ]);
        $perPage = $validated['per_page'] ?? 25;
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

        return view('academics.index', compact('academics', 'countries', 'activeAcademicsCount', 'verifiedAcademicsCount', 'researchAcademicsCount'));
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
     * Update the specified academic.
     */
    public function update(Request $request, Academic $academic)
    {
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

            // Update academic
            $academic->update($validated);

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
        // Get available options from config for validation
        $countries = array_keys(config('academic_options.countries'));
        $expertiseRegions = array_keys(config('academic_options.expertise_regions'));
        $mainRegions = array_keys(config('academic_options.regional_knowledge_main'));
        $broadCategories = array_keys(config('academic_options.broad_subject_categories'));
        $specificSubjects = array_keys(config('academic_options.specific_subjects'));
        $jobClassifications = array_keys(config('academic_options.job_classifications'));

        $rules = [
            'given_name' => 'required|string|max:255',
            'family_name' => 'required|string|max:255',
            'title' => 'nullable|in:mr,ms,mrs,dr,prof',
            'gender' => 'nullable|in:male,female,other,prefer_not_to_say',
            'country' => 'required|in:' . implode(',', $countries),
            'expertise_region' => 'required|in:' . implode(',', $expertiseRegions),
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
            'broad_subject_categories' => 'required|array|min:1',
            'broad_subject_categories.*' => 'in:' . implode(',', $broadCategories),
            'specific_subject_1' => 'nullable|in:' . implode(',', $specificSubjects),
            'specific_subject_2' => 'nullable|in:' . implode(',', $specificSubjects),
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
}
