<?php

namespace App\Http\Controllers;

use App\Models\University;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class UniversityController extends Controller
{
    /**
     * Display a listing of universities with filtering.
     */
    public function index(Request $request)
    {
        $query = University::withCount('academics');

        // Apply filters
        if ($request->filled('search')) {
            $query->search($request->search);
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

        if ($request->filled('ranking_min')) {
            $query->where('qs_world_ranking', '>=', $request->ranking_min);
        }

        if ($request->filled('ranking_max')) {
            $query->where('qs_world_ranking', '<=', $request->ranking_max);
        }

        // Include deleted if requested
        if ($request->boolean('include_deleted')) {
            $query->withTrashed();
        }

        // Sorting
        $sortField = $request->get('sort', 'name');
        $sortDirection = $request->get('direction', 'asc');
        $query->orderBy($sortField, $sortDirection);

        // Per page selection (native Laravel pagination)
        // Validate per_page to prevent memory exhaustion attacks
        $validated = $request->validate([
            'per_page' => 'nullable|integer|min:1|max:200'
        ]);
        $perPage = $validated['per_page'] ?? 25;
        $universities = $query->paginate($perPage)->withQueryString();

        // Get filter options
        $countries = Cache::remember('university_countries', 3600, function() {
            return University::select('country')->distinct()->orderBy('country')->pluck('country');
        });

        // Calculate statistics (cached for 5 minutes to reduce database load)
        $activeUniversitiesCount = Cache::remember('universities_active_count', 300, function() {
            return University::where('status', 'active')->count();
        });
        
        $qsRankedUniversitiesCount = Cache::remember('universities_qs_ranked_count', 300, function() {
            return University::whereNotNull('qs_world_ranking')->count();
        });
        
        $universitiesWithAcademicsCount = Cache::remember('universities_with_academics_count', 300, function() {
            return University::has('academics')->count();
        });

        return view('universities.index', compact('universities', 'countries', 'activeUniversitiesCount', 'qsRankedUniversitiesCount', 'universitiesWithAcademicsCount'));
    }

    /**
     * Show the form for creating a new university.
     */
    public function create()
    {
        // Check if user is Manager (view-only access)
        if (auth()->user()->isManager()) {
            return redirect()->route('universities.index')
                ->with('error', 'You do not have permission to create universities. View-only access.');
        }

        return view('universities.create');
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

        return redirect()->route('universities.show', $university)
            ->with('success', 'University created successfully.');
    }

    /**
     * Display the specified university.
     */
    public function show(University $university)
    {
        $university->load(['academics' => function($query) {
            $query->with('emails')->latest()->take(10);
        }, 'activityLogs' => function($query) {
            $query->with('user')->latest()->take(20);
        }]);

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
        $search = $request->get('q', '');
        
        $universities = University::where('name', 'like', "%{$search}%")
            ->orWhere('city', 'like', "%{$search}%")
            ->orderBy('qs_world_ranking', 'asc')
            ->limit(20)
            ->get()
            ->map(function($university) {
                return [
                    'id' => $university->id,
                    'name' => $university->name,
                    'display_name' => $university->display_name,
                    'country' => $university->country,
                ];
            });

        return response()->json($universities);
    }

    /**
     * Validation rules for university.
     */
    protected function validationRules($id = null)
    {
        return [
            'name' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'established_year' => 'nullable|integer|min:1000|max:' . (date('Y') + 10),
            'website_url' => 'nullable|url|max:255',
            'type' => 'nullable|in:public,private,private_non_profit',
            'status' => 'required|in:active,inactive',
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
