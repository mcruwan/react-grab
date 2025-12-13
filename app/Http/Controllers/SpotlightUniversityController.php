<?php

namespace App\Http\Controllers;

use App\Models\Academic;
use App\Models\QsSurvey;
use App\Models\SpotlightUniversity;
use App\Models\University;
use App\Services\SpotlightService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SpotlightUniversityController extends Controller
{
    protected SpotlightService $spotlightService;

    public function __construct(SpotlightService $spotlightService)
    {
        $this->spotlightService = $spotlightService;
    }

    /**
     * Display a listing of spotlight universities with analytics.
     */
    public function index(Request $request)
    {
        $query = SpotlightUniversity::with(['university', 'survey'])
            ->withCount('exposureLogs');

        // Filter by survey
        if ($request->filled('survey_id')) {
            $query->where('qs_survey_id', $request->survey_id);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by university search
        if ($request->filled('search')) {
            $query->whereHas('university', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        }

        // Filter by participant type
        if ($request->filled('participant_type')) {
            $query->where('participant_type', $request->participant_type);
        }

        // Sort options
        $sortField = $request->get('sort', 'created_at');
        $sortDirection = $request->get('direction', 'desc');
        
        $allowedSorts = ['created_at', 'target_exposures', 'current_exposures', 'status'];
        if (in_array($sortField, $allowedSorts)) {
            $query->orderBy($sortField, $sortDirection);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $spotlights = $query->paginate(15)->withQueryString();

        // Get dashboard stats
        $surveyId = $request->filled('survey_id') ? $request->survey_id : null;
        $stats = $this->spotlightService->getDashboardStats($surveyId);

        // Get surveys for filter dropdown
        $surveys = QsSurvey::orderBy('year', 'desc')
            ->orderBy('name')
            ->get(['id', 'name', 'year', 'type']);

        return view('settings.spotlight.index', compact('spotlights', 'stats', 'surveys'));
    }

    /**
     * Show the form for creating a new spotlight.
     */
    public function create()
    {
        $surveys = QsSurvey::orderBy('year', 'desc')
            ->orderBy('name')
            ->get(['id', 'name', 'year', 'type', 'status']);

        // Get active universities for selection
        $universities = University::active()
            ->orderBy('name')
            ->get(['id', 'name', 'country']);

        return view('settings.spotlight.create', compact('surveys', 'universities'));
    }

    /**
     * Store a newly created spotlight.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'qs_survey_id' => 'required|exists:qs_surveys,id',
            'university_id' => 'required|exists:universities,id',
            'target_exposures' => 'required|integer|min:1|max:10000',
            'participant_type' => 'required|in:App\\Models\\Academic,App\\Models\\Employer',
            'status' => 'required|in:active,paused',
            'notes' => 'nullable|string|max:1000',
        ]);

        // Check for duplicate
        $exists = SpotlightUniversity::where('qs_survey_id', $validated['qs_survey_id'])
            ->where('university_id', $validated['university_id'])
            ->where('participant_type', $validated['participant_type'])
            ->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->withErrors(['university_id' => 'This university is already spotlighted for this survey and participant type.']);
        }

        SpotlightUniversity::create($validated);

        return redirect()
            ->route('settings.spotlight.index')
            ->with('success', 'Spotlight university added successfully.');
    }

    /**
     * Display the specified spotlight with detailed analytics.
     */
    public function show(SpotlightUniversity $spotlight)
    {
        $spotlight->load(['university', 'survey']);
        
        $stats = $this->spotlightService->getSpotlightStats($spotlight);
        
        // Get recent exposures
        $recentExposures = $spotlight->exposureLogs()
            ->with('participant')
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();

        return view('settings.spotlight.show', compact('spotlight', 'stats', 'recentExposures'));
    }

    /**
     * Show the form for editing the specified spotlight.
     */
    public function edit(SpotlightUniversity $spotlight)
    {
        $spotlight->load(['university', 'survey']);

        $surveys = QsSurvey::orderBy('year', 'desc')
            ->orderBy('name')
            ->get(['id', 'name', 'year', 'type', 'status']);

        $universities = University::active()
            ->orderBy('name')
            ->get(['id', 'name', 'country']);

        return view('settings.spotlight.edit', compact('spotlight', 'surveys', 'universities'));
    }

    /**
     * Update the specified spotlight.
     */
    public function update(Request $request, SpotlightUniversity $spotlight)
    {
        $validated = $request->validate([
            'target_exposures' => 'required|integer|min:1|max:10000',
            'status' => 'required|in:active,paused,completed',
            'notes' => 'nullable|string|max:1000',
        ]);

        // If target is increased and status was completed, reactivate
        if ($validated['target_exposures'] > $spotlight->current_exposures 
            && $spotlight->status === 'completed' 
            && $validated['status'] !== 'completed') {
            $validated['status'] = $validated['status'] ?? 'active';
        }

        $spotlight->update($validated);

        return redirect()
            ->route('settings.spotlight.index')
            ->with('success', 'Spotlight university updated successfully.');
    }

    /**
     * Remove the specified spotlight.
     */
    public function destroy(SpotlightUniversity $spotlight)
    {
        $universityName = $spotlight->university->name;
        $spotlight->delete();

        return redirect()
            ->route('settings.spotlight.index')
            ->with('success', "Spotlight for \"{$universityName}\" has been deleted.");
    }

    /**
     * Bulk update status for multiple spotlights.
     */
    public function bulkUpdateStatus(Request $request)
    {
        $validated = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:spotlight_universities,id',
            'status' => 'required|in:active,paused',
        ]);

        SpotlightUniversity::whereIn('id', $validated['ids'])
            ->where('status', '!=', 'completed')
            ->update(['status' => $validated['status']]);

        return response()->json([
            'success' => true,
            'message' => count($validated['ids']) . ' spotlight(s) updated.',
        ]);
    }

    /**
     * Get live stats via AJAX for dashboard refresh.
     */
    public function liveStats(Request $request)
    {
        $surveyId = $request->filled('survey_id') ? $request->survey_id : null;
        $stats = $this->spotlightService->getDashboardStats($surveyId);

        return response()->json([
            'success' => true,
            'stats' => $stats,
            'updated_at' => now()->format('H:i:s'),
        ]);
    }

    /**
     * Get detailed stats for a specific spotlight via AJAX.
     */
    public function spotlightStats(SpotlightUniversity $spotlight)
    {
        $stats = $this->spotlightService->getSpotlightStats($spotlight);

        return response()->json([
            'success' => true,
            'stats' => $stats,
            'updated_at' => now()->format('H:i:s'),
        ]);
    }

    /**
     * Search universities for autocomplete with advanced matching.
     */
    public function searchUniversities(Request $request)
    {
        $search = $request->get('q', '');
        
        if (empty($search)) {
            return response()->json([]);
        }
        
        // Use the enhanced search scope from University model
        $universities = University::active()
            ->search($search)
            ->orderBy('name')
            ->limit(20)
            ->get(['id', 'name', 'country', 'city']);

        return response()->json($universities);
    }
}


